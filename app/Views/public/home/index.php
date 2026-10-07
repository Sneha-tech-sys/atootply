<main class="overflow-hidden">
    <!-- <div class="modal fade pageloader" id="welcomePopup" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content contact-sec">

                <div class="modal-header border-0 p-2">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body text-center p-2 contact-section">
                    <div class="contact-form p-3 bg-white shadow-none border-0">
                        <h2 class="section-title fw-light fs-3 mb-md-3">
                            Let’s Get In Touch
                        </h2>

                        <form class="text-start">
                            <div class="row">
                                <div class="col-md-12">
                                    <label class="mt-2">Full Name</label>
                                    <input type="text" class="form-control" placeholder="eg: John">
                                </div>
                                <div class="col-md-12">
                                    <label class="mt-2">Phone Number</label>
                                    <input type="text" class="form-control" placeholder="+91 6543210987">
                                </div>
                                <div class="col-md-12">
                                    <label class="mt-2">Email</label>
                                    <input type="email" class="form-control" placeholder="eg: john@gmail.com">
                                </div>
                            </div>



                            <div class="mt-md-3 mt-2">
                                <label>Share Your Message</label>
                                <textarea class="form-control" rows="4"
                                    placeholder="Write your message here..."></textarea>
                            </div>
                            <button type="submit" class="btn g-btn mt-3">Submit</button>
                        </form>
                    </div>


                </div>

            </div>
        </div>
    </div> -->

    <section class="common-hero">

        <div class="swiper heroSwiper hero-bg-slider ">
            <div class="swiper-wrapper">

                <?php foreach ($banners as $key => $banner): ?>
                    <div class="swiper-slide">
                        <?php if (!empty($banner['banner'])): ?>
                            <img src="<?= base_url('uploads/banners/' . $banner['banner']) ?>" class="hero-img<?= ($key + 1) ?>"
                                alt="<?= htmlspecialchars($banner['alt'] ?? $banner['title']) ?>">
                        <?php endif; ?>

                        <div class="container">
                            <?php if (!empty($banner['tag_image'])): ?>
                                <div class="hotspot hotspot--<?= ($key % 2 == 0) ? 'left' : 'right' ?>"
                                    style="--bg: url('<?= base_url('uploads/banners/tags/' . $banner['tag_image']) ?>');">
                                    <!-- <span class="hotspot__circle">
                                        <?= ($banner['tag'] ?? '') ?>
                                    </span> -->
                                </div>
                            <?php endif; ?>
                            <div class="row align-items-center h-100 pt-lg-0 pt-0 z-5">
                                <div
                                    class="col-lg-7 col-xl-6 col-xxl-6 col-12 hero-content d-flex flex-column justify-content-center pb-lg-5">
                                    <h1 class="hero-text">
                                        <?= $banner['title'] ?>
                                    </h1>
                                    <?php if (!empty($banner['btn_txt']) && !empty($banner['btn_link'])): ?>
                                        <a href="<?= $banner['btn_link'] ?>"
                                            class="btn g-btn mt-3 <?= ($key % 2 != 0) ? 'text-start' : '' ?>">
                                            <?= htmlspecialchars($banner['btn_txt']) ?>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

            </div>
        </div>

        <!-- Bottom Feature Cards -->
        <div class="container">
            <div class="hero-features shadow-sm">

                <div class="swiper featureSwiper">
                    <div class="swiper-wrapper justify-content-center text-center">

                        <?php foreach ($certificates as $certificate): ?>
                            <div class="swiper-slide">
                                <div class="feature-box">
                                    <?php if (!empty($certificate['image'])): ?>
                                        <img src="<?= base_url('uploads/certificates/' . $certificate['image']) ?>"
                                            alt="<?= htmlspecialchars($certificate['name'] ?? 'Certificate') ?>">
                                    <?php else: ?>
                                        <img src="<?= base_url('assets/front/img/icons/hero-logo1.png') ?>" alt="Certificate">
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>

                    </div>
                </div>

                <div class="feature-prev "><i class="bi bi-arrow-left"></i></div>
                <div class="feature-next"><i class="bi bi-arrow-right"></i></div>

            </div>
        </div>
    </section>

    <section class="plywood-section py-md-5 py-1">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-xl-6 mb-5">
                    <div class="image-stack">
                        <!-- top frame image -->
                        <img src="<?= base_url('uploads/home/' . $home['about_image']) ?>"
                            alt="<?= htmlspecialchars($home['about_title']) ?>" class="frame-img img-fluid" />

                    </div>
                </div>

                <div class="col-lg-6 col-xl-6 mt-4 mt-lg-0">
                    <h2 class="section-title fw-light my-md-3">
                        <?= htmlspecialchars($home['about_title']) ?>
                    </h2>
                    <p class="fw-light ">
                        <?= ($home['about_brief']) ?>
                    </p>
                    <a href="<?= ($home['about_btn_link']) ?>"
                        class="btn g-btn mt-3"><?= ($home['about_btn_txt']) ?></a>
                    <!-- <div class="stats-section my-5 ">
                        <div class="stats-wrapper rounded-4">

                            <div class="stat-item">
                                <h2 class="counter" data-target="<?= ($home['excellence_number']) ?>">0</h2>
                                <p><?= ($home['excellence_title']) ?></p>
                            </div>

                            <div class="stat-item">
                                <h2 class="counter" data-target="<?= ($home['skilled_number']) ?>">0</h2>
                                <p><?= ($home['skilled_title']) ?></p>
                            </div>

                            <div class="stat-item">
                                <h2 class="counter" data-target="<?= ($home['dealer_number']) ?>">0</h2>
                                <p><?= ($home['dealer_title']) ?></p>
                            </div>

                        </div>
                    </div> -->
                </div>
            </div>
        </div>
    </section>
    <section class="luxury-icon">
        <div class="swiper imglogoSwiper py-1">
            <div class="swiper-wrapper">
                <?php if (!empty($partners)): ?>
                    <?php 
                    $displayPartners = $partners;
                    if (count($displayPartners) < 6) {
                        $displayPartners = array_merge($displayPartners, $displayPartners, $displayPartners);
                    }
                    foreach ($displayPartners as $partner): ?>
                        <div class="swiper-slide">
                            <?php 
                            $pImg = $partner['image'];
                            $pSrc = file_exists(FCPATH . 'uploads/partners/' . $pImg) 
                                ? base_url('uploads/partners/' . $pImg) 
                                : base_url('assets/front/img/pages/' . $pImg);
                            if (!empty($partner['link'])): ?>
                                <a href="<?= htmlspecialchars($partner['link']) ?>" target="_blank" rel="noopener">
                                    <img src="<?= $pSrc ?>" alt="<?= htmlspecialchars($partner['name'] ?? 'Partner') ?>" />
                                </a>
                            <?php else: ?>
                                <img src="<?= $pSrc ?>" alt="<?= htmlspecialchars($partner['name'] ?? 'Partner') ?>" />
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="swiper-slide"><img src="<?= base_url('assets/front/img/pages/Wigwam-Logos-Slider.webp') ?>" alt="Partner" /></div>
                    <div class="swiper-slide"><img src="<?= base_url('assets/front/img/pages/Wigwam-Logos-Slider.webp') ?>" alt="Partner" /></div>
                    <div class="swiper-slide"><img src="<?= base_url('assets/front/img/pages/Wigwam-Logos-Slider.webp') ?>" alt="Partner" /></div>
                    <div class="swiper-slide"><img src="<?= base_url('assets/front/img/pages/Wigwam-Logos-Slider.webp') ?>" alt="Partner" /></div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <?php
    $quality_cards = !empty($home['quality_cards']) ? json_decode($home['quality_cards'], true) : [];
    if (empty($quality_cards)) {
        $quality_cards = [
            [
                'title' => 'End-to-End Solutions',
                'subtitle' => 'One brand, full range, from panels to doors, all under the same quality standard',
                'description' => 'We cover everything your interior project needs from a wood product standpoint. Plywood, block boards, flush doors, shuttering Ply all from one source, all manufactured to the same standard, every time.',
                'points' => "Single source for all structural wood products in your project\nConsistent quality across every panel, board, and door\nCovers residential, commercial, and industrial applications\nReduces vendor coordination and mid project friction",
                'image' => 'Banner.jpg'
            ],
            [
                'title' => 'Certified on Every Front',
                'subtitle' => 'ISI marked. Internationally compliant. What you install is verified, not just claimed.',
                'description' => "Our products don't need you to take our word for it. Every product carries independent certification from India's BIS standards and international bodies, giving contractors, designers, and homeowners real confidence before installation.",
                'points' => "ISI certified across multiple product categories (IS 303, 710, 1328, 1659, 2202)\nE0 emission grade for cleaner, healthier indoor air quality\nOHSAS 18001 compliant manufacturing facility\nCalifornia Air Resources Board compliant, internationally verified",
                'image' => 'Banner.jpg'
            ],
            [
                'title' => 'Built for Real Conditions',
                'subtitle' => 'Kitchens, Bathrooms, Outdoors, and High traffic rooms. Our Plywood handles the places where interiors actually get tested.',
                'description' => 'Good looking interiors need to survive real life, humidity, pests, heat, fire, termites, and daily load. Atoot Ply is treated and tested to hold up in the conditions that matter most, long after installation.',
                'points' => "Termite and borer resistant, chemically treated across every sheet.\nWaterproof grades available for moist areas/humid environments.\n144 hours boiling water proof\nFire retardant grades available for inflammable areas.\nHigh load bearing capacity and optimal nail/screw holding strength.",
                'image' => 'Banner.jpg'
            ],
            [
                'title' => 'Precision in Every Panel',
                'subtitle' => 'Calibrated, consistent, and smooth, because the quality of the install depends on the quality of the board.',
                'description' => 'Interior finishes are only as clean as the panels underneath them. Both side calibrated Ply with four times pressed technology, uniform bonding, and consistent batch quality make installation cleaner, faster, and easier for every carpenter or contractor on site.',
                'points' => "Both side calibrated panels for smooth, accurate fitting\nUniform bonding strength across every sheet in every batch\nFour times pressed technology.\nSmooth surface finish ready for laminate, veneer, or paint\nHigh tolerance manufacturing, no surprises mid project",
                'image' => 'Banner.jpg'
            ],
            [
                'title' => 'Reliable Supply, Every Time',
                'subtitle' => "100+ dealers across India. Honest stock. Real delivery timelines. Because the best Plywood fails a project if it doesn't arrive when it should.",
                'description' => "Material supply isn't a footnote, it's a project dependency. With a pan India dealer network, consistent availability, and delivery timelines that actually hold, we make sure that's one less thing to worry about.",
                'points' => "100+ dealer partners covering states across India\nReliable stock availability, no false promises\nDelivery timelines that match your project schedule\nDedicated support for dealers and contractors, with direct contact whenever you need it",
                'image' => 'Banner.jpg'
            ]
        ];
    }
    ?>

    <section class="choice-slider pt-md-5 py-3">
        <div class="container">
            <div class="row align-items-center mb-5">
                <div class="col-lg-5">
                    <h2 class="section-title fw-light">
                        <?= htmlspecialchars($home['quality_title'] ?? 'Your Smart Choice for Quality Interiors') ?>
                    </h2>
                    <p class="fw-light">
                        <?= htmlspecialchars($home['quality_brief'] ?? '') ?>
                    </p>
                </div>
            </div>

            <div class="row" id="scrollmain">
                <!-- Left Timeline -->
                <div class="col-lg-2">
                    <div class="timeline">
                        <?php foreach ($quality_cards as $idx => $card): ?>
                            <div class="timeline-item <?= $idx === 0 ? 'active' : '' ?>">
                                <?= sprintf('%02d', $idx + 1) ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Right Cards -->
                <div class="col-lg-10">
                    <div class="cards-wrapper">
                        <?php foreach ($quality_cards as $idx => $card): ?>
                            <div class="solution-card">
                                <div class="row justify-content-between card-content">
                                    <div class="col-lg-6 mb-4">
                                        <h2 class="section-title fw-light"><?= htmlspecialchars($card['title'] ?? '') ?></h2>
                                        <?php if (!empty($card['subtitle'])): ?>
                                            <h6 class="mb-3"><?= htmlspecialchars($card['subtitle']) ?></h6>
                                        <?php endif; ?>
                                        <?php if (!empty($card['description'])): ?>
                                            <p><?= nl2br(htmlspecialchars($card['description'])) ?></p>
                                        <?php endif; ?>
                                        <?php 
                                        $points = $card['points'] ?? '';
                                        $pointsList = is_array($points) ? $points : array_filter(array_map('trim', explode("\n", (string)$points)));
                                        if (!empty($pointsList)): ?>
                                            <ul>
                                                <?php foreach ($pointsList as $pt): ?>
                                                    <li><?= htmlspecialchars($pt) ?></li>
                                                <?php endforeach; ?>
                                            </ul>
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-lg-5">
                                        <div class="card-img h-100">
                                            <?php
                                            $cardImg = !empty($card['image']) ? $card['image'] : 'Banner.jpg';
                                            $imgUrl = file_exists(FCPATH . 'uploads/home/' . $cardImg) 
                                                ? base_url('uploads/home/' . $cardImg) 
                                                : base_url('assets/front/img/pages/' . $cardImg);
                                            ?>
                                            <img src="<?= $imgUrl ?>" alt="<?= htmlspecialchars($card['title'] ?? 'Quality Banner') ?>" class="img-fluid">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="collections-section">
        <div class="container ">
            <div class="row align-items-center justify-content-center text-center">
                <div class="col-md-10 text-white">
                    <h2 class="section-title fw-light text-white mb-md-3">
                        <?= ($home['product_category_title']) ?>
                    </h2>
                    <p class="small fw-light"><?= ($home['product_category_brief']) ?></p>
                </div>
            </div>

            <ul class="nav nav-tabs border-0 collections-tabs my-3 pb-md-4" id="collectionsTab" role="tablist">
                <?php if (!empty($product_categories)): ?>
                    <?php foreach ($product_categories as $index => $category): ?>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link <?= $index == 0 ? 'active' : '' ?> text-decoration-none"
                                data-bs-toggle="tab" data-bs-target="#collections_<?= $category['id'] ?>" type="button">
                                <?= htmlspecialchars($category['name']) ?>
                            </button>
                        </li>
                    <?php endforeach; ?>
                <?php else: ?>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active text-decoration-none" data-bs-toggle="tab"
                            data-bs-target="#collections1" type="button">
                            Commercial
                        </button>
                    </li>
                <?php endif; ?>
            </ul>

            <!-- Tab Content -->
            <div class="tab-content mt-md-5 mt-5">

                <?php if (!empty($product_categories)): ?>
                    <?php foreach ($product_categories as $index => $category): ?>
                        <!-- Tab Pane for each category -->
                        <div class="tab-pane fade <?= $index == 0 ? 'show active' : '' ?>"
                            id="collections_<?= $category['id'] ?>">

                            <?php
                            // Get products for this category
                            $category_products = array_filter($products, function ($product) use ($category) {
                                return $product['cat_id'] == $category['id'];
                            });
                            ?>

                            <?php if (!empty($category_products)): ?>
                                <div class="swiper collectSwiper">
                                    <div class="swiper-wrapper">
                                        <?php foreach ($category_products as $product): ?>
                                            <?php
                                            // Get images from JSON
                                            $images = json_decode($product['images'], true);
                                            $activeImage = !empty($images) ? $images[0] : 'default.jpg';
                                            $defaultImage = !empty($images) && count($images) > 1 ? $images[1] : $images[0] ?? 'default.jpg';
                                            ?>

                                            <div class="swiper-slide">
                                                <div class="cardbox innercard">
                                                    <!-- Active Image (Hover/Active State) -->
                                                    <?php if (!empty($activeImage) && file_exists('uploads/products/' . $activeImage)): ?>
                                                        <img class="img-active" src="<?= base_url('uploads/products/' . $activeImage) ?>"
                                                            alt="<?= htmlspecialchars($product['name']) ?>">
                                                    <?php else: ?>
                                                        <img class="img-active" src="<?= base_url('assets/front/img/pages/collect1.jpg') ?>"
                                                            alt="<?= htmlspecialchars($product['name']) ?>">
                                                    <?php endif; ?>

                                                    <!-- Default Image -->
                                                    <?php
                                                    $woodImage = $product['wood_img'] ?? '';

                                                    if (!empty($woodImage) && file_exists('uploads/products/' . $woodImage)):
                                                        ?>
                                                        <img class="img-default" src="<?= base_url('uploads/products/' . $woodImage) ?>"
                                                            alt="<?= htmlspecialchars($product['name']) ?>">

                                                    <?php else: ?>

                                                        <img class="img-default"
                                                            src="<?= base_url('assets/front/img/pages/woodstart1.png') ?>"
                                                            alt="<?= htmlspecialchars($product['name']) ?>">

                                                    <?php endif; ?>

                                                    <!-- Product Name -->
                                                    <div
                                                        class="p-4 position-absolute gradientblogbg rounded-4 w-100 bottom-0 start-0 d-flex align-items-end z-1 text-white">
                                                        <div class=" text-white fw-normal">
                                                            <div class="card-text"><?= htmlspecialchars($product['name']) ?></div>
                                                        </div>
                                                    </div>


                                                    <!-- Optional: Product Link -->
                                                    <a href="<?= base_url('product/' . $category['slug'] . '/' . $product['slug']) ?>"
                                                        class="stretched-link"></a>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>

                                </div>
                            <?php else: ?>
                                <div class="text-center py-5">
                                    <p class="text-muted">No products available in this category yet.</p>
                                </div>
                            <?php endif; ?>

                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Fallback Static Content if no categories -->
                    <div class="tab-pane fade show active" id="collections1">
                        <div class="swiper collectSwiper">
                            <div class="swiper-wrapper">
                                <!-- Your static product slides here -->
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            <div class="d-flex align-items-center justify-content-center">
                <a href="<?= base_url('products') ?>" class="btn g-btn mt-4">View All Products</a>
            </div>
        </div>
    </section>

    <div class="video">
        <video autoplay muted loop playsinline>
            <source src="<?php echo base_url(); ?>assets/front/img/pages/0_Manufacturing_Factory_1280x720.mp4"
                type="video/mp4">
        </video>
    </div>

    <!-- Precision Section -->
    <?php if (!empty($precision_section) && !empty($precision_tabs)): ?>
        <section class="Precision py-5">
            <div class="container">
                <div class="row align-items-center justify-content-between">

                    <!-- LEFT CONTENT -->
                    <div class="col-lg-5 mb-5">

                        <h2 class="section-title fw-light mb-4" id="precisionHeading">
                            <?= htmlspecialchars($precision_tabs[0]['section_title'] ?? ''); ?>
                        </h2>

                        <!-- TAB BUTTONS -->
                        <ul class="nav nav-tabs border-0 precision-tabs mb-4" id="precisionTab" role="tablist">
                            <?php foreach ($precision_tabs as $index => $tab): ?>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link text-decoration-none <?= $index == 0 ? 'active' : '' ?>"
                                        data-bs-toggle="tab" data-bs-target="#precisionTab_<?= $tab['id'] ?>"
                                        data-title="<?= htmlspecialchars($tab['section_title']) ?>" type="button" role="tab">

                                        <?= htmlspecialchars($tab['tab_name']) ?>
                                    </button>
                                </li>
                            <?php endforeach; ?>
                        </ul>

                        <!-- TAB CONTENT -->
                        <div class="tab-content">
                            <?php foreach ($precision_tabs as $index => $tab): ?>
                                <div class="tab-pane fade <?= $index == 0 ? 'show active' : '' ?>"
                                    id="precisionTab_<?= $tab['id'] ?>" role="tabpanel">

                                    <?php if (!empty($tab['description'])): ?>
                                        <p><?= nl2br(htmlspecialchars($tab['description'])) ?></p>
                                    <?php endif; ?>

                                    <?php if (!empty($tab['points'])): ?>
                                        <ul>
                                            <?php foreach ($tab['points'] as $point): ?>
                                                <li class="d-flex gap-2 align-items-center mb-3">
                                                    <?php
                                                    $pointImage = '';
                                                    if (!empty($point['image']) && file_exists(FCPATH . 'uploads/precision/points/' . $point['image'])):
                                                        $pointImage = base_url('uploads/precision/points/' . $point['image']);
                                                    else:
                                                        $pointImage = base_url('assets/front/img/icons/tab1.svg');
                                                    endif;
                                                    ?>
                                                    <img src="<?= $pointImage ?>" width="24" height="24" alt="icon">
                                                    <?= htmlspecialchars($point['point_text']) ?>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    <?php endif; ?>

                                    <?php if (!empty($tab['button_text'])): ?>
                                        <a href="<?= !empty($tab['button_link']) ? $tab['button_link'] : '#' ?>"
                                            class="btn g-btn my-2">
                                            <?= htmlspecialchars($tab['button_text']) ?>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- RIGHT IMAGE -->
                    <div class="col-lg-6">
                        <div class="precision-image-wrap position-relative">
                            <!-- TOP WOOD -->
                            <img src="<?= base_url('assets/front/img/pages/Rectangle 1191.png') ?>" class="wood wood-top">

                            <!-- BOTTOM WOOD -->
                            <img src="<?= base_url('assets/front/img/pages/Rectangle 1191.png') ?>"
                                class="wood wood-bottom">

                            <!-- CENTER CHANGING IMAGE -->
                            <div class="tab-content">
                                <?php foreach ($precision_tabs as $index => $tab): ?>
                                    <div class="tab-pane fade <?= $index == 0 ? 'show active' : '' ?> image-tab-pane"
                                        id="precisionTab_<?= $tab['id'] ?>-img">
                                        <?php
                                        $tabImage = !empty($tab['image']) && file_exists(FCPATH . 'uploads/precision/' . $tab['image'])
                                            ? base_url('uploads/precision/' . $tab['image'])
                                            : base_url('assets/front/img/pages/previous.png');
                                        ?>
                                        <img src="<?= $tabImage ?>" class="img-fluid main-img rounded-4 w-100"
                                            style="height: 450px; object-fit: cover;"
                                            alt="<?= htmlspecialchars($tab['image_alt'] ?? $tab['tab_name']) ?>">
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
    <?php endif; ?>


    <section class="quality">
        <div class="quality-card">

            <img src="<?php echo base_url(); ?>assets/front/img/pages/Banner.jpg" alt="Quality Banner"
                class="card-bg img-fluid">

            <div class="card-overlay"></div>

            <div class="content text-white">
                <div class="container">
                    <div class="row align-items-center h-100">

                        <div class="col-md-12 col-lg-6 col-12 text-box">
                            <h2><?= ($home['cta_title_1']) ?></h2>
                            <p class="fw-light">
                                <?= ($home['cta_brief_1']) ?>
                            </p>
                            <!-- <a href="<?= ($home['cta_link_1']) ?>" class="btn g-btn mt-3">
                                Explore More
                            </a> -->
                            <button type="button" class="btn g-btn mt-3" data-bs-toggle="modal"
                                data-bs-target="#ctaPopup">
                                Explore More
                            </button>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </section>

    <section class="luxury">
        <div class="swiper textSwiper marquee py-4">
            <div class="swiper-wrapper">

                <?php
                $settings = getSettings();
                if (!empty($settings['tikkers']) && is_array($settings['tikkers'])): ?>
                    <?php foreach ($settings['tikkers'] as $ticker): ?>
                        <?php if (!empty($ticker)): ?>
                            <div class="swiper-slide">
                                <span class="dot">•</span>
                                <?= htmlspecialchars($ticker) ?>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>

                    <!-- Duplicate for seamless loop (optional) -->
                    <?php foreach ($settings['tikkers'] as $ticker): ?>
                        <?php if (!empty($ticker)): ?>
                            <div class="swiper-slide">
                                <span class="dot">•</span>
                                <?= htmlspecialchars($ticker) ?>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Fallback static tickers if no data -->
                    <div class="swiper-slide"><span class="dot">•</span> PREMIUM PLYWOOD</div>
                    <div class="swiper-slide"><span class="dot">•</span> LUXURY INTERIORS</div>
                    <div class="swiper-slide"><span class="dot">•</span> MODULAR FURNITURE</div>
                    <div class="swiper-slide"><span class="dot">•</span> DESIGN EXCELLENCE</div>
                    <!-- Duplicate -->
                    <div class="swiper-slide"><span class="dot">•</span> PREMIUM PLYWOOD</div>
                    <div class="swiper-slide"><span class="dot">•</span> LUXURY INTERIORS</div>
                    <div class="swiper-slide"><span class="dot">•</span> MODULAR FURNITURE</div>
                    <div class="swiper-slide"><span class="dot">•</span> DESIGN EXCELLENCE</div>
                <?php endif; ?>

            </div>
        </div>
    </section>

    <section class="testimonial-section">
        <div class="testimonial-decor"></div>
        <div class="container">
            <div class="row align-items-center">

                <!-- Left Side - User Dots (Map) -->
                <div class="col-lg-5">
                    <div class="user-map">
                        <?php if (!empty($testimonials)): ?>
                            <?php foreach ($testimonials as $index => $testimonial): ?>
                                <div class="user-dot <?= $index == 0 ? 'active' : '' ?>" data-slide="<?= $index ?>">
                                    <?php if (!empty($testimonial['image']) && file_exists('uploads/testimonials/' . $testimonial['image'])): ?>
                                        <img src="<?= base_url('uploads/testimonials/' . $testimonial['image']) ?>"
                                            alt="<?= htmlspecialchars($testimonial['name']) ?>">
                                    <?php else: ?>
                                        <img src="<?= base_url('assets/front/img/icons/user1.png') ?>"
                                            alt="<?= htmlspecialchars($testimonial['name']) ?>">
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <!-- Fallback static dots -->
                            <div class="user-dot active" data-slide="0">
                                <img src="<?= base_url('assets/front/img/icons/user1.png') ?>">
                            </div>
                            <div class="user-dot" data-slide="1">
                                <img src="<?= base_url('assets/front/img/icons/user2.png') ?>">
                            </div>
                            <div class="user-dot" data-slide="2">
                                <img src="<?= base_url('assets/front/img/icons/user3.png') ?>">
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Dotted Line -->
                <div class="col-lg-1 d-none d-lg-flex justify-content-center testimonial-content">
                    <div class="dotted-line"></div>
                </div>

                <!-- Right Side - Testimonial Slider -->
                <div class="col-lg-5">
                    <h1 class="hero-text">
                        Dealer
                        <span class="new-style">
                            Feedback
                            <svg xmlns="http://www.w3.org/2000/svg" width="142" height="15" viewBox="0 0 142 15"
                                fill="none">
                                <path
                                    d="M0.132812 14.5C0.132812 14.5 45.7483 2.03381 77.639 0.771272C125.807 -1.13566 141.133 7.63585 141.133 7.63585"
                                    stroke="#FDD17C" />
                            </svg>
                        </span>
                    </h1>

                    <div class="swiper testimonialSwiper">
                        <div class="swiper-wrapper">
                            <?php if (!empty($testimonials)): ?>
                                <?php foreach ($testimonials as $testimonial): ?>
                                    <div class="swiper-slide">
                                        <div class="testimonial-card">
                                            <div class="test-card">
                                                <p><?= htmlspecialchars($testimonial['message']) ?></p>

                                                <div class="user-info d-flex align-items-center gap-3">
                                                    <?php if (!empty($testimonial['image']) && file_exists('uploads/testimonials/' . $testimonial['image'])): ?>
                                                        <img src="<?= base_url('uploads/testimonials/' . $testimonial['image']) ?>"
                                                            alt="<?= htmlspecialchars($testimonial['name']) ?>">
                                                    <?php else: ?>
                                                        <img src="<?= base_url('assets/front/img/icons/user1.png') ?>"
                                                            alt="<?= htmlspecialchars($testimonial['name']) ?>">
                                                    <?php endif; ?>
                                                    <div>
                                                        <h5><?= htmlspecialchars($testimonial['name']) ?></h5>
                                                        <span><?= htmlspecialchars($testimonial['designation'] ?? 'Customer') ?></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <!-- Fallback static testimonials -->
                                <div class="swiper-slide">
                                    <div class="testimonial-card">
                                        <div class="test-card">
                                            <p>Product quality is excellent and customer response is very positive.</p>
                                            <div class="user-info d-flex align-items-center gap-3">
                                                <img src="<?= base_url('assets/front/img/icons/user1.png') ?>">
                                                <div>
                                                    <h5>Rajesh Sharma</h5>
                                                    <span>Contractor</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="testimonial-card">
                                        <div class="test-card">
                                            <p>Amazing quality and timely delivery. Highly recommended!</p>
                                            <div class="user-info d-flex align-items-center gap-3">
                                                <img src="<?= base_url('assets/front/img/icons/user2.png') ?>">
                                                <div>
                                                    <h5>Priya Singh</h5>
                                                    <span>Interior Designer</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="swiper-pagination"></div>
                </div>

            </div>
        </div>
    </section>

    <section class="blogs py-5">
        <div class="container">
            <h2 class="section-title fw-light text-start my-4">
                Our Latest Blogs
            </h2>

            <?php if (!empty($blogs)): ?>
                <div class="row">
                    <!-- First Blog - Large (Left Side) -->
                    <div class="col-lg-6 col-xl-6 col-xxl-7 mb-4">
                        <?php
                        $firstBlog = $blogs[0];
                        // Get blog image
                        $blogImage = !empty($firstBlog['image']) && file_exists('uploads/blogs/' . $firstBlog['image'])
                            ? base_url('uploads/blogs/' . $firstBlog['image'])
                            : base_url('assets/front/img/pages/bloghome1.jpg');
                        ?>
                        <a href="<?= base_url('blog/' . $firstBlog['slug']) ?>">
                            <div class="card-left position-relative overflow-hidden rounded-4">
                                <img src="<?= $blogImage ?>" class="card-thumb"
                                    alt="<?= htmlspecialchars($firstBlog['alt'] ?? $firstBlog['name']) ?>">

                                <div class="impact-overlay">
                                    <span class="date">
                                        <?= date('F d, Y', strtotime($firstBlog['date_added'])) ?>
                                        | by <?= $firstBlog['category_name'] ?? 'Admin' ?>
                                    </span>

                                    <h3 class="fw-light"><?= htmlspecialchars($firstBlog['name']) ?></h3>

                                    <p><?= htmlspecialchars(substr($firstBlog['brief'], 0, 120)) ?>...</p>

                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Right Side - Other Blogs -->
                    <div class="col-lg-6 col-xl-6 col-xxl-5">
                        <?php
                        // Get remaining blogs (index 1 and 2)
                        $remainingBlogs = array_slice($blogs, 1);
                        foreach ($remainingBlogs as $index => $blog):
                            $blogImage = !empty($blog['image']) && file_exists('uploads/blogs/' . $blog['image'])
                                ? base_url('uploads/blogs/' . $blog['image'])
                                : base_url('assets/front/img/pages/bloghome2.jpg');
                            ?>
                            <div class="card-right rounded-4 d-flex flex-row align-items-stretch gap-3">
                                <img src="<?= $blogImage ?>" class="rounded-4 card-thumb"
                                    alt="<?= htmlspecialchars($blog['alt'] ?? $blog['name']) ?>">

                                <div>
                                    <h6 class="text-secondary top-headline my-2">
                                        <?= date('M d, Y', strtotime($blog['date_added'])) ?>
                                    </h6>
                                    <h5 class="mb-1">
                                        <a href="<?= base_url('blog/' . $blog['slug']) ?>" class="text-dark">
                                            <?= htmlspecialchars($blog['name']) ?>
                                        </a>
                                    </h5>
                                    <p class=" mb-0 small">
                                        <?= htmlspecialchars(substr($blog['brief'], 0, 100)) ?>...
                                    </p>
                                    <a href="<?= base_url('blog/' . $blog['slug']) ?>" class="btn g-btn my-3">Explore More</a>
                                </div>
                            </div>

                            <?php if ($index < count($remainingBlogs) - 1): ?>
                                <div class="divider my-lg-3 my-xl-3 my-xxl-4 my-3"></div>
                            <?php endif; ?>

                        <?php endforeach; ?>
                    </div>
                </div>
            <?php else: ?>
                <!-- Fallback if no blogs -->
                <div class="text-center py-5">
                    <p class="text-muted">No blogs available. Check back soon!</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- <section class="partner py-5 position-relative overflow-hidden">
        <img src="<?php echo base_url(); ?>assets/front/img/pages/partner-bg.jpg" alt="Hero Image" class="hero-img" />

        <div class="container position-relative z-2">
            <div class="row align-items-center justify-content-between partner-content">

                <div class="col-lg-5 col-xl-5">
                    <div class="partner-image-box">
                        <img src="<?php echo base_url('uploads/home/'); ?><?= ($home['cta_banner_2']) ?>"
                            alt="<?= ($home['cta_title_2']) ?>">
                    </div>
                </div>

                <div class="col-lg-6 col-xl-6">
                    <div class="partner-text text-white">
                        <h2><?= ($home['cta_title_2']) ?></h2>
                        <p><?= ($home['cta_brief_2']) ?></p>
                        <a href="<?= ($home['cta_link_2']) ?>" class="btn g-btn">Explore More</a>
                    </div>
                </div>

            </div>


        </div>
    </section> -->
    <section class="partner pt-5 position-relative overflow-hidden">
        <div class="swiper partnerSwiper">

            <div class="swiper-wrapper">

                <!-- Slide 1 -->
                <div class="swiper-slide">
                    <img src="<?php echo base_url(); ?>assets/front/img/pages/Banner.jpg" class="hero-img">

                    <div class="container position-relative z-2">
                        <div class="row align-items-center justify-content-between partner-content">

                            <div class="col-lg-5">
                                <div class="partner-image-box">
                                    <img src="<?php echo base_url(); ?>assets/front/img/pages/Banner.jpg">
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="partner-text text-white">
                                    <h2>Your Partner in Reliable Manufacturing</h2>
                                    <p>
                                        Supplying industry grade plywood solutions designed
                                        to support large scale projects.
                                    </p>
                                    <a href="#" class="btn g-btn">Explore More</a>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Slide 2 -->
                <div class="swiper-slide">
                    <img src="<?php echo base_url(); ?>assets/front/img/pages/partner-bg.jpg" class="hero-img">

                    <div class="container position-relative z-2">
                        <div class="row align-items-center justify-content-between partner-content">

                            <div class="col-lg-5">
                                <div class="partner-image-box">
                                    <img src="<?php echo base_url(); ?>assets/front/img/pages/partner-bg.jpg">
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="partner-text text-white">
                                    <h2>Premium Quality Plywood Solutions</h2>
                                    <p>
                                        Delivering superior strength and durability
                                        for every project.
                                    </p>
                                    <a href="#" class="btn g-btn">Explore More</a>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Slide 3 -->
                <div class="swiper-slide">
                    <img src="<?php echo base_url(); ?>assets/front/img/pages/Banner.jpg" class="hero-img">

                    <div class="container position-relative z-2">
                        <div class="row align-items-center justify-content-between partner-content">

                            <div class="col-lg-5">
                                <div class="partner-image-box">
                                    <img src="<?php echo base_url(); ?>assets/front/img/pages/Banner.jpg">
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="partner-text text-white">
                                    <h2>Trusted by Industry Leaders</h2>
                                    <p>
                                        Engineered wood products for modern construction.
                                    </p>
                                    <a href="#" class="btn g-btn">Explore More</a>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div>


        </div>

    </section>

    <!-- #cta popup -->
    <div class="modal fade pageloader" id="ctaPopup" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content contact-sec">

                <div class="modal-header border-0 p-2">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body text-center p-2 contact-section">
                    <div class="contact-form p-3 bg-white shadow-none border-0">


                        <form class="text-start">
                            <div class="row">
                                <div class="col-md-12">
                                    <label class="mt-2">Full Name</label>
                                    <input type="text" class="form-control" placeholder="eg: John">
                                </div>
                                <div class="col-md-12">
                                    <label class="mt-2">Phone Number</label>
                                    <input type="text" class="form-control" placeholder="+91 6543210987">
                                </div>
                                <div class="col-md-12">
                                    <label class="mt-2">Email</label>
                                    <input type="email" class="form-control" placeholder="eg: john@gmail.com">
                                </div>
                            </div>

                            <div class="mt-md-3 mt-2">
                                <label>Share Your Message</label>
                                <textarea class="form-control" rows="4"
                                    placeholder="Write your message here..."></textarea>
                            </div>
                            <button type="submit" class="btn g-btn mt-3">Submit</button>
                        </form>
                    </div>


                </div>

            </div>
        </div>
    </div>