<!-- Product Enquiry Modal -->
<div class="modal fade" id="productEnquiryModal" tabindex="-1" aria-labelledby="productEnquiryModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-light fs-4" id="productEnquiryModalLabel">
                    Get Quote for <span
                        class="fw-semibold product-name-display"><?= htmlspecialchars($product['name']) ?></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Success Message -->
            <?php if (session()->has('enquiry_success')): ?>
                <div class="alert alert-success mx-3 mb-0" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> <?= session('enquiry_success') ?>
                </div>
            <?php endif; ?>

            <!-- Error Message -->
            <?php if (session()->has('enquiry_error')): ?>
                <div class="alert alert-danger mx-3 mb-0" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= session('enquiry_error') ?>
                    <?php if (session('enquiry_errors')): ?>
                        <ul class="mb-0 mt-2">
                            <?php foreach (session('enquiry_errors') as $error): ?>
                                <li><?= $error ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- Modal Body -->
            <div class="modal-body pt-3">
                <form action="<?= base_url('product/enquiry') ?>" method="post" id="productEnquiryForm">
                    <?= csrf_field() ?>

                    <!-- Hidden Fields for Product Data -->
                    <?php if (isset($product) && isset($category)): ?>
                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                        <input type="hidden" name="product_name" value="<?= htmlspecialchars($product['name']) ?>">
                        <input type="hidden" name="product_slug" value="<?= $category['slug'] . '/' . $product['slug'] ?>">
                    <?php else: ?>
                        <input type="hidden" name="product_id" value="">
                        <input type="hidden" name="product_name" value="">
                        <input type="hidden" name="product_slug" value="">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label">Full Name <span class="text-danger">*</span></label>
                        <input type="text"
                            class="form-control <?= session('enquiry_errors.full_name') ? 'is-invalid' : '' ?>"
                            name="full_name" placeholder="John Doe" value="<?= old('full_name') ?>" required>
                        <?php if (session('enquiry_errors.full_name')): ?>
                            <div class="invalid-feedback"><?= session('enquiry_errors.full_name') ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email"
                            class="form-control <?= session('enquiry_errors.email') ? 'is-invalid' : '' ?>" name="email"
                            placeholder="john@example.com" value="<?= old('email') ?>" required>
                        <?php if (session('enquiry_errors.email')): ?>
                            <div class="invalid-feedback"><?= session('enquiry_errors.email') ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                        <input type="tel"
                            class="form-control <?= session('enquiry_errors.phone') ? 'is-invalid' : '' ?>" name="phone"
                            placeholder="9876543210" value="<?= old('phone') ?>" required>
                        <?php if (session('enquiry_errors.phone')): ?>
                            <div class="invalid-feedback"><?= session('enquiry_errors.phone') ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Message / Requirements</label>
                        <textarea class="form-control <?= session('enquiry_errors.message') ? 'is-invalid' : '' ?>"
                            rows="3" name="message"
                            placeholder="Tell us about your requirements, quantity, etc..."><?= old('message') ?></textarea>
                        <?php if (session('enquiry_errors.message')): ?>
                            <div class="invalid-feedback"><?= session('enquiry_errors.message') ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex justify-content-center gap-3 mt-4">
                        <button type="button" class="btn btn-secondary px-4 py-2 rounded-pill" data-bs-dismiss="modal">
                            Cancel
                        </button>
                        <button type="submit" class="btn g-btn px-4 py-2 rounded-pill">
                            <i class="bi bi-send me-2"></i> Send Enquiry
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>