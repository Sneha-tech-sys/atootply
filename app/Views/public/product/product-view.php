<main>
    <section class="py-5 details-hero">


        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb text-start">
                    <li class="breadcrumb-item"><a href="<?= base_url() ?>">Home</a></li>
                    <li class="breadcrumb-item"><a href="<?= base_url('products') ?>">Products</a></li>
                    <li class="breadcrumb-item"><a
                            href="<?= base_url('category/' . $category['slug']) ?>"><?= htmlspecialchars($category['name']) ?></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($product['name']) ?>
                    </li>
                </ol>
            </nav>

            <div class="row py-3">
                <!-- Product Images Slider -->
                <div class="col-lg-7 col-md-12 mb-4">
                    <div class="swiper myProjectSlider rouned-4">
                        <div class="swiper-wrapper rounded-4">
                            <?php
                            $images = $product['images'] ?? [];
                            if (!empty($images)):
                                foreach ($images as $image):
                                    if (file_exists('uploads/products/' . $image)):
                                        ?>
                                        <div class="swiper-slide rounded-4">
                                            <img src="<?= base_url('uploads/products/' . $image) ?>" class="rounded-4"
                                                alt="<?= htmlspecialchars($product['name']) ?>">
                                        </div>
                                        <?php
                                    endif;
                                endforeach;
                            else:
                                ?>
                                <div class="swiper-slide rounded-4">
                                    <img src="<?= base_url('assets/front/img/pages/product4.jpg') ?>" class="rounded-4"
                                        alt="Product Image">
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="swiper-button-next">
                            <i class="bi bi-chevron-right"></i>
                        </div>
                        <div class="swiper-button-prev">
                            <i class="bi bi-chevron-left"></i>
                        </div>
                        <div class="swiper-pagination"></div>
                    </div>
                </div>

                <!-- Product Info -->
                <div class="col-lg-5 col-md-12">
                    <div class="product-content">
                        <!-- Tags -->
                        <?php if (!empty($product['tags'])): ?>
                            <div class="tags mb-2">
                                <?php foreach ($product['tags'] as $tag): ?>
                                    <span><?= htmlspecialchars($tag) ?></span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <h2 class="section-title fw-light my-2 text-start">
                            <?= htmlspecialchars($product['name']) ?>
                        </h2>

                        <p class="desc">
                            <?= htmlspecialchars($product['brief']) ?>
                        </p>

                        <!-- Key Points/Features -->
                        <?php if (!empty($product['points'])): ?>
                            <ul class="features">
                                <?php foreach ($product['points'] as $point): ?>
                                    <li><?= htmlspecialchars($point) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>



                        <!-- Icon Boxes (from USP or dynamic) -->
                        <div class="icon-boxes d-flex gap-3 mt-4">
                            <div class="icon-card w-100">
                                <div class="my-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="42" height="42" viewBox="0 0 42 42"
                                        fill="none">
                                        <mask id="mask0_1133_7734" style="mask-type:luminance"
                                            maskUnits="userSpaceOnUse" x="0" y="0" width="42" height="42">
                                            <path d="M0 3.8147e-06H42V42H0V3.8147e-06Z" fill="white" />
                                        </mask>
                                        <g mask="url(#mask0_1133_7734)">
                                            <path
                                                d="M17.9905 30.9571L12.0898 41.1776L10.6459 35.7891L5.23755 37.2382L10.8995 27.4314"
                                                stroke="black" stroke-width="1.5" stroke-miterlimit="10"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                            <path
                                                d="M31.0786 27.3934L36.7626 37.2383L31.3543 35.7891L29.9103 41.1777L23.9797 30.9056"
                                                stroke="black" stroke-width="1.5" stroke-miterlimit="10"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                            <path
                                                d="M22.4625 1.11539C24.0971 0.446428 25.9771 0.950181 27.0581 2.34676C27.689 3.16183 28.6148 3.69634 29.6361 3.83514C31.3862 4.07311 32.7624 5.44935 33.0004 7.1994C33.1392 8.22069 33.6737 9.1465 34.4888 9.7774C35.8854 10.8584 36.3891 12.7385 35.7201 14.373C35.3298 15.3269 35.3298 16.3959 35.7201 17.3498C36.3891 18.9843 35.8854 20.8643 34.4888 21.9454C33.6737 22.5763 33.1392 23.5021 33.0004 24.5233V24.5234C32.7624 26.2734 31.3862 27.6497 29.6361 27.8877C28.6148 28.0265 27.689 28.561 27.0581 29.376C25.9771 30.7726 24.0971 31.2764 22.4625 30.6074C21.5086 30.217 20.4396 30.217 19.4858 30.6074C17.8512 31.2764 15.9712 30.7726 14.8901 29.376C14.2592 28.561 13.3334 28.0265 12.3122 27.8877C10.5622 27.6497 9.18583 26.2734 8.94794 24.5234V24.5233C8.80906 23.5021 8.27454 22.5763 7.45956 21.9454C6.0629 20.8643 5.55914 18.9843 6.22811 17.3498C6.6185 16.3959 6.6185 15.3269 6.22811 14.373C5.55914 12.7385 6.0629 10.8584 7.45956 9.7774C8.27454 9.1465 8.80906 8.22069 8.94794 7.1994C9.18583 5.44935 10.5621 4.07311 12.3121 3.83514C13.3333 3.69634 14.2592 3.16183 14.8901 2.34676C15.9712 0.950181 17.8512 0.446428 19.4858 1.11539C20.4396 1.50578 21.5086 1.50578 22.4625 1.11539Z"
                                                stroke="black" stroke-width="1.5" stroke-miterlimit="10"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                            <path
                                                d="M20.0609 20.7461L15.2742 15.9592L17.8265 13.4071L20.0609 15.6416L24.1738 11.5288L26.726 14.0811L20.0609 20.7461Z"
                                                stroke="black" stroke-width="1.5" stroke-miterlimit="10"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                            <path
                                                d="M17.3732 6.98334C13.7315 8.42742 11.1562 11.9817 11.1562 16.1375C11.1562 21.574 15.5635 25.9812 21 25.9812C26.4365 25.9812 30.8438 21.574 30.8438 16.1375C30.8438 11.9817 28.2685 8.42742 24.6269 6.98334"
                                                stroke="black" stroke-width="1.5" stroke-miterlimit="10"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                        </g>
                                    </svg>
                                </div>
                                Trusted Quality
                            </div>
                            <div class="icon-card w-100">
                                <div class="my-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="42" height="42" viewBox="0 0 42 42"
                                        fill="none">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M3.78093 5.39699C8.46689 5.02541 12.5486 2.97013 15.6346 0.766202C15.7324 0.696366 15.8495 0.658813 15.9697 0.658813H26.0306C26.1507 0.658813 26.2678 0.696366 26.3656 0.766202C29.4516 2.97013 33.5333 5.02541 38.2193 5.39699C38.519 5.42071 38.7502 5.6709 38.7502 5.97165V20.9767C38.7502 25.9668 36.235 30.5659 32.7562 34.1636C29.3031 37.7345 24.9073 40.3136 21.1494 41.3215C21.0516 41.3478 20.9486 41.3478 20.8507 41.3215C17.0941 40.3136 12.6983 37.7345 9.24497 34.1636C5.7658 30.566 3.25 25.9668 3.25 20.9767V5.97165C3.25 5.6709 3.48116 5.42071 3.78093 5.39699ZM4.40294 6.49723V20.9767C4.40294 25.6692 6.80205 29.979 10.0738 33.3622C13.3256 36.7248 17.4464 39.1768 21.0001 40.1671C24.555 39.1768 28.6756 36.7248 31.9273 33.3622C35.1987 29.979 37.5973 25.6692 37.5973 20.9767V6.49723C32.982 6.00953 28.9456 3.99757 25.8468 1.81175H16.1535C13.0545 3.99757 9.01816 6.00953 4.40294 6.49723ZM20.8279 38.7424C16.5471 37.4026 11.9735 34.1327 9.00145 30.0406C6.99492 27.2778 5.71976 24.1422 5.71976 20.9767V8.13555C5.71976 7.85704 5.91889 7.6183 6.19288 7.56839C9.86788 6.89878 13.3246 5.32814 16.4213 3.23004C16.5167 3.16539 16.6294 3.13088 16.7446 3.13088H25.2579C25.3732 3.13088 25.486 3.16547 25.5814 3.2302C28.6758 5.32814 32.1324 6.89878 35.8073 7.56839C36.0813 7.6183 36.2804 7.85704 36.2804 8.13555V20.9767C36.2804 24.1432 35.0053 27.2789 32.9988 30.0416C30.0267 34.1336 25.4531 37.4026 21.1723 38.7424C21.0602 38.7775 20.94 38.7775 20.8279 38.7424ZM21.0001 37.5872C25.0195 36.2805 29.2804 33.1993 32.0659 29.3641C33.9242 26.8054 35.1275 23.9093 35.1275 20.9767V8.61147C31.5293 7.88051 28.1374 6.33211 25.0818 4.28383H16.9208C13.8629 6.33211 10.4709 7.88051 6.87271 8.61147V20.9767C6.87271 23.9084 8.07596 26.8043 9.93434 29.3631C12.7198 33.1984 16.9806 36.2804 21.0001 37.5872ZM21.4869 28.0385C20.4417 29.6383 18.6512 30.6932 16.6216 30.6932C13.4047 30.6932 10.7883 28.0433 10.7883 24.7736C10.7883 23.0112 11.5485 21.4289 12.753 20.3445C13.1186 19.9729 22.6632 10.2684 22.7039 10.2211C23.708 9.05346 25.18 8.31764 26.8183 8.31764C29.8353 8.31764 32.2914 10.8167 32.2914 13.9029C32.2914 15.3627 31.7413 16.6919 30.8428 17.6867L21.4869 28.0385ZM15.7741 18.9161C16.0508 18.8752 16.3337 18.854 16.6216 18.854C16.7826 18.854 16.9422 18.8606 17.1001 18.8737L20.4197 15.4974C20.6428 15.2706 21.0081 15.2675 21.2349 15.4906C21.4618 15.7136 21.4649 16.0789 21.2418 16.3058L18.4456 19.1498C19.9609 19.6563 21.2034 20.7766 21.8853 22.2211L24.726 19.3319C24.9491 19.105 25.3144 19.102 25.5413 19.325C25.7681 19.5481 25.7712 19.9134 25.5481 20.1402L22.3055 23.4383C22.4031 23.8674 22.4547 24.3144 22.4547 24.7736C22.4547 24.941 22.4479 25.1068 22.4344 25.2706L29.9873 16.9139C30.6128 16.2214 31.025 15.3246 31.1182 14.3332L29.7305 15.7446C29.5074 15.9715 29.1421 15.9746 28.9153 15.7516C28.6884 15.5285 28.6853 15.1631 28.9084 14.9363L31.0044 12.8045C30.8308 12.1073 30.4958 11.4755 30.0425 10.9541L24.1104 16.9874C23.8873 17.2143 23.5221 17.2174 23.2952 16.9943C23.0683 16.7712 23.0652 16.4059 23.2883 16.1791L29.1772 10.1898C28.4992 9.7351 27.6891 9.47058 26.8183 9.47058C25.5276 9.47058 24.3692 10.053 23.5781 10.9729C23.5491 11.0066 18.7142 15.9254 15.7741 18.9161ZM16.6216 20.0069C14.0358 20.0069 11.9413 22.1454 11.9413 24.7736C11.9413 27.4019 14.0358 29.5402 16.6216 29.5402C19.2072 29.5402 21.3018 27.4019 21.3018 24.7736C21.3018 22.1454 19.2072 20.0069 16.6216 20.0069ZM19.7614 24.7736C19.7614 24.4554 20.0197 24.1971 20.3378 24.1971C20.656 24.1971 20.9143 24.4554 20.9143 24.7736C20.9143 26.1231 20.3077 27.3296 19.3577 28.1277C19.1141 28.3324 18.7501 28.3007 18.5455 28.0571C18.3408 27.8135 18.3724 27.4496 18.616 27.245C19.3159 26.657 19.7614 25.7676 19.7614 24.7736ZM14.4989 27.1313C14.7312 27.3488 14.7432 27.7139 14.5258 27.9461C14.3083 28.1784 13.9432 28.1904 13.7109 27.973C12.8617 27.1778 12.3288 26.0385 12.3288 24.7736C12.3288 22.368 14.2549 20.4197 16.6216 20.4197C16.9397 20.4197 17.198 20.678 17.198 20.9962C17.198 21.3143 16.9397 21.5727 16.6216 21.5727C14.886 21.5727 13.4817 23.0095 13.4817 24.7736C13.4817 25.7056 13.8733 26.5455 14.4989 27.1313ZM16.6216 25.7058C16.9397 25.7058 17.198 25.9641 17.198 26.2823C17.198 26.6004 16.9397 26.8587 16.6216 26.8587C15.4868 26.8587 14.5608 25.927 14.5608 24.7736C14.5608 23.6202 15.4868 22.6885 16.6216 22.6885C17.262 22.6885 17.8354 22.9845 18.2139 23.4505C18.4146 23.6975 18.3769 24.0608 18.1299 24.2614C17.883 24.462 17.5197 24.4244 17.3191 24.1774C17.153 23.973 16.9025 23.8414 16.6216 23.8414C16.1179 23.8414 15.7137 24.2617 15.7137 24.7736C15.7137 25.2856 16.1179 25.7058 16.6216 25.7058Z"
                                            fill="black" />
                                    </svg>
                                </div>
                                Hardwood Core
                            </div>
                            <div class="icon-card w-100">
                                <div class="my-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="42" height="42" viewBox="0 0 42 42"
                                        fill="none">
                                        <path
                                            d="M8.53784 40.6868H19.5071C19.5071 40.6868 19.5097 40.6868 19.511 40.6868H19.5149H23.4413C23.4413 40.6868 23.4439 40.6868 23.4452 40.6868H23.4491H30.3654C32.3092 40.6868 33.9367 39.3166 34.3383 37.4916C36.1909 37.088 37.5336 35.4651 37.5336 33.5199V5.37797C37.5336 3.13622 35.7059 1.3125 33.4596 1.3125H11.6314C9.71909 1.3125 8.07255 2.67816 7.66896 4.50319C5.8413 4.90284 4.46777 6.53166 4.46777 8.47744V33.1347V33.1492V36.6161C4.46777 38.8605 6.29346 40.6868 8.53784 40.6868ZM5.78027 8.69466C6.27509 9.53466 6.83355 10.3523 7.46815 11.1339C9.46446 13.5831 10.3898 16.3958 10.2185 19.4906C10.2172 19.5149 10.2172 19.5392 10.2185 19.5635C10.3904 22.6583 9.46512 25.4704 7.46749 27.9221C6.84209 28.6939 6.27968 29.5057 5.78027 30.3496V8.69466ZM16.7075 16.7344C19.3627 13.4571 20.815 9.66066 20.962 5.72053H21.9956C22.1432 9.66591 23.5994 13.4623 26.2592 16.7324C28.249 19.2038 29.1716 22.0165 29.001 25.093C28.9997 25.1173 28.9997 25.1416 29.001 25.1652C29.1716 28.2489 28.249 31.0656 26.2612 33.5344C24.7984 35.3338 23.6985 37.298 22.9786 39.3737H19.9802C19.2623 37.3045 18.167 35.3417 16.7081 33.535C14.7118 31.0721 13.7859 28.2562 13.9565 25.1652C13.9578 25.1416 13.9578 25.1173 13.9565 25.093C13.7859 22.0093 14.7105 19.1973 16.7075 16.7344ZM30.366 39.3743H24.3699C25.0399 37.6012 26.0151 35.9185 27.281 34.3599C29.4729 31.6385 30.4927 28.5331 30.3135 25.1298C30.4933 21.733 29.4729 18.6316 27.279 15.9068C24.8102 12.871 23.4551 9.36141 23.3074 5.72053H30.0641L29.9821 6.00928C29.339 8.27006 29.3029 10.6713 29.8784 12.9537L30.1002 13.8259C30.3555 14.8628 30.4776 15.9095 30.4618 16.9391L30.4454 18.6021C30.4422 18.9643 30.7329 19.2609 31.0951 19.2649H31.1017C31.4613 19.2649 31.7547 18.9755 31.7579 18.6152L31.7743 16.9555C31.7914 15.8169 31.6569 14.6587 31.3734 13.5069L31.1502 12.6315C30.6311 10.5735 30.664 8.40722 31.2441 6.36825L31.3727 5.91741C32.3951 6.321 33.1229 7.31391 33.1229 8.47809V36.6168C33.1229 38.1373 31.8866 39.3743 30.366 39.3743ZM11.6314 2.625H33.4602C34.9827 2.625 36.2217 3.86006 36.2217 5.37797V33.5199C36.2217 34.6986 35.4887 35.6947 34.4361 36.0898V8.47809C34.4361 6.23372 32.6104 4.40803 30.366 4.40803H9.07137C9.4684 3.36853 10.4738 2.625 11.6314 2.625ZM8.53784 5.72053H19.6495C19.5025 9.35747 18.1506 12.8678 15.6883 15.9075C13.4879 18.6224 12.4635 21.7245 12.644 25.1298C12.4642 28.5416 13.4879 31.6483 15.6877 34.3606C16.9483 35.9225 17.9196 37.6051 18.5876 39.3743H8.53849C7.01796 39.3743 5.78093 38.1373 5.78093 36.6168V33.2745C6.45555 31.6601 7.36315 30.137 8.48665 28.751C10.6575 26.0859 11.7101 22.8972 11.5316 19.5274C11.7121 16.109 10.6877 13.0062 8.4873 10.3051C7.60924 9.22425 6.87752 8.0745 6.29412 6.88603C6.79418 6.18253 7.61187 5.71922 8.53849 5.71922L8.53784 5.72053Z"
                                            fill="black" />
                                        <path
                                            d="M21.4785 33.1695C23.9047 33.1695 25.7336 29.4919 25.7336 24.6166C25.7336 19.7413 23.904 16.0637 21.4785 16.0637C19.053 16.0637 17.2234 19.7413 17.2234 24.6166C17.2234 29.4919 19.053 33.1695 21.4785 33.1695ZM21.4785 17.3762C22.8704 17.3762 24.4211 20.3497 24.4211 24.6166C24.4211 28.8835 22.8704 31.857 21.4785 31.857C20.0866 31.857 18.5359 28.8835 18.5359 24.6166C18.5359 20.3497 20.0866 17.3762 21.4785 17.3762Z"
                                            fill="black" />
                                    </svg>
                                </div>
                                Termite Resistant
                            </div>
                        </div>

                        <h3 class="section-title fw-light text-start fs-4 mt-md-4 mt-3">Available In</h3>

                        <ul class="avil-product d-flex gap-3 list-unstyled ">
                            <li class="d-flex align-items-center">
                                <span class="bg-warning rounded-circle me-2"></span>
                                6mm
                            </li>
                            <li class="d-flex align-items-center">
                                <span class="bg-warning rounded-circle me-2"></span>
                                12mm
                            </li>
                            <li class="d-flex align-items-center">
                                <span class="bg-warning rounded-circle me-2"></span>
                                18mm
                            </li>
                        </ul>


                    </div>
                </div>

                <div class="d-flex mx-auto text-center justify-content-center">
                    <button class="btn g-btn mt-3" data-bs-toggle="modal" data-bs-target="#productEnquiryModal">
                        Get a Quote
                    </button>
                </div>
            </div>
        </div>
    </section>

    <section class="specifications position-relative">
        <img src="<?php echo base_url(); ?>assets/front/img/pages/specifications.jpg" alt="" class="img-fluid w-100 specification-bg">
        <div class="position-absolute top-0 start-0 w-100 h-100 d-flex">
            <div class="spec-overlay position-absolute top-0 start-0 w-100 h-100">
                <div class="container ">

                    <div class="row justify-content-center text-center card-contenet">
                        <div class="col-lg-8">
                            <h2 class="section-title fs-1 text-white">
                                SPECIFICATIONS
                            </h2>

                            <p class="spec-subtitle">
                                Find quick answers to commonly asked questions about our premium plywood
                                products, specifications, and bulk order support.
                            </p>
                        </div>
                    </div>


                    <div class="row align-items-end justify-content-end mt-5 mb-5">

                        <div class="col-lg-9">
                            <div class="spec-card">
                                <div class="row g-4">

                                    <div class="col-md-4 col-6">
                                        <div class="spec-item">
                                            <h6>GRADE:</h6>
                                            <p>BWP Grade, Marine Grade (IS:710)</p>
                                        </div>

                                        <div class="spec-item">
                                            <h6>SPECIES USED:</h6>
                                            <p>Hardwood</p>
                                        </div>

                                        <div class="spec-item">
                                            <h6>SIZE:</h6>
                                            <p>8 feet by 4 feet (standard sheet)</p>
                                        </div>
                                    </div>

                                    <div class="col-md-4 col-6">
                                        <div class="spec-item">
                                            <h6>WIDTHS</h6>
                                            <p>Up to +1 to 2 mm of specified width</p>
                                        </div>

                                        <div class="spec-item">
                                            <h6>THICKNESS TOLERANCE</h6>
                                            <p>Exact thickness as specified</p>
                                        </div>

                                        <div class="spec-item">
                                            <h6>FACE VENEER THICKNESS</h6>
                                            <p>0.30 MM</p>
                                        </div>
                                    </div>

                                    <div class="col-md-4 col-6">
                                        <div class="spec-item">
                                            <h6>MYCOLOGICAL TESTS</h6>
                                            <p>Glue Shear Strength &gt; 1170 N</p>
                                        </div>

                                        <div class="spec-item">
                                            <h6>TENSILE STRENGTH</h6>
                                            <p>97 N/MM2</p>
                                        </div>

                                        <div class="spec-item">
                                            <h6>SQUARENESS</h6>
                                            <p>0.20%</p>
                                        </div>
                                    </div>

                                    <div class="col-md-4 col-6">
                                        <div class="spec-item">
                                            <h6>Both Side Gurjan<br /> (Diptocarpus spp.):</h6>
                                            <p>Both Side Gurjan <br />(Diptocarpus spp.)</p>
                                        </div>

                                        <div class="spec-item">
                                            <h6>Both Side Gurjan<br /> (Diptocarpus spp.):</h6>
                                            <p>2400 X 1220mm & 2140 X 1220mm</p>
                                        </div>


                                    </div>

                                    <div class="col-md-4 col-6">
                                        <div class="spec-item">
                                            <h6>CALIBRATIONS:</h6>
                                            <p>Both Sides Calibrated</p>
                                        </div>

                                        <div class="spec-item">
                                            <h6>RESINS USED:</h6>
                                            <p>High Solid BWP grade Phenolic Polymer</p>
                                        </div>

                                        <div class="spec-item">
                                            <h6>EMISSION LEVEL:</h6>
                                            <p>E0-Level Compliant</p>
                                        </div>
                                    </div>

                                    <div class="col-md-4 col-6">
                                        <div class="spec-item">
                                            <h6>STATIC BENDING STRENGTH</h6>
                                            <p>Modulus Of Rupture (DRY STATE)<br />
                                                Along The Grain > 58 N/ MM2<br />
                                                Across The Grain > 49 N/MM2<br />
                                                Modulus Of Elasticity (DRY STATE)</p>
                                        </div>

                                        <div class="spec-item">
                                            <h6>SQUARENESS:</h6>
                                            <p>0.20%</p>
                                        </div>


                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>
            </div>
        </div>
    </section>

    <section class="features py-5">
        <div class="container">
            <div class="row justify-content-center text-center mb-md-5 mb-2">
                <div class="col-lg-8 col-md-10">
                    <h2 class="section-title mb-2">
                        USPs and Features
                    </h2>

                    <p class="mb-0">
                        Discover the key features that make our plywood a reliable choice for strength,
                        durability, and long-lasting performance across a wide range of applications.
                    </p>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="bg-white-transparent rounded-4 p-xl-5 p-lg-5 p-md-4 p-4 feature-arround">
                        <ul class="featureslist">
                            <li>EBWP grade for reliable moisture resistance</li>
                            <li>100% hardwood core for consistent strength</li>
                            <li>Termite and borer resistant treatment</li>
                            <li>Available in 6mm, 12mm, and 18mm thickness</li>
                            <li>Standard 8 by 4 foot sheet size for easy planning</li>
                            <li>Suitable for both residential and commercial interiors</li>
                            <li>Backed by a warranty against manufacturing defects</li>
                            <li>ISI certified under IS 303</li>
                            <li>E0 emission grade for healthier indoor air</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="applications py-5">
        <div class="container">

            <div class="text-center mb-5">
                <h2 class="section-title">Applications</h2>
                <p class="section-desc">
                    Suitable for a wide range of residential, commercial, and decorative applications.
                </p>
            </div>

            <div class="row g-4 justify-content-center">
                <div class="col-lg-3 col-md-6">
                    <div class="application-card">
                        <i class="bi bi-house-door"></i>
                        <h6>IFurniture Manufacturing</h6>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="application-card">
                        <i class="bi bi-layers"></i>
                        <h6>Residential Interiors</h6>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="application-card">
                        <i class="bi bi-grid-3x3-gap"></i>
                        <h6>Commercial Spaces</h6>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="application-card">
                        <i class="bi bi-building"></i>
                        <h6>Construction Projects</h6>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- Description & Specifications Tabs -->
    <section class=" productlist mb-5">
        <div class="container productdetails">
            <!-- <ul class="nav nav-tabs border-0 collections-tabs" id="collectionsTab" role="tablist">
                <?php if (!empty($product['descriptions'])): ?>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link text-decoration-none active" data-bs-toggle="tab"
                            data-bs-target="#collections1" type="button" aria-selected="true" role="tab">
                            Description
                        </button>
                    </li>
                <?php endif; ?>

                <?php if (!empty($product['specifications'])): ?>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link text-decoration-none" data-bs-toggle="tab" data-bs-target="#collections2"
                            type="button" aria-selected="false" role="tab" tabindex="-1">
                            Specifications
                        </button>
                    </li>
                <?php endif; ?>
            </ul> -->

            <div class="tab-content mt-md-5 mt-5">
                <!-- Description Tab -->
                <?php if (!empty($product['descriptions'])): ?>
                    <div class="tab-pane fade <?= !empty($product['descriptions']) ? 'show active' : '' ?>"
                        id="collections1" role="tabpanel">
                        <div class="row justify-content-between">
                            <div class="col-lg-12">
                                <!-- <?= $product['descriptions'] ?> -->
                                <section class="compare-section">
                                    <div class="">
                                        <div class="row justify-content-center">
                                            <div class="col-md-8">
                                                <div class="text-center mb-5">
                                                    <h2 class="section-title">Why Plywood is Better than MDF & HDHMR</h2>
                                                    <p class="section-desc">
                                                        Compare strength, durability, moisture resistance, and overall value
                                                        to make
                                                        the right choice.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="comparison-wrapper">

                                            <div class="table-responsive">
                                                <table class="table compare-table align-middle text-center mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th>Features</th>
                                                            <th>Plywood</th>
                                                            <th>MDF</th>
                                                            <th>HDHMR</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody>
                                                        <tr>
                                                            <td>Strength</td>
                                                            <td><span class="badge-best">High load bearing capacity, above 275 kg</span></td>
                                                            <td>Moderate</td>
                                                            <td>Above 150 kg</td>
                                                        </tr>

                                                        <tr>
                                                            <td>Load Bearing Capacity</td>
                                                            <td><span class="badge-best">Excellent</span></td>
                                                            <td>Moderate</td>
                                                            <td>Good</td>
                                                        </tr>

                                                        <tr>
                                                            <td>Moisture Resistance</td>
                                                            <td><span class="badge-best">Boiling water proof</span></td>
                                                            <td>Not water proof</td>
                                                            <td>Not water proof</td>
                                                        </tr>

                                                        <tr>
                                                            <td>Screw Holding Strength</td>
                                                            <td><span class="badge-best">Face screw withdrawal above 800 kg, edge screw withdrawal above 550 kg</span></td>
                                                            <td>Moderate</td>
                                                            <td>Face screw withdrawal above 450 kg, edge screw withdrawal above 350 kg</td>
                                                        </tr>

                                                        <tr>
                                                            <td>Durability</td>
                                                            <td><span class="badge-best">High</span></td>
                                                            <td>Moderate</td>
                                                            <td>High</td>
                                                        </tr>

                                                        <tr>
                                                            <td>Life Span</td>
                                                            <td><span class="badge-best">20+ Years</span></td>
                                                            <td>8-12 Years</td>
                                                            <td>12-18 Years</td>
                                                        </tr>

                                                        <tr>
                                                            <td>Termite Resistance</td>
                                                            <td><span class="badge-best">Termite and pest proof</span></td>
                                                            <td>Resistant</td>
                                                            <td>Resistant</td>
                                                        </tr>

                                                        <tr>
                                                            <td>Cost Efficiency</td>
                                                            <td><span class="badge-best">High Value</span></td>
                                                            <td>Budget Option</td>
                                                            <td>Premium Option</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>

                                        </div>

                                    </div>
                                </section>

                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Specifications Tab -->
                <?php if (!empty($product['specifications'])): ?>
                    <div class="tab-pane fade <?= empty($product['descriptions']) ? 'show active' : '' ?>" id="collections2"
                        role="tabpanel">
                        <div class="container my-5">
                            <?= $product['specifications'] ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>


    <?php if (!empty($faqs)): ?>
        <!-- FAQ Section -->
        <section class="py-5 faq">
            <div class="container">
                <div class="row justify-content-center text-center align-items-center">
                    <div class="col-lg-6">
                        <h2 class="section-title fw-light my-2">
                            <?= !empty($product['faqs_title']) ? htmlspecialchars($product['faqs_title']) : 'Frequently Asked Questions' ?>
                        </h2>
                        <p class="text-center mt-4">
                            <?= !empty($product['faqs_brief']) ? htmlspecialchars($product['faqs_brief']) : 'Find quick answers to commonly asked questions about our premium plywood products' ?>
                        </p>
                    </div>
                </div>

                <?php if (!empty($faqs)): ?>
                    <div class="row g-4 faq-section mt-4">
                        <?php
                        $half = ceil(count($faqs) / 2);
                        $leftFaqs = array_slice($faqs, 0, $half);
                        $rightFaqs = array_slice($faqs, $half);
                        ?>

                        <!-- Left Column FAQs -->
                        <div class="col-lg-6">
                            <div class="accordion faq-accordion" id="faqLeft">
                                <?php foreach ($leftFaqs as $index => $faq): ?>
                                    <div class="accordion-item">
                                        <button class="accordion-button collapsed" data-bs-toggle="collapse"
                                            data-bs-target="#faq_left_<?= $index ?>">
                                            <?= htmlspecialchars($faq['questions']) ?>
                                        </button>
                                        <div id="faq_left_<?= $index ?>" class="accordion-collapse collapse"
                                            data-bs-parent="#faqLeft">
                                            <div class="accordion-body">
                                                <?= htmlspecialchars($faq['answers']) ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Right Column FAQs -->
                        <div class="col-lg-6">
                            <div class="accordion faq-accordion" id="faqRight">
                                <?php foreach ($rightFaqs as $index => $faq): ?>
                                    <div class="accordion-item">
                                        <button class="accordion-button collapsed" data-bs-toggle="collapse"
                                            data-bs-target="#faq_right_<?= $index ?>">
                                            <?= htmlspecialchars($faq['questions']) ?>
                                        </button>
                                        <div id="faq_right_<?= $index ?>" class="accordion-collapse collapse"
                                            data-bs-parent="#faqRight">
                                            <div class="accordion-body">
                                                <?= htmlspecialchars($faq['answers']) ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4">
                        <p class="text-muted">No FAQs available for this product.</p>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>

    <!-- Related Products Section -->
    <?php if (!empty($relatedProducts)): ?>
        <section class="py-md-5 py-3 related-products">
            <div class="container">
                <div
                    class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center mb-4">
                    <h2 class="section-title fw-light mb-1 mb-md-2 fs-2 fs-sm-4 fs-md-2">
                        Related Products
                    </h2>
                    <!-- <a href="<?= base_url('category/' . $category['slug']) ?>" class="btn g-btn">
                        See More
                    </a> -->
                </div>

                <div class="row productlist">
                    <?php foreach ($relatedProducts as $related):
                        $relatedImages = $related['images'] ?? [];
                        $relatedImage = !empty($relatedImages[0]) ? base_url('uploads/products/' . $relatedImages[0]) : base_url('assets/front/img/pages/product1.jpg');
                        $relatedPoints = json_decode($related['points'], true);
                        $firstPoint = !empty($relatedPoints) ? $relatedPoints[0] : '';
                        ?>
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="position-relative productbox ">
                                <img src="<?= $relatedImage ?>" class="rounded-4 w-100 h-100 object-fit-cover"
                                    alt="<?= htmlspecialchars($related['name']) ?>">
                                <div
                                    class="p-4 position-absolute gradientbg rounded-4 w-100 h-50 bottom-0 start-0 d-flex align-items-end z-1 text-white">
                                    <div class="w-100 text-white">
                                        <h3 class="section-title fs-4 text-white m-0">
                                            <?= htmlspecialchars($related['name']) ?>
                                        </h3>
                                        <?php if ($firstPoint): ?>
                                            <p class="fw-light m-0 mt-1 small"><?= htmlspecialchars(substr($firstPoint, 0, 40)) ?>
                                            </p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <a href="<?= base_url('product/' . $category['slug'] . '/' . $related['slug']) ?>"
                                    class="arrow position-absolute bottom-0 end-0 m-3 z-3">
                                    <div
                                        class="bg-white rounded-circle d-flex align-items-center justify-content-center arrow-bg fs-6">
                                        <i class="bi bi-arrow-up-right text-black"></i>
                                    </div>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>