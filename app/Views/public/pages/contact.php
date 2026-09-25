<main>
    <section class="about-hero position-relative mt-5">
        <img src="<?php echo base_url(); ?>assets/front/img/pages/about-hero.jpg"
            class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover" alt="">

        <div class="position-absolute bottom-0 start-0 w-100 h-50 overlay-about"></div>
        <div
            class="position-relative z-1 d-flex align-items-center justify-content-center h-100 text-center text-white">
            <div class="container">

                <div class="d-flex align-items-center justify-content-center gap-3">

                    <!-- Left Line -->
                    <svg width="207" height="1" viewBox="0 0 207 1">
                        <path d="M0.5 0.5H205.779" stroke="white" stroke-opacity="0.32" stroke-linecap="round" />
                    </svg>

                    <!-- Center Content -->
                    <div class="text-center">
                        <h1 class="display-4 fw-medium mb-1">Contact Us</h1>
                        <a class="mb-0">Home / Contact Us</a>
                    </div>

                    <!-- Right Line -->
                    <svg width="207" height="1" viewBox="0 0 207 1">
                        <path d="M0.5 0.5H205.779" stroke="white" stroke-opacity="0.32" stroke-linecap="round" />
                    </svg>

                </div>

            </div>
        </div>
    </section>
    <?php
    // Decode JSON fields
    $contactNumbers = json_decode($settings['contact_numbers'] ?? '[]', true);
    $contactEmails = json_decode($settings['contact_emails'] ?? '[]', true);
    $socialLinks = json_decode($settings['social_links'] ?? '{}', true);
    ?>
    <section class="contact-sec">
        <div class="container">
            <div class="contact-section">
                <div class="row">

                    <div class="col-lg-8 mb-3">
                        <div class="contact-form">
                            <h2 class="section-title fw-light fs-2">
                                Let's Get In Touch
                            </h2>
                            <p class="mb-4 text-muted">Have a question about our products, pricing, or bulk orders? Fill in the form below and our team will get back to you.</p>

                            <?php if (session()->has('error')): ?>
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <?php
                                    $error = session('error');
                                    if (is_array($error)) {
                                        echo '<ul class="mb-0">';
                                        foreach ($error as $err) {
                                            echo '<li>' . esc($err) . '</li>';
                                        }
                                        echo '</ul>';
                                    } else {
                                        echo esc($error);
                                    }
                                    ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php endif; ?>

                            <form action="<?= base_url('contact/save') ?>" method="post" id="contactForm">
                                <?= csrf_field() ?>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label>Full Name <span class="text-danger">*</span></label>
                                            <input type="text" name="full_name" class="form-control"
                                                value="<?= old('full_name') ?>" placeholder="Enter your full name">
                                            <?php if (session('errors.full_name')): ?>
                                                <small class="text-danger">
                                                    <?= session('errors.full_name') ?>
                                                </small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label>Email Address <span class="text-danger">*</span></label>
                                            <input type="email" name="email" class="form-control"
                                                value="<?= old('email') ?>" placeholder="eg: john@gmail.com">
                                            <?php if (session('errors.email')): ?>
                                                <small class="text-danger">
                                                    <?= session('errors.email') ?>
                                                </small>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label>Company</label>
                                            <input type="text" name="company" class="form-control"
                                                value="<?= old('company') ?>" placeholder="eg: Your Company Name">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label>Country Code <span class="text-danger">*</span></label>
                                            <select name="phone_code" class="form-control">
                                                <option value="+91" <?= old('phone_code') == '+91' ? 'selected' : '' ?>>+91
                                                    (India)</option>
                                                <option value="+1" <?= old('phone_code') == '+1' ? 'selected' : '' ?>>+1
                                                    (USA)</option>
                                                <option value="+44" <?= old('phone_code') == '+44' ? 'selected' : '' ?>>+44
                                                    (UK)</option>
                                                <option value="+61" <?= old('phone_code') == '+61' ? 'selected' : '' ?>>+61
                                                    (Australia)</option>
                                                <option value="+971" <?= old('phone_code') == '+971' ? 'selected' : '' ?>>
                                                    +971 (UAE)</option>
                                                <option value="+86" <?= old('phone_code') == '+86' ? 'selected' : '' ?>>+86
                                                    (China)</option>
                                                <option value="+81" <?= old('phone_code') == '+81' ? 'selected' : '' ?>>+81
                                                    (Japan)</option>
                                                <option value="+49" <?= old('phone_code') == '+49' ? 'selected' : '' ?>>+49
                                                    (Germany)</option>
                                                <option value="+33" <?= old('phone_code') == '+33' ? 'selected' : '' ?>>+33
                                                    (France)</option>
                                                <option value="+7" <?= old('phone_code') == '+7' ? 'selected' : '' ?>>+7
                                                    (Russia)</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label>Phone Number <span class="text-danger">*</span></label>
                                            <input type="tel" name="phone" class="form-control"
                                                value="<?= old('phone') ?>" placeholder="9876543210">
                                            <?php if (session('errors.phone')): ?>
                                                <small class="text-danger">
                                                    <?= session('errors.phone') ?>
                                                </small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label>Share Your Message <span class="text-danger">*</span></label>
                                    <textarea name="message" class="form-control" rows="5"
                                        placeholder="Write your message here..."><?= old('message') ?></textarea>
                                    <?php if (session('errors.message')): ?>
                                        <small class="text-danger">
                                            <?= session('errors.message') ?>
                                        </small>
                                    <?php endif; ?>
                                </div>

                                <p class="note small text-muted">
                                    <i class="bi bi-shield-lock"></i> We'll never share your information outside of our
                                    organization.
                                </p>

                                <button type="submit" class="btn g-btn mt-3">
                                    <i class="bi bi-send me-2"></i> Send Message
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="contact-info">
                            <h4 class="fs-4 mb-4">Hi! We are always here to help you.</h4>

                            <!-- Calling -->
                            <div class="info-box">
                                <div class="icon"><i class="bi bi-headset"></i></div>
                                <div>
                                    <p>Calling:</p>
                                    <?php if (!empty($contactNumbers)): ?>
                                        <?php foreach ($contactNumbers as $number): ?>
                                            <h6 class="fw-medium">
                                                <?= htmlspecialchars($number) ?>
                                            </h6>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <h6 class="fw-medium">+91-9044144999</h6>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Address -->
                            <div class="info-box">
                                <div class="icon"><i class="bi bi-geo-alt"></i></div>
                                <div>
                                    <p>Address:</p>
                                    <h6 class="fw-medium">
                                        <?= !empty($settings['contact_address']) ? nl2br(htmlspecialchars($settings['contact_address'])) : 'Bhagwati Veneers: Fatehpur Saraiya,<br> Faizabad, Hunsepur, Uttar Pradesh 224001' ?>
                                    </h6>
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="info-box">
                                <div class="icon"><i class="bi bi-envelope"></i></div>
                                <div>
                                    <p>Email:</p>
                                    <h6 class="fw-medium">
                                        <?php if (!empty($contactEmails)): ?>
                                            <?= htmlspecialchars(implode(', ', $contactEmails)) ?>
                                        <?php else: ?>
                                            info@atootply.com, sales@atootply.com
                                        <?php endif; ?>
                                    </h6>
                                </div>
                            </div>

                            <!-- Hours -->
                            <div class="info-box">
                                <div class="icon"><i class="bi bi-alarm"></i></div>
                                <div>
                                    <p>Hours:</p>
                                    <h6 class="fw-medium">
                                        <?= !empty($settings['contact_hours']) ? htmlspecialchars($settings['contact_hours']) : 'Mon - Sat: 10:30 AM - 8:00 PM' ?>
                                    </h6>
                                </div>
                            </div>

                            <hr class="my-3">

                            <!-- Social -->
                            <div class="social">
                                <h5 class="fw-medium">Connect with us</h5>
                                <ul class="gap-4 list-unstyled d-flex">
                                    <?php
                                    $socialIcons = [
                                        'facebook' => 'bi bi-facebook',
                                        'instagram' => 'bi bi-instagram',
                                        'twitter' => 'bi bi-twitter-x',
                                        'youtube' => 'bi bi-youtube',
                                        'linkedin' => 'bi bi-linkedin',
                                        'whatsapp' => 'bi bi-whatsapp',
                                        'pinterest' => 'bi bi-pinterest'
                                    ];

                                    if (!empty($socialLinks) && is_array($socialLinks)):
                                        foreach ($socialLinks as $platform => $url):
                                            $icon = $socialIcons[$platform] ?? 'bi bi-link';
                                            ?>
                                            <li class="social-icon">
                                                <a href="<?= htmlspecialchars($url) ?>" target="_blank"
                                                    rel="noopener noreferrer">
                                                    <i class="<?= $icon ?>"></i>
                                                </a>
                                            </li>
                                            <?php
                                        endforeach;
                                    else:
                                        ?>
                                        <li class="social-icon"><a><i class="bi bi-facebook"></i></a></li>
                                        <li class="social-icon"><a><i class="bi bi-instagram"></i></a></li>
                                        <li class="social-icon"><a><i class="bi bi-twitter-x"></i></a></li>
                                        <li class="social-icon"><a><i class="bi bi-youtube"></i></a></li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <!-- Location Section -->
            <div class="location-section pb-5">
                <h4 class="text-center mb-4">All Location</h4>

                <div class="container row g-3">

                    <!-- Location A -->
                    <?php if (!empty($settings['loc_name_a']) || !empty($settings['loc_address_a'])): ?>
                        <div class="col-md-6">
                            <div class="location-card d-flex gap-3 align-items-center flex-lg-row flex-column">
                                <div class="d-flex gap-2">
                                    <div class="icon"><i class="bi bi-geo-alt-fill"></i></div>
                                    <div>
                                        <h6><?= htmlspecialchars($settings['loc_name_a'] ?? 'Location A') ?></h6>
                                        <p><?= nl2br(htmlspecialchars($settings['loc_address_a'] ?? '')) ?></p>
                                    </div>
                                </div>
                                <?php if (!empty($settings['loc_map_a'])): ?>
                                    <a href="<?= htmlspecialchars($settings['loc_map_a']) ?>"
                                        class="address-btn rounded-4 align-items-center ps-3 " target="_blank">
                                        Take Me There
                                        <i class="bi bi-arrow-up-right btn-icon border-0 fw-semibold"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Location B -->
                    <?php if (!empty($settings['loc_name_b']) || !empty($settings['loc_address_b'])): ?>
                        <div class="col-md-6">
                            <div class="location-card d-flex gap-3 align-items-center flex-lg-row flex-column">
                                <div class="d-flex gap-3">
                                    <div class="icon"><i class="bi bi-geo-alt-fill"></i></div>
                                    <div>
                                        <h6><?= htmlspecialchars($settings['loc_name_b'] ?? 'Location B') ?></h6>
                                        <p><?= nl2br(htmlspecialchars($settings['loc_address_b'] ?? '')) ?></p>
                                    </div>
                                </div>
                                <?php if (!empty($settings['loc_map_b'])): ?>
                                    <a href="<?= htmlspecialchars($settings['loc_map_b']) ?>"
                                        class="address-btn rounded-4 align-items-center ps-3 d-inline-flex" target="_blank">
                                        Take Me There
                                        <i class="bi bi-arrow-up-right btn-icon border-0 fw-semibold"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- If no locations in settings, show default -->
                    <?php if (empty($settings['loc_name_a']) && empty($settings['loc_name_b'])): ?>
                        <div class="col-md-6">
                            <div class="location-card d-flex gap-3 align-items-center flex-lg-row flex-column">
                                <div class="d-flex gap-2">
                                    <div class="icon"><i class="bi bi-geo-alt-fill"></i></div>
                                    <div>
                                        <h6>Jai Hanuman industry</h6>
                                        <p>Jai Hanuman Industries Industrial Estates <br> Gaddopur Ayodhya, Faizabad, Uttar
                                            <br> Pradesh 224001
                                        </p>
                                    </div>
                                </div>
                                <a href="#" class="address-btn rounded-4 align-items-center ps-3">Take Me There
                                    <i class="bi bi-arrow-up-right btn-icon border-0 fw-semibold"></i>
                                </a>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="location-card d-flex gap-3 align-items-center flex-lg-row flex-column">
                                <div class="d-flex gap-3">
                                    <div class="icon"><i class="bi bi-geo-alt-fill"></i></div>
                                    <div>
                                        <h6>Bhagwati Veneers</h6>
                                        <p>Bhagwati Veneers: Fatehpur Saraiya <br> Faizabad, Hunsepur, Uttar Pradesh 224001
                                        </p>
                                    </div>
                                </div>
                                <a href="#" class="address-btn rounded-4 align-items-center ps-3">Take Me There
                                    <i class="bi bi-arrow-up-right btn-icon border-0 fw-semibold"></i>
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </section>
    <script>
        document.getElementById('contactForm')?.addEventListener('submit', function (e) {
            let fullName = document.querySelector('input[name="full_name"]').value.trim();
            let email = document.querySelector('input[name="email"]').value.trim();
            let phone = document.querySelector('input[name="phone"]').value.trim();
            let message = document.querySelector('textarea[name="message"]').value.trim();
            let isValid = true;

            if (fullName === '') {
                showError('full_name', 'Full name is required');
                isValid = false;
            }

            if (email === '') {
                showError('email', 'Email is required');
                isValid = false;
            } else if (!isValidEmail(email)) {
                showError('email', 'Please enter a valid email address');
                isValid = false;
            }

            if (phone === '') {
                showError('phone', 'Phone number is required');
                isValid = false;
            } else if (!/^\d{8,15}$/.test(phone)) {
                showError('phone', 'Phone number must be 8-15 digits');
                isValid = false;
            }

            if (message === '') {
                showError('message', 'Message is required');
                isValid = false;
            }

            if (!isValid) {
                e.preventDefault();
            }
        });

        function showError(field, message) {
            let input = document.querySelector(`input[name="${field}"], textarea[name="${field}"]`);
            if (input) {
                input.classList.add('is-invalid');
                let errorDiv = document.createElement('div');
                errorDiv.className = 'invalid-feedback';
                errorDiv.innerText = message;
                if (!input.nextElementSibling?.classList.contains('invalid-feedback')) {
                    input.parentNode.appendChild(errorDiv);
                }
            }
        }

        function isValidEmail(email) {
            return /^[^\s@]+@([^\s@.,]+\.)+[^\s@.,]{2,}$/.test(email);
        }

        // Remove error styling on input
        document.querySelectorAll('#contactForm input, #contactForm textarea').forEach(input => {
            input.addEventListener('input', function () {
                this.classList.remove('is-invalid');
                let error = this.parentNode.querySelector('.invalid-feedback');
                if (error) error.remove();
            });
        });
    </script>