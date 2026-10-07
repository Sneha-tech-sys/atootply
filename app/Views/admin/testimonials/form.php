<?= view('admin/common/form-header', ['title' => $title]) ?>

<form method="post" action="<?= base_url('admin/testimonials/save') ?>" enctype="multipart/form-data"
    id="testimonialForm">
    <input type="hidden" name="id" value="<?= $row['id'] ?? '' ?>">
    <input type="hidden" name="old_image" value="<?= $row['image'] ?? '' ?>">

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Client Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label>Client Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="name"
                                    value="<?= htmlspecialchars($row['name'] ?? '') ?>" required>
                                <small class="text-muted">Example: Rajesh Kumar, Priya Singh, etc.</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label>Designation / Company</label>
                                <input type="text" class="form-control" name="designation"
                                    value="<?= htmlspecialchars($row['designation'] ?? '') ?>"
                                    placeholder="CEO, Founder, Customer, etc.">
                                <small class="text-muted">Example: CEO of ABC Constructions</small>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Testimonial Message <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="message" rows="5" required
                            placeholder="Share your experience with our products..."><?= htmlspecialchars($row['message'] ?? '') ?></textarea>
                        <small class="text-muted">Minimum 10 characters. HTML tags allowed for formatting.</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Photo & Settings</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label>Client Photo</label>
                        <input type="file" class="form-control" name="image" accept="image/jpeg,image/png,image/webp">
                        <small class="text-muted">Allowed: JPG, JPEG, PNG, WEBP (Max: 2MB)</small>

                        <?php if (!empty($row['image'])): ?>
                            <div class="mt-3 text-center">
                                <img src="<?= base_url('uploads/testimonials/' . $row['image']) ?>" height="100" width="100"
                                    style="object-fit: cover; border-radius: 50%;" class="img-thumbnail">
                                <div class="mt-2">
                                    <label class="text-danger">
                                        <input type="checkbox" name="remove_image" value="1"> Remove this image
                                    </label>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label>Order</label>
                        <input type="number" class="form-control" name="order" value="<?= $row['order'] ?? 0 ?>">
                        <small class="text-muted">Lower number = Higher priority</small>
                    </div>

                    <div class="mb-3">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="1" <?= isset($row['status']) && $row['status'] == 1 ? 'selected' : '' ?>>Active
                            </option>
                            <option value="0" <?= isset($row['status']) && $row['status'] == 0 ? 'selected' : '' ?>
                                >Inactive</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Preview Card -->
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Live Preview</h5>
                </div>
                <div class="card-body">
                    <div class="testimonial-preview text-center">
                        <?php if (!empty($row['image'])): ?>
                            <img src="<?= base_url('uploads/testimonials/' . $row['image']) ?>" height="60" width="60"
                                style="object-fit: cover; border-radius: 50%;" class="mb-2" id="previewImage">
                        <?php else: ?>
                            <div class="bg-secondary text-white rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center"
                                style="width:60px;height:60px;">
                                <i class="fa fa-user fa-2x"></i>
                            </div>
                        <?php endif; ?>

                        <h6 id="previewName">
                            <?= htmlspecialchars($row['name'] ?? 'Client Name') ?>
                        </h6>
                        <small class="text-muted" id="previewDesignation">
                            <?= htmlspecialchars($row['designation'] ?? 'Designation') ?>
                        </small>
                        <div class="mt-2">
                            <i class="fa fa-star text-warning"></i>
                            <i class="fa fa-star text-warning"></i>
                            <i class="fa fa-star text-warning"></i>
                            <i class="fa fa-star text-warning"></i>
                            <i class="fa fa-star text-warning"></i>
                        </div>
                        <p class="mt-2 small" id="previewMessage">
                            <?= htmlspecialchars(substr($row['message'] ?? 'Testimonial message will appear here', 0, 100)) ?>...
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mb-4">
        <button type="submit" class="btn btn-success btn-lg">
            <i class="fa fa-save"></i>
            <?= isset($row['id']) ? 'Update Testimonial' : 'Save Testimonial' ?>
        </button>
        <a href="<?= base_url('admin/testimonials') ?>" class="btn btn-secondary btn-lg">
            <i class="fa fa-times"></i> Cancel
        </a>
    </div>
</form>

<script>
    $(document).ready(function () {
        // Live Preview
        $('input[name="name"]').on('keyup', function () {
            let val = $(this).val();
            $('#previewName').text(val || 'Client Name');
        });

        $('input[name="designation"]').on('keyup', function () {
            let val = $(this).val();
            $('#previewDesignation').text(val || 'Designation');
        });

        $('textarea[name="message"]').on('keyup', function () {
            let val = $(this).val();
            let shortVal = val.length > 100 ? val.substring(0, 100) + '...' : val;
            $('#previewMessage').text(shortVal || 'Testimonial message will appear here');
        });

        // Image preview
        $('input[name="image"]').on('change', function (e) {
            if (e.target.files && e.target.files[0]) {
                let reader = new FileReader();
                reader.onload = function (ev) {
                    let img = $('#previewImage');
                    if (img.length) {
                        img.attr('src', ev.target.result);
                    } else {
                        $('.testimonial-preview').prepend(`
                        <img src="${ev.target.result}" height="60" width="60" 
                             style="object-fit: cover; border-radius: 50%;" class="mb-2" id="previewImage">
                    `);
                        $('.testimonial-preview .bg-secondary').remove();
                    }
                };
                reader.readAsDataURL(e.target.files[0]);
            }
        });

        // Remove image preview when checkbox is checked
        $('input[name="remove_image"]').on('change', function () {
            if ($(this).is(':checked')) {
                $('#previewImage').hide();
            } else {
                $('#previewImage').show();
            }
        });

        // Character count for message
        $('textarea[name="message"]').on('keyup', function () {
            let count = $(this).val().length;
            if (count < 10) {
                $(this).addClass('is-invalid');
            } else {
                $(this).removeClass('is-invalid');
            }
        });
    });
</script>

<style>
    .testimonial-preview {
        background-color: #f8f9fa;
        padding: 15px;
        border-radius: 10px;
    }
</style>

<?= view('admin/common/form-footer') ?>