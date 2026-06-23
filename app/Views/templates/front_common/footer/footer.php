<!-- footer -->
<?php $settings = getSettings();
// Decode JSON fields
$contactNumbers = json_decode($settings['contact_numbers'] ?? '[]', true);
$contactEmails = json_decode($settings['contact_emails'] ?? '[]', true);
$socialLinks = json_decode($settings['social_links'] ?? '{}', true);
?>
<section class="icons">
    <div class="container py-3">
        <div class="stats-wrapper rounded-4">

            <div class="stat-item">
                <img src="<?php echo base_url('uploads/settings/usp/' . ($settings['usp_icon1'] ?? '')); ?>" />
                <div class="pt-2">
                    <h5><?php echo htmlspecialchars($settings['usp_name1'] ?? ''); ?></h5>
                    <p><?php echo htmlspecialchars($settings['usp_subname1'] ?? ''); ?></p>
                </div>
            </div>



            <div class="stat-item">
                <img src="<?php echo base_url('uploads/settings/usp/' . ($settings['usp_icon2'] ?? '')); ?>" />
                <div class="pt-2">
                    <h5><?php echo htmlspecialchars($settings['usp_name2'] ?? ''); ?></h5>
                    <p><?php echo htmlspecialchars($settings['usp_subname2'] ?? ''); ?></p>
                </div>
            </div>


            <div class="stat-item">
                <img src="<?php echo base_url('uploads/settings/usp/' . ($settings['usp_icon3'] ?? '')); ?>" />
                <div class="pt-2">
                    <h5><?php echo htmlspecialchars($settings['usp_name3'] ?? ''); ?></h5>
                    <p><?php echo htmlspecialchars($settings['usp_subname3'] ?? ''); ?></p>
                </div>
            </div>


            <div class="stat-item">
                <img src="<?php echo base_url('uploads/settings/usp/' . ($settings['usp_icon4'] ?? '')); ?>" />
                <div class="pt-2">
                    <h5><?php echo htmlspecialchars($settings['usp_name4'] ?? ''); ?></h5>
                    <p>
                        <?php echo htmlspecialchars($settings['usp_subname4'] ?? ''); ?>
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

</main>

