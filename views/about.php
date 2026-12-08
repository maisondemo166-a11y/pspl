<main class="about-page">
    <section class="about-hero" aria-labelledby="about-hero-title">
        <img src="/assets/images/about-hero-crane.png" alt="Construction crane beside a modern building" />
        <div class="about-hero__inner about-container">
            <div class="about-hero__content">
                <h1 id="about-hero-title">Your Trusted Partner<br>in Real Estate</h1>
                <p>At Luxey, we are passionate about connecting people<br class="desktop-only"> with their dream homes. Our mission is to simplify<br class="desktop-only"> the real estate journey</p>
                <div class="about-hero__actions">
                    <a class="home-button home-button--blue" href="/services">Explore Properties <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                    <a class="home-button home-button--light" href="/contact">Get Started <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                </div>
            </div>
        </div>
    </section>

    <section class="about-story about-block" aria-labelledby="story-title">
        <div class="about-container about-heading">
            <h2 id="story-title">Our Story</h2>
            <div class="section-rule" aria-hidden="true"><span></span><b></b><span></span></div>
            <p>Our object in the construction of the state is the greatest happiness of the whole, and<br class="desktop-only"> not that of any one class. Our object in the construction of the state is the greatest<br class="desktop-only"> happiness of the whole, and not that of any one class.</p>
        </div>
        <div class="about-container about-story__gallery">
            <img src="/assets/images/about-story-building.png" alt="Modern white apartment building" />
            <img src="/assets/images/service-building.png" alt="Contemporary building and landscaped steps" />
            <img src="/assets/images/about-story-building.png" alt="Modern white apartment building" />
        </div>
    </section>

    <section class="about-principles about-block" aria-labelledby="principles-title">
        <div class="about-container about-heading">
            <h2 id="principles-title">Our Guiding Principle</h2>
            <div class="section-rule" aria-hidden="true"><span></span><b></b><span></span></div>
            <p>Our object in the construction of the state is the greatest happiness of the whole, and<br class="desktop-only"> not that of any one class. Our object in the construction of the state is the greatest<br class="desktop-only"> happiness of the whole, and not that of any one class.</p>
        </div>
        <div class="about-container principle-grid">
            <?php for ($principle = 0; $principle < 3; $principle++): ?>
                <article>
                    <div class="principle-icon"><i class="fa-solid fa-user" aria-hidden="true"></i></div>
                    <h3>Customer-Centric<br>Approach</h3>
                    <p>Your satisfaction is our top priority. We are dedicated to providing personalized service and support to help you find the perfect property.</p>
                </article>
            <?php endfor; ?>
        </div>
    </section>

    <section class="about-why about-block" aria-labelledby="why-title">
        <div class="about-container about-heading">
            <h2 id="why-title">Why Choose PSPL?</h2>
            <div class="section-rule" aria-hidden="true"><span></span><b></b><span></span></div>
            <p>Our object in the construction of the state is the greatest happiness of the whole, and<br class="desktop-only"> not that of any one class. Our object in the construction of the state is the greatest<br class="desktop-only"> happiness of the whole, and not that of any one class.</p>
        </div>
        <div class="about-container about-why__image">
            <img src="/assets/images/about-why-building.png" alt="Modern residential tower under a blue sky" />
        </div>
        <div class="about-container why-grid">
            <?php for ($feature = 0; $feature < 3; $feature++): ?>
                <article>
                    <i class="fa-solid fa-hand-holding-house" aria-hidden="true"></i>
                    <h3>Extensive Property Listings</h3>
                    <p>A diverse range of properties to<br>suit every need and budget.</p>
                </article>
            <?php endfor; ?>
        </div>
    </section>

    <section class="about-process about-block" aria-labelledby="process-title">
        <div class="about-container about-heading">
            <h2 id="process-title">How We Work</h2>
            <div class="section-rule" aria-hidden="true"><span></span><b></b><span></span></div>
            <p>Our object in the construction of the state is the greatest happiness of the whole, and<br class="desktop-only"> not that of any one class. Our object in the construction of the state is the greatest<br class="desktop-only"> happiness of the whole, and not that of any one class.</p>
        </div>
        <div class="about-container process-list">
            <?php for ($step = 0; $step < 6; $step++): ?>
                <a href="/services" class="process-row">
                    <span class="process-row__number"><?= str_pad((string) ($step + 1), 2, '0', STR_PAD_LEFT) ?></span>
                    <div><h3>Start with<br>the site</h3><p>Every place has its own light, access, scale and surroundings.</p></div>
                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
            <?php endfor; ?>
        </div>
    </section>

    <section class="about-home about-block" aria-labelledby="home-title">
        <div class="about-container about-heading">
            <h2 id="home-title">Your Home</h2>
            <div class="section-rule" aria-hidden="true"><span></span><b></b><span></span></div>
        </div>
        <div class="about-container about-home__layout">
            <div class="about-home__copy">
                <h3>Build Together<br>Own Future</h3>
                <p>Our object in the construction of the state is the greatest happiness of the whole, and not that of any one class. Our object in the construction of the state is the greatest happiness of the whole, and not that of any one class.</p>
                <a class="home-button home-button--blue" href="/contact">Get In Touch <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            </div>
            <div class="about-home__collage">
                <img class="about-home__upper" src="/assets/images/about-home-building.png" alt="Contemporary home with large windows and greenery" />
                <img class="about-home__lower" src="/assets/images/about-home-building.png" alt="Modern home with a blue glass balcony" />
                <img class="about-home__side" src="/assets/images/service-building.png" alt="Modern building beneath a blue sky" />
            </div>
        </div>
    </section>
</main>
