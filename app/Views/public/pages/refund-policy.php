<main>
    <section class="about-hero terms position-relative ">
        <div class="position-relative z-1 d-flex align-items-center justify-content-center  text-center ">
            <div class="container">
                <h1 class="display-5 fw-medium">Cancel and Refund Policy</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb  text-center">
                        <li class="breadcrumb-item text-gary"><a href="<?php echo base_url(); ?>">Home</a></li>
                        <li class="breadcrumb-item text-gary"><a href="<?php echo base_url(); ?>refund-policy">Cancel
                                and Refund Policy</a></li>
                    </ol>
                </nav>
            </div>
        </div>
    </section>
    <?php $settings = getSettings(); ?>
    <section class="termCondition py-3">
        <div class="container">
            <div class="row">
                <div class="col-md-10 offset-0 offset-lg-1">
                    <?= $settings['return_text'] ?>
                </div>
            </div>

        </div>
    </section>

</main>