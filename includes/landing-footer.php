<!-- Footer -->
<footer class="bg-surface-container-lowest border-t border-outline-variant py-stack-xl px-margin-desktop">
<div class="max-w-container-max mx-auto grid grid-cols-2 md:grid-cols-4 gap-gutter">
    <div class="col-span-2">
        <div class="flex items-center gap-stack-sm mb-stack-md">
            <img class="h-10 w-10 rounded-full object-cover bg-white" src="<?php echo h(app_url('img/logoedusafe.png')); ?>" alt="EduSafe AI">
            <span class="font-headline-md text-headline-md font-bold text-on-surface">EduSafe AI</span>
        </div>
        <p class="text-body-sm text-on-surface-variant mb-stack-md">Tiên phong trong lĩnh vực sức khỏe và an toàn học sinh dựa trên AI cho lớp học hiện đại.</p>
        <div class="footer-contact text-body-sm text-on-surface-variant">
            <div>Hotline: <a href="tel:+84377487457">0377 487 457</a></div>
            <div>Email: <a href="mailto:contact@edusafe.vn">contact@edusafe.vn</a></div>
        </div>
    </div>
    <div>
        <h6 class="font-label-md text-on-surface mb-stack-md">Sản phẩm</h6>
        <ul class="space-y-2 text-body-sm text-on-surface-variant">
            <li class=""><a class="hover:text-primary transition-colors" href="features.php">Tính năng</a></li>
            <li class=""><a class="hover:text-primary transition-colors" href="pricing.php">Bảng giá</a></li>
            <li class=""><a class="hover:text-primary transition-colors" href="student/safety-map.php">Bản đồ nhiệt</a></li>
        </ul>
    </div>
    <div>
        <h6 class="font-label-md text-on-surface mb-stack-md">Liên hệ</h6>
        <ul class="space-y-2 text-body-sm text-on-surface-variant">
            <li><a class="hover:text-primary transition-colors" href="tel:+84377487457">Hotline: 0377 487 457</a></li>
            <li><a class="hover:text-primary transition-colors" href="mailto:contact@edusafe.vn">Email: contact@edusafe.vn</a></li>
        </ul>
    </div>
</div>
<div class="max-w-container-max mx-auto border-t border-outline-variant mt-stack-xl pt-stack-md text-center">
<p class="font-label-sm text-label-sm text-on-surface-variant">© 2026 EduSafe AI. Mọi quyền được bảo lưu. Xây dựng dựa trên sự tin tưởng và quyền riêng tư dữ liệu.</p>
</div>
</footer>
<script>
        const landingMenuButton = document.querySelector('[data-landing-menu-toggle]');
        const landingMobileMenu = document.getElementById('landingMobileMenu');

        if (landingMenuButton && landingMobileMenu) {
            landingMenuButton.addEventListener('click', () => {
                const isHidden = landingMobileMenu.classList.contains('hidden');
                landingMobileMenu.classList.toggle('hidden');
                landingMenuButton.setAttribute('aria-expanded', String(isHidden));
            });

            landingMobileMenu.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', () => {
                    landingMobileMenu.classList.add('hidden');
                    landingMenuButton.setAttribute('aria-expanded', 'false');
                });
            });
        }

        // Smooth scroll micro-interaction for navbar links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Simple visibility observer for scroll animations
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('opacity-100', 'translate-y-0');
                    entry.target.classList.remove('opacity-0', 'translate-y-10');
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.bento-card').forEach(card => {
            card.classList.add('opacity-0', 'translate-y-10', 'transition-all', 'duration-700');
            observer.observe(card);
        });
    </script>


</body></html>
