<main>
    <section class="about-hero position-relative ">

        <!-- Background Image -->
        <img src="<?php echo base_url(); ?>assets/front/img/pages/about-hero.jpg"
            class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover" alt="">

        <!-- Overlay -->
        <div class="position-absolute bottom-0 start-0 w-100 h-50 overlay-about"></div>

        <!-- Content -->
        <div
            class="position-relative z-1 d-flex align-items-center justify-content-center h-100 text-center text-white">
            <div class="container">
                <h1 class="display-4 fw-medium">About Us</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb text-white text-center">
                        <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>">Home</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>about">about</a></li>
                    </ol>
                </nav>
            </div>
        </div>

    </section>

    <?php
    $craftTitle = !empty($about['craft_title']) ? $about['craft_title'] : 'Where Superior Craftsmanship Meets Modern Living';
    $craftDesc = !empty($about['craft_desc']) ? $about['craft_desc'] : "At Atoot Ply, craftsmanship isn't just a process. It's a standard we've held since day one. Every Ply we make is the result of careful, quality sourcing, precise manufacturing, and a genuine commitment to delivering products that don't just look good, but actually perform, across every space, every application, and every project.";
    $craftImg = !empty($about['craft_image']) ? $about['craft_image'] : 'about.jpg';
    $craftImgUrl = file_exists(FCPATH . 'uploads/about/' . $craftImg) 
        ? base_url('uploads/about/' . $craftImg) 
        : base_url('assets/front/img/pages/' . $craftImg);

    $craftFeatures = !empty($about['craft_features']) ? $about['craft_features'] : [
        [
            'title' => 'Innovation',
            'subtitle' => 'Perfect Designs ke saath. Precision Finish ka waada',
            'desc' => "At Atoot Ply, innovation means building Ply that adapts to modern design needs, calibrated, smooth, and ready for whatever the project demands. We don't just make plywood, we make plywood that fits the way design works today.",
            'icon' => 'assets/front/img/icons/about-cont1.svg'
        ],
        [
            'title' => 'Sustainability',
            'subtitle' => 'Nature ki suraksha guaranteed',
            'desc' => "We source responsibly and run production processes that minimise environmental waste, because the forests that make our wood possible deserve to be protected. Our boards are sustainable by design, not just by claim.",
            'icon' => 'assets/front/img/icons/about-cont2.svg'
        ],
        [
            'title' => 'Community',
            'subtitle' => 'Pakka Ply Pakka Parivar',
            'desc' => "From the skilled craftsmen on our production floor to the 100+ dealers who carry our name across India, Atoot Ply is built on real relationships. We grow when our community grows, and that's how we intend to keep it.",
            'icon' => 'assets/front/img/icons/about-cont3.svg'
        ],
        [
            'title' => 'Certifications',
            'subtitle' => "Jab Baat ho Plywood ki,\ntab no compromise",
            'desc' => "ISI marked. E0 rated. Internationally compliant. Every Atoot Ply product is verified against national and international quality benchmarks before it leaves the facility. Certification isn't our marketing, it's our standard.",
            'icon' => 'assets/front/img/icons/about-cont4.svg'
        ]
    ];
    ?>

    <section class="crafts py-5">
        <div class="container">
            <div class="row align-items-stretch justify-content-center ">

                <!-- Left Content -->
                <div class="col-lg-6 d-flex mb-4">
                    <div class="section-content w-100">
                        <h2 class="section-title fs-1 mb-4">
                            <?= htmlspecialchars($craftTitle) ?>
                        </h2>

                        <p class="section-desc">
                            <?= nl2br(htmlspecialchars($craftDesc)) ?>
                        </p>

                        <div class="craft-image">
                            <img src="<?= $craftImgUrl ?>" alt="<?= htmlspecialchars($craftTitle) ?>" class="img-fluid rounded-4" />
                        </div>
                    </div>
                </div>

                <!-- Right Features -->
                <div class="col-lg-6">
                    <div class="row g-1 h-100">

                        <?php foreach ($craftFeatures as $cf): ?>
                            <div class="col-md-6 mb-2">
                                <div class="feature-item w-100 h-100">
                                    <div class="icon-box">
                                        <?php
                                        $iconPath = $cf['icon'] ?? 'assets/front/img/icons/about-cont1.svg';
                                        $iconSrc = strpos($iconPath, 'http') === 0 ? $iconPath : base_url($iconPath);
                                        ?>
                                        <img src="<?= $iconSrc ?>" alt="<?= htmlspecialchars($cf['title'] ?? '') ?>">
                                    </div>

                                    <h4><?= htmlspecialchars($cf['title'] ?? '') ?></h4>
                                    <?php if (!empty($cf['subtitle'])): ?>
                                        <h5><?= nl2br(htmlspecialchars($cf['subtitle'])) ?></h5>
                                    <?php endif; ?>

                                    <?php if (!empty($cf['desc'])): ?>
                                        <p><?= nl2br(htmlspecialchars($cf['desc'])) ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>

                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="welcome-atut py-md-5 py-1">
        <div class="container">
            <div class="row justify-content-between py-md-3">
                <div class="col-lg-5 col-xl-5 mt-4 mt-lg-0">
                    <h2 class="section-title fw-light ">
                        <?= ($about['title']) ?>
                    </h2>
                    <p class="my-4">
                        <?= ($about['description1']) ?>
                    </p>
                    <div class="shine-img rounded-4">
                        <img src="<?php echo base_url('uploads/about/' . $about['image1']); ?>"
                            class="img-fluid rounded-4" />
                    </div>

                </div>
                <div class="col-lg-6 col-xl-6 mt-4 mt-lg-0">
                    <p class="fw-light">
                        <?= ($about['description2']) ?>
                    </p>
                    <div class="d-flex gap-3 align-items-stretch my-4">
                        <div
                            class="card-data d-flex justify-content-center align-items-center text-center position-relative">

                            <div class="shape"></div>

                            <div class="content position-relative">
                                <h2 class="mb-0 display-5 fw-medium"><?= ($about['excellence']) ?>+</h2>
                                <small>Years of Excellence</small>
                            </div>

                        </div>

                        <!-- Image -->
                        <div class="flex-grow-1 shine-img rounded-4">
                            <img src="<?php echo base_url('uploads/about/' . $about['image2']); ?>"
                                class="w-100 h-100 rounded-4 object-fit-cover " style="height:180px;" alt="">
                        </div>

                    </div>

                    <div class="stats-section ">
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
                    </div>
                </div>
            </div>

        </div>
        </div>
    </section>

    <section class="founder py-md-5 py-3">
        <div class="container py-md-5">
            <div class="row">
                <div class="col-lg-6">
                    <h2 class="section-title fw-light ">
                        <?= ($about['founder_title']) ?>
                    </h2>
                    <?= ($about['founder_message']) ?>
                    <?php
                    // Decode founders if not already done
                    $founders = [];
                    if (!empty($about['founders'])) {
                        if (is_string($about['founders'])) {
                            $founders = json_decode($about['founders'], true);
                        } else {
                            $founders = $about['founders'];
                        }
                    }
                    ?>

                    <?php if (!empty($founders) && is_array($founders)): ?>
                        <div class="d-flex gap-2 my-3">
                            <?php foreach ($founders as $founder): ?>
                                <?php if (!empty($founder['name'])): ?>
                                    <span class="rounded-5 p-2 px-3 text-lg-end text-center">
                                        <?= htmlspecialchars($founder['name']) ?>
                                    </span>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    <p><?= ($about['destination']) ?></p>
                </div>
                <div class="col-lg-6 text-end shine-img">
                    <div class="image-stack">
                        <img src="<?php echo base_url('uploads/about/founders/' . $founder['image']); ?>"
                            alt="Mission Image" class="frame-img img-fluid" />
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="choose py-md-5 py-3">
        <div class="container">
            <div class="text-center pb-md-5">
                <p class="fs-5 mb-2"><?= ($about['why_choose_title']) ?></p>
                <h2 class="section-title fw-light"><?= ($about['why_choose_subtitle']) ?></h2>
            </div>
            <div class="row">
                <div class="col-md-6 col-lg-3 mb-3">
                    <div class="card-choose position-relative">
                        <div class="side-svg">
                            <img src="<?php echo base_url(); ?>assets/front/img/icons/about1.svg" />
                        </div>
                        <div class="content">
                            <h5><?= ($about['cards_title_1']) ?></h5>
                            <p><?= ($about['cards_brief_1']) ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 mb-3">
                    <div class="card-choose position-relative">
                        <div class="side-svg">
                            <img src="<?php echo base_url(); ?>assets/front/img/icons/about2.svg" />
                        </div>
                        <div class="content">
                            <h5><?= ($about['cards_title_2']) ?></h5>
                            <p><?= ($about['cards_brief_2']) ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 mb-3">
                    <div class="card-choose position-relative">
                        <div class="side-svg">
                            <img src="<?php echo base_url(); ?>assets/front/img/icons/about3.svg" />
                        </div>
                        <div class="content">
                            <h5><?= ($about['cards_title_3']) ?></h5>
                            <p><?= ($about['cards_brief_3']) ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card-choose position-relative">
                        <div class="side-svg">
                            <img src="<?php echo base_url(); ?>assets/front/img/icons/about4.svg" />
                        </div>
                        <div class="content">
                            <h5><?= ($about['cards_title_4']) ?></h5>
                            <p>
                                <?= ($about['cards_brief_4']) ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>