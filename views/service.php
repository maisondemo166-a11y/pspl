<main class="service-page">
    <section class="service-hero" aria-labelledby="service-hero-title">
        <img src="/assets/images/service-hero-blueprint.png" alt="Architects discussing a building blueprint" />
        <div class="service-container service-hero__inner">
            <h1 id="service-hero-title">Services</h1>
            <p>We’re here to support your logistics needs. Reach out to us for inquiries, quotes,<br class="desktop-only"> or assistance.</p>
        </div>
    </section>

    <section class="service-intro" aria-labelledby="services-title">
        <div class="service-container service-heading">
            <h2 id="services-title">Our Services</h2>
            <div class="section-rule" aria-hidden="true"><span></span><b></b><span></span></div>
        </div>
        <div class="service-container service-intro__layout">
            <div class="service-intro__copy">
                <h3>Every Thing From<br>The First Side</h3>
                <p>Most developers assemble a different company for each stage and leave once the keys are handed over. We do not. The same business that buys the land still owns the building twenty years later, which changes what gets specified and how carefully it gets done.</p>
                <a class="home-button home-button--blue" href="/contact">Get In Touch <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            </div>
            <img src="/assets/images/service-building.png" alt="Contemporary curved building and landscaped steps" />
        </div>
    </section>

    <section class="service-offer" aria-labelledby="offer-title">
        <div class="service-container service-heading">
            <h2 id="offer-title">What We Offer</h2>
            <div class="section-rule" aria-hidden="true"><span></span><b></b><span></span></div>
            <p>Our object in the construction of the state is the greatest happiness of the whole, and<br class="desktop-only"> not that of any one class. Our object in the construction of the state is the greatest<br class="desktop-only"> happiness of the whole, and not that of any one class.</p>
        </div>
        <div class="service-container offer-grid">
            <?php for ($offer = 0; $offer < 6; $offer++): ?>
                <a href="/contact" class="offer-card">
                    <i class="fa-solid fa-building" aria-hidden="true"></i>
                    <h3>Development</h3>
                    <p>Site finding, feasibility, planning and public consultation, funded from our own balance sheet.</p>
                </a>
            <?php endfor; ?>
        </div>
    </section>

    <section class="service-sector" aria-labelledby="sector-title">
        <div class="service-container service-heading">
            <h2 id="sector-title">Sector Focus</h2>
            <div class="section-rule" aria-hidden="true"><span></span><b></b><span></span></div>
            <p>Our object in the construction of the state is the greatest happiness of the whole, and<br class="desktop-only"> not that of any one class. Our object in the construction of the state is the greatest<br class="desktop-only"> happiness of the whole, and not that of any one class.</p>
        </div>
        <div class="service-container sector-grid">
            <?php for ($sector = 0; $sector < 3; $sector++): ?>
                <article>
                    <img src="/assets/images/service-building.png" alt="Purpose-built rental development" />
                    <h3>Build to recent</h3>
                    <p>Purpose-built rental blocks, from forty units to two hundred and forty.</p>
                </article>
            <?php endfor; ?>
        </div>
    </section>

    <section class="service-charge" aria-labelledby="charge-title">
        <div class="service-container service-heading">
            <h2 id="charge-title">How We Charge</h2>
            <div class="section-rule" aria-hidden="true"><span></span><b></b><span></span></div>
        </div>
        <div class="service-container service-charge__layout">
            <div>
                <h3>Open Book On Every<br>Projects.</h3>
                <p>Our object in the construction of the state is the greatest happiness of the whole, and not that of any one class.</p>
            </div>
            <ul>
                <?php for ($charge = 0; $charge < 5; $charge++): ?>
                    <li><i class="fa-solid fa-check" aria-hidden="true"></i> Construction at cost plus a published margin</li>
                <?php endfor; ?>
            </ul>
        </div>
    </section>

    <section class="service-faq" aria-labelledby="service-faq-title">
        <div class="service-container service-faq__layout">
            <div class="service-faq__content">
                <h2 id="service-faq-title">FAQ</h2>
                <p>Our object in the construction of the state is the greatest happiness of the whole, and not that of any one class.</p>
                <div class="faq-list">
                    <?php for ($faq = 0; $faq < 4; $faq++): ?>
                        <div class="faq-item">
                            <button type="button" aria-expanded="false">Find Builder And Subs</button>
                            <div class="faq-item__answer" hidden>PSPL connects each project with experienced builders and trusted specialists.</div>
                        </div>
                    <?php endfor; ?>
                </div>
                <a class="home-button home-button--blue" href="/contact">Get In Touch <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            </div>
            <img src="/assets/images/faq-tower.png" alt="Modern residential tower" />
        </div>
    </section>
</main>