<!-- footer -->
<footer class="footer-section py-md-5 py-5 text-light ">
    <div class="container pt-md-5">
        <div class="row justify-content-between">
            <div class="col-lg-5 col-md-6">
                <!-- About -->
                <img src="<?php
                $footerLogo = !empty($settings['footer_logo']) && file_exists('uploads/settings/' . $settings['footer_logo'])
                    ? base_url('uploads/settings/' . $settings['footer_logo'])
                    : base_url('assets/front/img/icons/logo.png');
                echo $footerLogo;
                ?>" class="img-fluid pb-4" alt="Footer Logo" />
                <?= $settings['footer_text']; ?>

                <div class="">
                    <!-- Location A -->
                    <?php if (!empty($settings['loc_name_a']) || !empty($settings['loc_address_a'])): ?>
                        <div class="d-flex address-item my-3">
                            <i class="bi bi-geo-alt"></i>
                            <div class="address-content fw-light">
                                <p class="w-75">
                                    <?= nl2br(htmlspecialchars($settings['loc_address_a'] ?? '')) ?>
                                </p>
                                <?php if (!empty($settings['loc_map_a'])): ?>
                                    <a href="<?= htmlspecialchars($settings['loc_map_a']) ?>"
                                        class="address-btn rounded-4 align-items-center ps-3 mt-3 gap-2 d-inline-flex"
                                        target="_blank">
                                        Take Me There
                                        <i class="bi bi-arrow-up-right btn-icon border-0 fw-semibold"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Location B -->
                    <?php if (!empty($settings['loc_name_b']) || !empty($settings['loc_address_b'])): ?>
                        <div class="d-flex address-item my-3">
                            <i class="bi bi-geo-alt"></i>
                            <div class="address-content fw-light">
                                <p class="w-75">
                                    <?= nl2br(htmlspecialchars($settings['loc_address_b'] ?? '')) ?>
                                </p>
                                <?php if (!empty($settings['loc_map_b'])): ?>
                                    <a href="<?= htmlspecialchars($settings['loc_map_b']) ?>"
                                        class="address-btn rounded-4 align-items-center ps-3 mt-3 gap-2 d-inline-flex"
                                        target="_blank">
                                        Take Me There
                                        <i class="bi bi-arrow-up-right btn-icon border-0 fw-semibold"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Contact Numbers -->
                    <?php if (!empty($contactNumbers)): ?>
                        <?php foreach ($contactNumbers as $number): ?>
                            <div class="d-flex address-item my-3">
                                <i class="bi bi-telephone"></i>
                                <p class="mt-2"><?= htmlspecialchars($number) ?></p>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="d-flex address-item my-3">
                            <i class="bi bi-telephone"></i>
                            <p class="mt-2">+91-9044144999</p>
                        </div>
                    <?php endif; ?>

                    <!-- Contact Emails -->
                    <div class="d-flex address-item my-3">
                        <i class="bi bi-envelope"></i>
                        <div class="address-content lh-base">
                            <ul class="list-unstyled small text-black">
                                <?php if (!empty($contactEmails)): ?>
                                    <?php foreach ($contactEmails as $email): ?>
                                        <li>
                                            <a href="mailto:<?= htmlspecialchars($email) ?>"
                                                class="text-decoration-none text-black">
                                                <?= htmlspecialchars($email) ?>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <li><a href="mailto:info@atootply.com"
                                            class="text-decoration-none text-black">info@atootply.com</a></li>
                                    <li><a href="mailto:sales@atootply.com"
                                            class="text-decoration-none text-black">sales@atootply.com</a></li>
                                    <li><a href="mailto:enquiry@atootply.com"
                                            class="text-decoration-none text-black">enquiry@atootply.com</a></li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 col-md-6 px-md-0 px-4">
                <div class="row">
                    <!-- Quick Links -->
                    <div class="col-lg-4 col-md-6">
                        <h6 class="fw-noramal mb-3">Quick Links</h6>
                        <ul class="list-unstyled small fw-light">
                            <li><a href="<?php echo base_url(); ?>" class="footer-link">Home</a></li>
                            <li><a href="<?php echo base_url(); ?>about" class="footer-link">About Us</a></li>
                            <li><a href="<?php echo base_url(); ?>blog" class="footer-link">Blogs</a></li>
                            <li><a href="<?php echo base_url(); ?>contact" class="footer-link">Contact Us</a></li>
                        </ul>
                    </div>

                    <!-- Policies -->
                    <div class="col-lg-4 col-md-6">
                        <h6 class="fw-noramal mb-3">Products</h6>
                        <ul class="list-unstyled small fw-light">
                            <?php
                            $allProducts = getproducts();

                            foreach ($allProducts as $index => $product):
                                ?>
                                <li>
                                    <a href="<?= base_url('product/' . $product['category_slug'] . '/' . $product['slug']) ?>"
                                        class="footer-link">
                                        <?= htmlspecialchars($product['name']) ?>
                                    </a>
                                </li>
                                <?php
                            endforeach;
                            ?>
                        </ul>
                    </div>

                    <!-- Donation Section -->
                    <div class="col-lg-4 col-md-6">
                        <h6 class="fw-noramal mb-3">Helps</h6>
                        <ul class="list-unstyled small fw-light">
                            <li>
                                <a href="<?php echo base_url(); ?>term-condition" class=" footer-link">Terms &
                                    Conditions</a>
                            </li>
                            <li><a href="<?php echo base_url(); ?>privacy-policy" class="footer-link">Privacy Policy</a>
                            </li>
                            <li><a href="<?php echo base_url(); ?>refund-policy" class="footer-link">Refund Policy</a>
                            </li>
                            <!-- <li><a href="<?php echo base_url(); ?>faq" class="footer-link">FAQ</a></li> -->
                        </ul>
                    </div>

                    <div class="col-lg-12">
                        <div class="row align-items-center my-3">
                            <!-- Form Section -->
                            <div class="col-lg-9">
                                <div class="form-section">
                                    <h6 class="fw-bold mb-3">GET IN TOUCH</h6>

                                    <?php if (session()->has('footer_success')): ?>
                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                            <i class="bi bi-check-circle me-2"></i>
                                            <?= session('footer_success') ?>
                                            <button type="button" class="btn-close btn-close-white"
                                                data-bs-dismiss="alert"></button>
                                        </div>
                                    <?php endif; ?>

                                    <?php if (session()->has('footer_error')): ?>
                                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                            <i class="bi bi-exclamation-triangle me-2"></i>
                                            <?= session('footer_error') ?>
                                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                        </div>
                                    <?php endif; ?>

                                    <form action="<?= base_url('contact/quick') ?>" method="post"
                                        id="footerEnquiryForm">
                                        <?= csrf_field() ?>

                                        <div class="row g-3">
                                            <div class="col-md-6 col-6">
                                                <input type="text" name="first_name"
                                                    class="form-control custom-input <?= session('footer_errors.first_name') ? 'is-invalid' : '' ?>"
                                                    placeholder="First Name" value="<?= old('first_name') ?>" required>
                                                <?php if (session('footer_errors.first_name')): ?>
                                                    <div class="invalid-feedback">
                                                        <?= session('footer_errors.first_name') ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>

                                            <div class="col-md-6 col-6">
                                                <input type="text" name="last_name" class="form-control custom-input"
                                                    placeholder="Last Name" value="<?= old('last_name') ?>">
                                            </div>

                                            <div class="col-md-6 col-6">
                                                <input type="email" name="email"
                                                    class="form-control custom-input <?= session('footer_errors.email') ? 'is-invalid' : '' ?>"
                                                    placeholder="Email" value="<?= old('email') ?>" required>
                                                <?php if (session('footer_errors.email')): ?>
                                                    <div class="invalid-feedback">
                                                        <?= session('footer_errors.email') ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>

                                            <div class="col-md-6 col-6">
                                                <input type="tel" name="phone"
                                                    class="form-control custom-input <?= session('footer_errors.phone') ? 'is-invalid' : '' ?>"
                                                    placeholder="Phone Number" value="<?= old('phone') ?>" required>
                                                <?php if (session('footer_errors.phone')): ?>
                                                    <div class="invalid-feedback">
                                                        <?= session('footer_errors.phone') ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>

                                        <button type="submit" class="btn g-btn mt-3">
                                            Submit Enquiry
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <!-- Social Icons -->
                            <!-- <div class="col-lg-3">
                  
                 
                </div> -->
                        </div>
                        <div class="social bottom justify-content-between mt-4">
                           
                            <ul class="gap-1 gap-lg-2 list-unstyled d-flex">
                                <li class="social-icon">
                                    <a href="https://www.facebook.com/people/Atoot-Ply/100090303472221/"
                                        target="_blank">
                                        <i class="bi bi-facebook"></i>
                                    </a>
                                </li>
                                <li class="social-icon">
                                    <a href="https://www.instagram.com/atootply/" target="_blank">
                                        <i class="bi bi-instagram"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Bar -->
        <div
            class="copyright mt-md-4 pt-md-3 mt-2 d-flex justify-content-between small text-secondary flex-column flex-sm-row align-items-center align-items-sm-center">
            <p class="mb-0">© Copyright 2026. All Rights Reserved.</p>
            <p class="mb-0">Powered by <a href="#" class="text-decoration-none  text-warning fw-semibold">Doors <span
                        class="text-dark">Studio</span></a></p>
        </div>
    </div>
