    <footer class="site-footer">
        <div class="home-container site-footer__inner">
            <div class="site-footer__top">
                <img src="/assets/images/PSPL_LOGO.png" alt="PSPL - Prateek Seasworth Pvt Ltd" />
                <a class="home-button home-button--light" href="/contact">Get Started <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
            </div>
            <div class="site-footer__middle">
                <ul class="footer-contact">
                    <li><i class="fa-solid fa-phone" aria-hidden="true"></i><span>+91 7809433900</span></li>
                    <li><i class="fa-solid fa-location-dot" aria-hidden="true"></i><span>Plot No.167, Saheed Nagar Bhubaneswar,<br>Odisha 751007, India.</span></li>
                    <li><i class="fa-solid fa-envelope" aria-hidden="true"></i><span>info@maisontechnology.com</span></li>
                </ul>
                <?php for ($column = 0; $column < 3; $column++): ?>
                    <div class="footer-links">
                        <h3>Company</h3>
                        <a href="/about">About Us</a>
                        <a href="#professionals">Career</a>
                        <a href="/contact">Contact Us</a>
                        <?php if ($column === 0): ?><a href="#">Terms &amp; Conditions</a><?php endif; ?>
                    </div>
                <?php endfor; ?>
            </div>
            <div class="site-footer__bottom">
                <p>All rights reserved 2026 &copy; Maison Technology</p>
                <div class="footer-socials">
                    <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" aria-label="LinkedIn"><i class="fa-brands fa-linkedin"></i></a>
                </div>
                <div class="footer-legal"><a href="#">Privacy Cookie Policy</a><span>|</span><a href="#">Terms &amp; Condition</a><span>|</span><a href="#">License</a></div>
            </div>
        </div>
    </footer>
    <a class="back-to-top" href="#top" aria-label="Back to top">
        <i class="fa-solid fa-arrow-up" aria-hidden="true"></i>
    </a>
    <button class="enquiry-trigger" type="button" aria-haspopup="dialog" aria-controls="enquiry-dialog">
        <i class="fa-solid fa-envelope" aria-hidden="true"></i>
        <span>Enquire</span>
    </button>
    <dialog class="enquiry-dialog" id="enquiry-dialog" aria-labelledby="enquiry-title">
        <div class="enquiry-dialog__header">
            <h2 id="enquiry-title">Send an enquiry</h2>
            <button class="enquiry-dialog__close" type="button" aria-label="Close enquiry form">
                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
            </button>
        </div>
        <p>Tell us a little about what you are looking for.</p>
        <form class="enquiry-form">
            <label for="enquiry-name">Name</label>
            <input id="enquiry-name" name="name" autocomplete="name" required>

            <label for="enquiry-email">Email</label>
            <input id="enquiry-email" name="email" type="email" autocomplete="email" required>

            <label for="enquiry-phone">Phone (optional)</label>
            <input id="enquiry-phone" name="phone" type="tel" autocomplete="tel">

            <label for="enquiry-message">Message</label>
            <textarea id="enquiry-message" name="message" rows="4" required></textarea>

            <button class="home-button home-button--blue" type="submit">Send Enquiry <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
        </form>
        <p class="enquiry-dialog__note">Submitting opens your default email app.</p>
    </dialog>
</body>
</html>
