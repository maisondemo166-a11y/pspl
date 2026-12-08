<main class="home-page">
    <section class="home-hero" aria-labelledby="hero-title">
        <img class="home-hero__image" src="/assets/images/banner.jpeg" alt="Glass building reflecting a blue sky" />
        <div class="home-hero__shade"></div>
        <div class="home-container home-hero__inner">
            <div class="home-hero__content">
                <h1 id="hero-title">We take your<br>dream home and<br>make it real</h1>
                <p>PSPL offers a bespoke collection of architectural properties,<br class="desktop-only"> where with spaces that transcend traditional living.</p>
                <a class="home-button home-button--light" href="#about">Get Started <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            </div>
        </div>
    </section>

    <section id="about" class="home-section home-about" aria-labelledby="about-title">
        <div class="home-container home-section__inner">
            <h2 id="about-title">About</h2>
            <div class="section-rule" aria-hidden="true"><span></span><b></b><span></span></div>
            <p class="section-intro">Our object in the construction of the state is the greatest happiness of the whole, and<br class="desktop-only"> not that of any one class. Our object in the construction of the state is the greatest<br class="desktop-only"> happiness of the whole, and not that of any one class.</p>
            <img class="home-about__image" src="/assets/images/about-skyscrapers.png" alt="Modern skyscrapers viewed from below" />
        </div>
    </section>

    <section id="services" class="home-section home-services" aria-labelledby="services-title">
        <div class="home-container home-section__inner">
            <h2 id="services-title">Our Services</h2>
            <div class="section-rule" aria-hidden="true"><span></span><b></b><span></span></div>
            <p class="section-intro">Our object in the construction of the state is the greatest happiness of the whole, and<br class="desktop-only"> not that of any one class. Our object in the construction of the state is the greatest<br class="desktop-only"> happiness of the whole, and not that of any one class.</p>

            <div class="service-grid">
                <a class="service-card" href="/services">
                    <div class="service-card__body">
                        <span>Service</span>
                        <div class="service-card__title"><h3>Design</h3><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></div>
                        <p>PSPL offers a bespoke collection of all architectural properties, transcend traditional living.</p>
                    </div>
                    <img src="/assets/images/service-building.png" alt="Contemporary architectural design" />
                </a>
                <a class="service-card" href="/services">
                    <div class="service-card__body">
                        <span>Service</span>
                        <div class="service-card__title"><h3>Construction</h3><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></div>
                        <p>PSPL offers a bespoke collection of all architectural properties, transcend traditional living.</p>
                    </div>
                    <img src="/assets/images/service-building.png" alt="Modern building construction" />
                </a>
                <a class="service-card" href="/services">
                    <div class="service-card__body">
                        <span>Service</span>
                        <div class="service-card__title"><h3>After Care</h3><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></div>
                        <p>PSPL offers a bespoke collection of all architectural properties, transcend traditional living.</p>
                    </div>
                    <img src="/assets/images/service-building.png" alt="Completed building after care" />
                </a>
            </div>
        </div>
    </section>

    <section class="home-values" aria-labelledby="values-title">
        <div class="home-values__top">
            <div class="home-container home-values__heading">
                <h2 id="values-title">Work In Values</h2>
                <div class="section-rule" aria-hidden="true"><span></span><b></b><span></span></div>
                <p class="section-intro">Our object in the construction of the state is the greatest happiness of the whole, and<br class="desktop-only"> not that of any one class. Our object in the construction of the state is the greatest<br class="desktop-only"> happiness of the whole, and not that of any one class.</p>
            </div>
        </div>
        <div class="home-container value-grid">
            <article><div class="value-badge">Why?</div><h3>Best Quality</h3><p>Our object in the construction of the state is the greatest of the whole, and not that of any one class.</p></article>
            <article><div class="value-badge">How?</div><h3>Best Quality</h3><p>Our object in the construction of the state is the greatest of the whole, and not that of any one class.</p></article>
            <article><div class="value-badge">What?</div><h3>Best Quality</h3><p>Our object in the construction of the state is the greatest of the whole, and not that of any one class.</p></article>
        </div>
    </section>

    <section id="projects" class="home-section home-projects" aria-labelledby="projects-title">
        <div class="home-container home-section__inner">
            <h2 id="projects-title">Our Projects</h2>
            <div class="section-rule" aria-hidden="true"><span></span><b></b><span></span></div>
            <p class="section-intro">Our object in the construction of the state is the greatest happiness of the whole, and<br class="desktop-only"> not that of any one class. Our object in the construction of the state is the greatest<br class="desktop-only"> happiness of the whole, and not that of any one class.</p>

            <div class="project-grid">
                <?php for ($project = 0; $project < 4; $project++): ?>
                    <article class="project-card">
                        <img src="/assets/images/project-building.png" alt="Emerald Hills Residence exterior" />
                        <h3>Emerald Hills<br>Residence</h3>
                        <p>A modern luxury residence designed with open living spaces, natural lighting, and elegant finishes to enhance comfort and contemporary family living.</p>
                        <a class="home-button home-button--blue" href="/services"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i> View Project</a>
                    </article>
                <?php endfor; ?>
            </div>
        </div>
    </section>

    <section id="professionals" class="home-professionals" aria-labelledby="professionals-title">
        <div class="home-professionals__top">
            <div class="home-container home-professionals__heading">
                <h2 id="professionals-title">Our Professionals</h2>
                <div class="section-rule" aria-hidden="true"><span></span><b></b><span></span></div>
                <p class="section-intro">Our object in the construction of the state is the greatest happiness of the whole, and<br class="desktop-only"> not that of any one class. Our object in the construction of the state is the greatest<br class="desktop-only"> happiness of the whole, and not that of any one class.</p>
            </div>
        </div>
        <div class="home-container professional-grid">
            <?php for ($person = 0; $person < 3; $person++): ?>
                <article>
                    <img src="/assets/images/professional-manager.png" alt="Sara Mordoc, Manager" />
                    <h3>Sara Mordoc</h3>
                    <span>Manager</span>
                </article>
            <?php endfor; ?>
        </div>
    </section>

    <section class="home-faq" aria-labelledby="faq-title">
        <div class="home-container home-faq__grid">
            <div class="home-faq__content">
                <h2 id="faq-title">FAQ</h2>
                <p>Our object in the construction of the state is the greatest happiness of the whole, and not that of any one class.</p>
                <div class="faq-list">
                    <?php for ($faq = 0; $faq < 4; $faq++): ?>
                        <div class="faq-item">
                            <button type="button" aria-expanded="false">Find Builder And Subs</button>
                            <div class="faq-item__answer" hidden>PSPL connects every project with experienced builders and trusted specialists.</div>
                        </div>
                    <?php endfor; ?>
                </div>
                <a class="home-button home-button--blue" href="/contact">Get In Touch <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            </div>
            <img class="home-faq__image" src="/assets/images/faq-tower.png" alt="Modern residential tower" />
        </div>
    </section>
</main>
