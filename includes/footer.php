    </main>
    <footer class="main-footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Mauri-Coding</h3>
                    <p><?php echo t('footer_tagline'); ?></p>
                </div>
                <div class="footer-section">
                    <h4><?php echo t('footer_quick_links'); ?></h4>
                    <ul>
                        <li><a href="index.php"><?php echo t('nav_home'); ?></a></li>
                        <li><a href="about.php"><?php echo t('nav_about'); ?></a></li>
                        <li><a href="services.php"><?php echo t('nav_services'); ?></a></li>
                        <li><a href="projects.php"><?php echo t('nav_projects'); ?></a></li>
                        <li><a href="contact.php"><?php echo t('nav_contact'); ?></a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4><?php echo t('footer_services'); ?></h4>
                    <ul>
                        <li><a href="services.php#website"><?php echo t('service_website'); ?></a></li>
                        <li><a href="services.php#webapp"><?php echo t('service_webapp'); ?></a></li>
                        <li><a href="services.php#backend"><?php echo t('service_backend'); ?></a></li>
                        <li><a href="services.php#maintenance"><?php echo t('service_maintenance'); ?></a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4><?php echo t('footer_contact'); ?></h4>
                    <p><?php echo t('footer_ready'); ?></p>
                    <div class="footer-contact-info">
                        <a href="tel:+22232730432" class="footer-phone">📞 +222 32 73 04 32</a>
                        <a href="tel:+22220304683" class="footer-phone">📞 +222 20304683</a>
                        <a href="mailto:talebchrif200@gmail.com" class="footer-email">📧 talebchrif200@gmail.com</a>
                        <a href="mailto:alietud79@gmail.com" class="footer-email">📧 alietud79@gmail.com</a>
                    </div>
                    <div class="footer-social">
                        <a href="https://wa.me/22232730432" target="_blank" class="social-btn whatsapp-btn" title="WhatsApp">
                            💬
                        </a>
                        <a href="https://t.me/+22232730432" target="_blank" class="social-btn telegram-btn" title="Telegram">
                            ✈️
                        </a>
                    </div>
                    <a href="contact.php" class="btn btn-primary" style="margin-top: 1rem;"><?php echo t('footer_get_touch'); ?></a>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> Mauri-Coding. <?php echo t('footer_copyright'); ?></p>
            </div>
        </div>
    </footer>
    <script>
        // Mobile Menu Toggle
        const mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
        const mainNav = document.querySelector('.main-nav');
        const navLinks = document.querySelectorAll('.main-nav a');

        if (mobileMenuToggle) {
            mobileMenuToggle.addEventListener('click', function() {
                this.classList.toggle('active');
                mainNav.classList.toggle('active');
                document.body.style.overflow = mainNav.classList.contains('active') ? 'hidden' : '';
            });

            // Close menu when clicking on a link
            navLinks.forEach(link => {
                link.addEventListener('click', function() {
                    mobileMenuToggle.classList.remove('active');
                    mainNav.classList.remove('active');
                    document.body.style.overflow = '';
                });
            });

            // Close menu when clicking outside
            document.addEventListener('click', function(event) {
                const isClickInsideNav = mainNav.contains(event.target);
                const isClickOnToggle = mobileMenuToggle.contains(event.target);
                
                if (!isClickInsideNav && !isClickOnToggle && mainNav.classList.contains('active')) {
                    mobileMenuToggle.classList.remove('active');
                    mainNav.classList.remove('active');
                    document.body.style.overflow = '';
                }
            });

            // Close menu on escape key
            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape' && mainNav.classList.contains('active')) {
                    mobileMenuToggle.classList.remove('active');
                    mainNav.classList.remove('active');
                    document.body.style.overflow = '';
                }
            });
        }
    </script>
</body>
</html>
