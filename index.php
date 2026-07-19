<?php include 'includes/header.php'; ?>

<style>
.mobile-enquiry-btn, .close-enquiry-btn { display: none; }

.home-hero {
    position: relative;
    overflow: hidden;
    padding: 1rem 0 2rem;
    background-color: #f8fbff;
    /* Added a light overlay so text appears clearly */
    background-image: linear-gradient(rgba(255, 255, 255, 0.82), rgba(255, 255, 255, 0.82)), url('assets/images/hero_graphic.png');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    transition: background-image 0.5s ease-in-out;
}

.home-hero::before,
.home-hero::after {
    content: '';
    position: absolute;
    border-radius: 999px;
    filter: blur(12px);
    opacity: 0.35;
    pointer-events: none;
}

.home-hero::before {
    width: 180px;
    height: 180px;
    background: rgba(255, 255, 255, 0.85);
    left: -50px;
    top: 80px;
}

.home-hero::after {
    width: 240px;
    height: 240px;
    background: rgba(248, 223, 246, 0.55);
    right: -90px;
    bottom: 120px;
}

.home-hero-grid {
    position: relative;
    z-index: 1;
    display: grid;
    grid-template-columns: minmax(0, 1.18fr) minmax(320px, 0.84fr);
    justify-content: space-between;
    gap: 1.4rem;
    align-items: center;
}

.hero-copy {
    padding: 0.85rem 0 0;
}

.hero-kicker {
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--dark-blue);
    margin-bottom: 0.35rem;
    text-align: center;
    max-width: 360px; /* Aligns visually over THE FUTURE */
}

.hero-copy h1 {
    font-size: clamp(2.8rem, 5.2vw, 4.6rem);
    color: var(--dark-blue);
    font-weight: 800;
    line-height: 0.96;
    letter-spacing: -0.04em;
    margin-bottom: 0.8rem;
}

.hero-copy h1 span {
    color: var(--pink);
}

.hero-subtitle {
    font-size: 1rem;
    color: #28406f;
    font-weight: 500;
    margin-bottom: 1rem;
}

.hero-tags {
    display: flex;
    gap: 0.55rem;
    flex-wrap: wrap;
    margin-bottom: 1rem;
}

.hero-pill {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0.45rem 0.85rem;
    border-radius: 999px;
    color: #ffffff;
    font-size: 0.74rem;
    font-weight: 700;
    letter-spacing: 0.02em;
    box-shadow: 0 10px 18px rgba(10, 52, 121, 0.12);
}

