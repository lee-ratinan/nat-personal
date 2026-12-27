<footer id="footer" class="footer">
    <div class="container footer-top">
        <div class="row gy-4">
            <div class="col-lg-4 col-md-12 footer-about">
                <a href="<?= base_url($locale) ?>" class="logo d-flex align-items-center">
                    <span class="sitename"><?= lang('Home.system.site-name-head') ?></span>
                </a>
                <p><?= lang('Home.system.footer-msg') ?></p>
            </div>
            <?php foreach (config('SiteMenu')->groups as $group => $pages) : ?>
                <nav class="col-lg col-md-4 col-6 footer-links" aria-labelledby="menu-<?= $group ?>">
                    <h4 id="menu-<?= $group ?>"><?= lang('Home.system.groups.' . $group) ?></h4>
                    <ul>
                        <?php foreach ($pages as $page) : ?>
                            <li><?= menu_link($page, $locale, $slug) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </nav>
            <?php endforeach; ?>
            <nav class="col-lg col-md-4 col-6 footer-links" aria-labelledby="menu-language">
                <h4 id="menu-language"><?= lang('Home.system.groups.language') ?></h4>
                <ul>
                    <?php include "_language_links.php"; ?>
                </ul>
            </nav>
        </div>
    </div>
    <div class="container copyright text-center mt-4">
        <p><?= lang('Home.system.copyright', [date('Y')]) ?></p>
    </div>
</footer>
<!-- Scroll Top -->
<a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>
<!-- Preloader -->
<div id="preloader"></div>
<!-- Vendor JS Files -->
<script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/vendor/php-email-form/validate.js') ?>"></script>
<script src="<?= base_url('assets/vendor/aos/aos.js') ?>"></script>
<script src="<?= base_url('assets/vendor/waypoints/noframework.waypoints.js') ?>"></script>
<script src="<?= base_url('assets/vendor/glightbox/js/glightbox.min.js') ?>"></script>
<script src="<?= base_url('assets/vendor/imagesloaded/imagesloaded.pkgd.min.js') ?>"></script>
<script src="<?= base_url('assets/vendor/isotope-layout/isotope.pkgd.min.js') ?>"></script>
<script src="<?= base_url('assets/vendor/swiper/swiper-bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/js/aos-random.js') ?>?v=<?= filemtime(FCPATH . 'assets/js/aos-random.js') ?>"></script>
<!-- Main JS File -->
<script src="<?= base_url('assets/js/main.min.js') ?>"></script>