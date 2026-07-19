-- =====================================================================
-- Srushti Future Kids - Consolidated Schema (single-file installer)
-- Import this ONE file in cPanel -> phpMyAdmin -> Import.
-- Safe to re-run: uses CREATE TABLE IF NOT EXISTS and INSERT IGNORE.
-- =====================================================================

SET NAMES utf8mb4;
SET time_zone = '+05:30';
SET FOREIGN_KEY_CHECKS = 0;

-- ---------- Users / Auth / Audit ----------
CREATE TABLE IF NOT EXISTS users (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  username      VARCHAR(64)  NOT NULL,
  email         VARCHAR(190) DEFAULT NULL,
  phone         VARCHAR(20)  DEFAULT NULL,
  name          VARCHAR(150) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('admin','teacher','parent') NOT NULL DEFAULT 'admin',
  is_active     TINYINT(1) NOT NULL DEFAULT 1,
  last_login_at DATETIME DEFAULT NULL,
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uk_users_username (username),
  UNIQUE KEY uk_users_email (email),
  KEY idx_users_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS login_attempts (
  id         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  ip         VARCHAR(45) NOT NULL,
  username   VARCHAR(190) NOT NULL,
  success    TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_la_ip_user_time (ip, username, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS activity_logs (
  id         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id    INT UNSIGNED DEFAULT NULL,
  action     VARCHAR(100) NOT NULL,
  detail     VARCHAR(500) DEFAULT NULL,
  ip_address VARCHAR(45) DEFAULT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_al_user_time (user_id, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS notifications (
  id         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id    INT UNSIGNED NOT NULL,
  title      VARCHAR(200) NOT NULL,
  body       TEXT NULL,
  url        VARCHAR(255) DEFAULT NULL,
  read_at    DATETIME DEFAULT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_notif_user (user_id, read_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------- Settings / Academic year ----------
CREATE TABLE IF NOT EXISTS settings (
  k VARCHAR(64) NOT NULL,
  v TEXT NULL,
  PRIMARY KEY (k)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS academic_years (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  label      VARCHAR(20) NOT NULL,
  start_date DATE NOT NULL,
  end_date   DATE NOT NULL,
  is_current TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (id),
  UNIQUE KEY uk_ay_label (label)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------- Classes / Students / Parent link ----------
CREATE TABLE IF NOT EXISTS classes (
  id       INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name     VARCHAR(80) NOT NULL,
  section  VARCHAR(20) DEFAULT NULL,
  teacher_id INT UNSIGNED DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uk_class_name_section (name, section),
  KEY idx_class_teacher (teacher_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS students (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  admission_no  VARCHAR(30) NOT NULL,
  name          VARCHAR(150) NOT NULL,
  dob           DATE DEFAULT NULL,
  gender        ENUM('male','female','other') DEFAULT NULL,
  class_id      INT UNSIGNED DEFAULT NULL,
  section       VARCHAR(20) DEFAULT NULL,
  photo         VARCHAR(255) DEFAULT NULL,
  address       VARCHAR(255) DEFAULT NULL,
  phone         VARCHAR(20)  DEFAULT NULL,
  status        ENUM('active','inactive','alumni') NOT NULL DEFAULT 'active',
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uk_students_admno (admission_no),
  KEY idx_students_class (class_id),
  KEY idx_students_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS parent_student (
  parent_user_id INT UNSIGNED NOT NULL,
  student_id     INT UNSIGNED NOT NULL,
  relation       VARCHAR(30) DEFAULT 'parent',
  PRIMARY KEY (parent_user_id, student_id),
  KEY idx_ps_student (student_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------- Attendance ----------
CREATE TABLE IF NOT EXISTS attendance (
  id         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  student_id INT UNSIGNED NOT NULL,
  date       DATE NOT NULL,
  status     ENUM('present','absent','late','leave') NOT NULL DEFAULT 'present',
  marked_by  INT UNSIGNED DEFAULT NULL,
  remark     VARCHAR(200) DEFAULT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uk_att_student_date (student_id, date),
  KEY idx_att_date (date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------- Fees ----------
CREATE TABLE IF NOT EXISTS fee_heads (
  id     INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name   VARCHAR(80) NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (id),
  UNIQUE KEY uk_fee_head_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS fee_structures (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  academic_year_id INT UNSIGNED NOT NULL,
  class_id      INT UNSIGNED NOT NULL,
  fee_head_id   INT UNSIGNED NOT NULL,
  amount        DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  term          ENUM('monthly','quarterly','yearly','one_time') NOT NULL DEFAULT 'monthly',
  PRIMARY KEY (id),
  UNIQUE KEY uk_fs (academic_year_id, class_id, fee_head_id, term),
  KEY idx_fs_class (class_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS invoices (
  id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  student_id   INT UNSIGNED NOT NULL,
  academic_year_id INT UNSIGNED NOT NULL,
  period_label VARCHAR(30) NOT NULL,          -- e.g. "2026-04" or "Term-1"
  total        DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  paid         DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  status       ENUM('unpaid','partial','paid','void') NOT NULL DEFAULT 'unpaid',
  due_date     DATE DEFAULT NULL,
  created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uk_inv_student_period (student_id, academic_year_id, period_label),
  KEY idx_inv_status (status),
  KEY idx_inv_due (due_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS invoice_items (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  invoice_id  INT UNSIGNED NOT NULL,
  fee_head_id INT UNSIGNED NOT NULL,
  amount      DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (id),
  KEY idx_ii_invoice (invoice_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS payments (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  invoice_id  INT UNSIGNED NOT NULL,
  amount      DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  method      ENUM('cash','upi','cheque','bank','card','other') NOT NULL DEFAULT 'cash',
  reference   VARCHAR(80) DEFAULT NULL,
  receipt_no  VARCHAR(30) NOT NULL,
  received_by INT UNSIGNED DEFAULT NULL,
  paid_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  note        VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uk_pay_receipt (receipt_no),
  KEY idx_pay_invoice (invoice_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------- Enquiries (upgrade of original enquiries table) ----------
CREATE TABLE IF NOT EXISTS enquiries (
  id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  parent_name  VARCHAR(150) NOT NULL,
  child_name   VARCHAR(150) DEFAULT NULL,
  phone        VARCHAR(20)  DEFAULT NULL,
  email        VARCHAR(190) DEFAULT NULL,
  grade        VARCHAR(50)  DEFAULT NULL,
  message      TEXT NULL,
  source       VARCHAR(50)  DEFAULT 'website',
  status       ENUM('new','contacted','visited','admitted','lost') NOT NULL DEFAULT 'new',
  assigned_to  INT UNSIGNED DEFAULT NULL,
  created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_enq_status (status),
  KEY idx_enq_assigned (assigned_to),
  KEY idx_enq_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS enquiry_notes (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  enquiry_id  INT UNSIGNED NOT NULL,
  user_id     INT UNSIGNED DEFAULT NULL,
  note        TEXT NOT NULL,
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_en_enq (enquiry_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------- Foreign keys (added after all tables exist) ----------
ALTER TABLE classes
  ADD CONSTRAINT fk_classes_teacher FOREIGN KEY (teacher_id) REFERENCES users(id) ON DELETE SET NULL;
ALTER TABLE students
  ADD CONSTRAINT fk_students_class FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE SET NULL;
ALTER TABLE parent_student
  ADD CONSTRAINT fk_ps_user    FOREIGN KEY (parent_user_id) REFERENCES users(id) ON DELETE CASCADE,
  ADD CONSTRAINT fk_ps_student FOREIGN KEY (student_id)     REFERENCES students(id) ON DELETE CASCADE;
ALTER TABLE attendance
  ADD CONSTRAINT fk_att_student FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
  ADD CONSTRAINT fk_att_user    FOREIGN KEY (marked_by)  REFERENCES users(id) ON DELETE SET NULL;
ALTER TABLE fee_structures
  ADD CONSTRAINT fk_fs_ay FOREIGN KEY (academic_year_id) REFERENCES academic_years(id) ON DELETE CASCADE,
  ADD CONSTRAINT fk_fs_class FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
  ADD CONSTRAINT fk_fs_head  FOREIGN KEY (fee_head_id) REFERENCES fee_heads(id) ON DELETE CASCADE;
ALTER TABLE invoices
  ADD CONSTRAINT fk_inv_student FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
  ADD CONSTRAINT fk_inv_ay      FOREIGN KEY (academic_year_id) REFERENCES academic_years(id) ON DELETE CASCADE;
ALTER TABLE invoice_items
  ADD CONSTRAINT fk_ii_inv  FOREIGN KEY (invoice_id) REFERENCES invoices(id) ON DELETE CASCADE,
  ADD CONSTRAINT fk_ii_head FOREIGN KEY (fee_head_id) REFERENCES fee_heads(id) ON DELETE CASCADE;
ALTER TABLE payments
  ADD CONSTRAINT fk_pay_inv  FOREIGN KEY (invoice_id) REFERENCES invoices(id) ON DELETE CASCADE,
  ADD CONSTRAINT fk_pay_user FOREIGN KEY (received_by) REFERENCES users(id) ON DELETE SET NULL;
ALTER TABLE enquiries
  ADD CONSTRAINT fk_enq_assigned FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL;
ALTER TABLE enquiry_notes
  ADD CONSTRAINT fk_en_enq  FOREIGN KEY (enquiry_id) REFERENCES enquiries(id) ON DELETE CASCADE,
  ADD CONSTRAINT fk_en_user FOREIGN KEY (user_id)    REFERENCES users(id) ON DELETE SET NULL;
ALTER TABLE notifications
  ADD CONSTRAINT fk_notif_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE;
ALTER TABLE activity_logs
  ADD CONSTRAINT fk_al_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL;

-- ---------- Seed data ----------
-- Default superadmin: username=superadmin  password=ChangeMe@123  (CHANGE ON FIRST LOGIN)
INSERT IGNORE INTO users (username, email, name, password_hash, role, is_active)
VALUES ('superadmin', 'admin@srushtifuturekids.com', 'Super Admin',
        '$2b$10$cEjoM5qaUtFEgiXmkMMWOe4Ggx10bll3qX3g2ZqrrUv.POK3OHVti', 'admin', 1);

INSERT IGNORE INTO academic_years (label, start_date, end_date, is_current) VALUES
('2026-2027', '2026-04-01', '2027-03-31', 1);

INSERT IGNORE INTO fee_heads (name) VALUES ('Tuition'), ('Transport'), ('Books'), ('Uniform'), ('Exam');

INSERT IGNORE INTO classes (name, section) VALUES
('Nursery','A'), ('LKG','A'), ('UKG','A'),
('Grade 1','A'), ('Grade 2','A'), ('Grade 3','A'),
('Grade 4','A'), ('Grade 5','A');

INSERT IGNORE INTO settings (k, v) VALUES
('school_name','Srushti Future Kids'),
('school_address','Your school address, City, State - PIN'),
('school_phone','+91-9000000000'),
('school_email','info@srushtifuturekids.com'),
('receipt_prefix','SFK'),
('receipt_next','1');

SET FOREIGN_KEY_CHECKS = 1;
-- Done. Visit /admin/login.php and sign in as superadmin / ChangeMe@123