.hero-pill.playgroup { background: #184f9a; }
.hero-pill.nursery { background: var(--pink); }
.hero-pill.junior { background: #16924a; }
.hero-pill.senior { background: #7b2cbf; }

.hero-banner {
    display: inline-block;
    background: linear-gradient(180deg, #ffd74f 0%, #f7b500 100%);
    border-radius: 999px;
    padding: 0.8rem 1.8rem;
    box-shadow: 0 14px 28px rgba(255, 184, 0, 0.25);
    margin-bottom: 1rem;
}

.hero-banner .open {
    display: block;
    color: #19356e;
    font-size: 1.05rem;
    font-weight: 800;
    line-height: 1;
}

.hero-banner .year {
    display: block;
    color: #19356e;
    font-size: 2rem;
    font-weight: 800;
    line-height: 1;
    margin-top: 0.2rem;
}

.hero-actions {
    display: flex;
    gap: 0.8rem;
    flex-wrap: wrap;
}

.home-hero .btn {
    box-shadow: 0 12px 22px rgba(10, 52, 121, 0.16);
}

.home-hero .btn-blue {
    background: linear-gradient(135deg, var(--brand-playgroup), #1168c9);
    color: #ffffff !important;
}

.home-hero .btn-blue:hover {
    transform: translateY(-2px) scale(1.03);
    box-shadow: 0 12px 24px rgba(24, 79, 154, 0.3);
}



.hero-form-card {
    justify-self: end;
    width: 100%;
    max-width: 360px;
    position: relative;
    z-index: 2;
    background: #ffffff;
    border-radius: 24px;
    padding: 1.35rem;
    box-shadow: 0 22px 46px rgba(7, 28, 65, 0.16);
    border: 1px solid rgba(11, 43, 92, 0.08);
}

.hero-form-card h3 {
    color: var(--brand-orange);
    font-size: 1.7rem;
    font-weight: 800;
    margin-bottom: 1rem;
}

.hero-form-card .form-control {
    border-radius: 10px;
    background: #fbfcff;
}

.hero-form-card textarea.form-control {
    min-height: 96px;
    resize: vertical;
}

.hero-form-card .btn {
    width: 100%;
    border-radius: 12px;
    padding: 0.95rem 1rem;
}

.slider-arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 42px;
    height: 42px;
    border: 0;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(18, 33, 77, 0.62);
    color: #fff;
    cursor: pointer;
    z-index: 10;
    transition: var(--transition);
}

.slider-arrow:hover {
    background: rgba(18, 33, 77, 0.88);
    transform: translateY(-50%) scale(1.05);
}

.slider-arrow.prev { left: 12px; }
.slider-arrow.next { right: 12px; }

@media (max-width: 1100px) {
    .home-hero-grid {
        grid-template-columns: 1fr;
    }

    .hero-kicker {
        margin-left: auto;
        margin-right: auto;
    }

    .hero-copy,
    .hero-form-card,
    .hero-actions,
    .hero-tags {
        text-align: center;
        justify-content: center;
    }

    .hero-copy {
        order: 1;
    }

    .hero-form-card {
        order: 2;
        justify-self: stretch;
        max-width: 100%;
    }

    .slider-arrow {
        display: none;
    }
}

@media (max-width: 992px) {
    .home-hero {
        overflow: visible !important;
    }
    .home-hero-grid {
        z-index: auto !important;
    }

    .mobile-enquiry-btn {
        display: flex;
        position: fixed;
        right: 0;
        top: 50%;
        transform: translateY(-50%);
        background: linear-gradient(135deg, var(--brand-purple) 0%, var(--brand-purple-dark) 100%);
        color: white;
        border: none;
        padding: 18px 8px;
        border-radius: 12px 0 0 12px;
        flex-direction: column;
        align-items: center;
        gap: 12px;
        font-family: var(--font-main);
        font-weight: 600;
        box-shadow: -4px 0 15px rgba(90, 14, 161, 0.4);
        cursor: pointer;
        z-index: 1040;
        transition: transform 0.3s;
    }
    .mobile-enquiry-btn span {
        writing-mode: vertical-rl;
        transform: rotate(180deg);
        letter-spacing: 1px;
    }
    
    .hero-form-card {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -45%) scale(0.95);
        width: 90%;
        max-width: 400px;
        height: auto;
        max-height: 90vh;
        z-index: 1050;
        border-radius: 20px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        overflow-y: auto;
        box-shadow: 0 25px 50px rgba(0,0,0,0.3);
        margin: 0;
        background: #ffffff;
        
        opacity: 0;
        visibility: hidden;
    }
    body.enquiry-modal-open .hero-form-card {
        transform: translate(-50%, -50%) scale(1);
        opacity: 1;
        visibility: visible;
    }
    body.enquiry-modal-open::after {
        content: '';
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0,0,0,0.5);
        z-index: 1045;
    }
    
    .close-enquiry-btn {
        display: flex;
        position: absolute;
        top: 20px;
        right: 20px;
        width: 35px;
        height: 35px;
        border-radius: 50%;
        background: #f1f5f9;
        color: var(--dark-blue);
        border: none;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        cursor: pointer;
    }
}

@media (max-width: 768px) {
    .home-hero {
        background-position: 70% top;
    }

    .hero-copy h1 {
        font-size: 2.55rem;
    }
}
</style>

<button id="mobile-enquiry-btn" class="mobile-enquiry-btn" aria-label="Enquiry Now" onclick="document.body.classList.add('enquiry-modal-open')">
    <i class="fa-regular fa-calendar-check" style="font-size:1.2rem;"></i>
    <span>Enquiry Now</span>
</button>

<section class="home-hero" id="hero-slider-section">
    <button class="slider-arrow prev" type="button" aria-label="Previous slide" onclick="changeHero(-1)"><i class="fa-solid fa-chevron-left"></i></button>
    <button class="slider-arrow next" type="button" aria-label="Next slide" onclick="changeHero(1)"><i class="fa-solid fa-chevron-right"></i></button>

    <div class="container home-hero-grid">
        <div class="hero-copy">
            <div class="hero-kicker">A New Age Pre-School</div>
            <h1>THE FUTURE<br><span>BEGINS HERE</span></h1>
            <p class="hero-subtitle">Unique "PHYGITAL" (Physical + Digital) Model</p>

            <div class="hero-tags">
                <span class="hero-pill playgroup">PLAYGROUP</span>
                <span class="hero-pill nursery">NURSERY</span>
                <span class="hero-pill junior">JUNIOR KG</span>
                <span class="hero-pill senior">SENIOR KG</span>
            </div>

            <div class="hero-banner">
                <span class="open">ADMISSIONS OPEN</span>
                <span class="year">2026 - 2027</span>
            </div>

            <div class="hero-actions">
                <a href="tel:8985414040" class="btn btn-blue"><i class="fa-solid fa-phone"></i> Call Now</a>
                <a href="https://wa.me/918985414040" class="btn btn-green"><i class="fa-brands fa-whatsapp"></i> WhatsApp Us</a>
            </div>
        </div>

        <div class="hero-form-card" id="hero-form-card">
            <button class="close-enquiry-btn" id="close-enquiry-btn" onclick="document.body.classList.remove('enquiry-modal-open')"><i class="fa-solid fa-xmark"></i></button>
            <h3>Enquiry Now</h3>
            <form action="contact.php" method="POST">
                <div class="form-group">
                    <input type="text" name="name" class="form-control" placeholder="&#xf007;  Your Name" style="font-family: 'Poppins', 'Font Awesome 6 Free'; font-weight: 400;" required>
                </div>
                <div class="form-group">
                    <input type="tel" name="phone" class="form-control" placeholder="&#xf095;  Phone Number" style="font-family: 'Poppins', 'Font Awesome 6 Free'; font-weight: 400;" required>
                </div>
                <div class="form-group">
                    <input type="text" name="child_name" class="form-control" placeholder="&#xf1ae;  Child Name" style="font-family: 'Poppins', 'Font Awesome 6 Free'; font-weight: 400;" required>
                </div>
                <div class="form-group">
                    <select name="program" class="form-control" required>
                        <option value="">Select Program</option>
                        <option value="Playgroup">Playgroup</option>
                        <option value="Nursery">Nursery</option>
                        <option value="Junior KG">Junior KG</option>
                        <option value="Senior KG">Senior KG</option>
                    </select>
                </div>
                <div class="form-group">
                    <textarea name="message" class="form-control" rows="3" placeholder="Your Message"></textarea>
                </div>
                <button type="submit" class="btn btn-pink">Submit Enquiry</button>
            </form>
        </div>
    </div>
</section>

<!-- Main Programs & Why Choose Us Section -->
<section class="middle-section">
    <div class="container middle-container">
        
        <!-- Programs Area -->
        <div class="programs-col">
            <h2 class="section-heading">Our Programs</h2>
            <div class="programs-grid">
                
                <div class="program-card pg-card">
                    <div class="program-icon-box">
                        <img src="assets/images/icon_playgroup.png" alt="Playgroup" style="height: 60px; width: 60px; object-fit: contain; mix-blend-mode: multiply;">
                    </div>
                    <div class="program-card-body">
                        <h4>PLAYGROUP</h4>
                        <p class="age">Age: 1.5 - 2.5 Years</p>
                        <p class="desc">Fun-filled activities that encourage curiosity and early learning.</p>
                    </div>
                </div>

                <div class="program-card ns-card">
                    <div class="program-icon-box">
                        <img src="assets/images/icon_nursery.png" alt="Nursery" style="height: 60px; width: 60px; object-fit: contain; mix-blend-mode: multiply;">
                    </div>
                    <div class="program-card-body">
                        <h4>NURSERY</h4>
                        <p class="age">Age: 2.5 - 3.5 Years</p>
                        <p class="desc">Developing creativity, cognitive skills and independence.</p>
                    </div>
                </div>

                <div class="program-card jkg-card">
                    <div class="program-icon-box">
                        <img src="assets/images/icon_junior_kg.png" alt="Junior KG" style="height: 60px; width: 60px; object-fit: contain; mix-blend-mode: multiply;">
                    </div>
                    <div class="program-card-body">
                        <h4>JUNIOR KG</h4>
                        <p class="age">Age: 3.5 - 4.5 Years</p>
                        <p class="desc">Building strong foundation in academics and social skills.</p>
                    </div>
                </div>

                <div class="program-card skg-card">
                    <div class="program-icon-box">
                        <img src="assets/images/icon_senior_kg.png" alt="Senior KG" style="height: 60px; width: 60px; object-fit: contain; mix-blend-mode: multiply;">
                    </div>
                    <div class="program-card-body">
                        <h4>SENIOR KG</h4>
                        <p class="age">Age: 4.5 - 5.5 Years</p>
                        <p class="desc">Preparing your child for a smooth transition to primary school.</p>
                    </div>
                </div>

            </div>
            <div class="text-center" style="margin-top: 2rem;">
                <a href="programs.php" class="btn btn-pink">View All Programs</a>
            </div>
        </div>

        <!-- Why Choose Us Area -->
        <div class="why-choose-col">
            <h2 class="section-heading" style="text-align: left; padding-left: 10px;">Why Choose Us?</h2>
            <ul class="features-list">
                <li><span class="feature-icon" style="background: #f59e0b;"><i class="fa-solid fa-laptop-code"></i></span> Smart Digital Classrooms</li>
                <li><span class="feature-icon" style="background: #10b981;"><i class="fa-solid fa-flask"></i></span> Montessori Lab Setup</li>
                <li><span class="feature-icon" style="background: #3b82f6;"><i class="fa-solid fa-puzzle-piece"></i></span> Activity Based Learning</li>
                <li><span class="feature-icon" style="background: #6366f1;"><i class="fa-solid fa-video"></i></span> CCTV Surveillance</li>
                <li><span class="feature-icon" style="background: #14b8a6;"><i class="fa-solid fa-snowflake"></i></span> AC Classrooms</li>
                <li><span class="feature-icon" style="background: var(--pink);"><i class="fa-solid fa-heart"></i></span> Hygienic & Safe Environment</li>
                <li><span class="feature-icon" style="background: #8b5cf6;"><i class="fa-solid fa-tree"></i></span> Well Designed Playground</li>
                <li><span class="feature-icon" style="background: #10b981;"><i class="fa-solid fa-child"></i></span> Day Care Facility</li>
            </ul>
        </div>

        <!-- Image Area -->
        <div class="image-col">
            <img src="assets/images/classroom_mural.png" alt="Classroom" style="border-radius: 15px; width: 100%; height: 100%; object-fit: cover; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
        </div>

    </div>
</section>

<script>
const heroImages = [
    'assets/images/hero_graphic.png',
    'assets/images/hero_graphic_2.png',
    'assets/images/hero_graphic_3.png'
];
let currentSlide = 0;

function changeHero(direction) {
    currentSlide = (currentSlide + direction + heroImages.length) % heroImages.length;
    const heroSection = document.getElementById('hero-slider-section');

    if (heroSection) {
        // Apply the same light overlay to dynamically loaded images
        heroSection.style.backgroundImage = `linear-gradient(rgba(255, 255, 255, 0.82), rgba(255, 255, 255, 0.82)), url(${heroImages[currentSlide]})`;
    }
}

setInterval(() => {
    changeHero(1);
}, 6000);
</script>

<?php include 'includes/footer.php'; ?>