</footer>
<!-- Sticky Social Sidebar -->
<!-- <div class="sticky-social">
    <ul class="list-unstyled mb-0">
        <?php
        $socialIcons = [
            'facebook' => 'bi bi-facebook',
            'instagram' => 'bi bi-instagram',
            'twitter' => 'bi bi-twitter-x',
            'youtube' => 'bi bi-youtube',
            'linkedin' => 'bi bi-linkedin',
            'whatsapp' => 'bi bi-whatsapp',
            'pinterest' => 'bi bi-pinterest',
            'telegram' => 'bi bi-telegram'
        ];

        if (!empty($socialLinks) && is_array($socialLinks)):
            foreach ($socialLinks as $platform => $url):
                $icon = $socialIcons[$platform] ?? 'bi bi-link';
                ?>
                <li class="social-icon">
                    <a href="<?= htmlspecialchars($url) ?>" target="_blank" rel="noopener noreferrer">
                        <i class="<?= $icon ?>"></i>
                    </a>
                </li>
                <?php
            endforeach;
        else:
            ?>
            <li class="social-icon"><a href="#"><i class="bi bi-facebook"></i></a></li>
            <li class="social-icon"><a href="#"><i class="bi bi-instagram"></i></a></li>
            <li class="social-icon"><a href="#"><i class="bi bi-twitter-x"></i></a></li>
        <?php endif; ?>
    </ul>
</div> -->

<div class="sticky-social whatshapp">
<i class="bi bi-whatsapp"></i>
</div>