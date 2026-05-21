<?= view('admin/common/form-header', ['title' => $title]) ?>

<form method="post" action="<?= base_url('admin/homepage/save') ?>" enctype="multipart/form-data">
    <input type="hidden" name="old_about_image" value="<?= $row['about_image'] ?? '' ?>">
    <input type="hidden" name="old_cta_banner_1" value="<?= $row['cta_banner_1'] ?? '' ?>">
    <input type="hidden" name="old_cta_banner_2" value="<?= $row['cta_banner_2'] ?? '' ?>">

    <!-- About Section -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">About Section</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>About Title</label>
                        <input type="text" class="form-control" name="about_title"
                            value="<?= htmlspecialchars($row['about_title'] ?? '') ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>About Button Text</label>
                        <input type="text" class="form-control" name="about_btn_txt"
                            value="<?= htmlspecialchars($row['about_btn_txt'] ?? '') ?>">
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label>About Brief</label>
                <textarea class="form-control" name="about_brief" id="about_brief"
                    rows="4"><?= htmlspecialchars($row['about_brief'] ?? '') ?></textarea>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>About Image</label>
                        <input type="file" class="form-control" name="about_image" accept="image/*">
                        <?php if (!empty($row['about_image'])): ?>
                            <img src="<?= base_url('uploads/home/' . $row['about_image']) ?>" height="100" class="mt-2">
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>About Button Link</label>
                        <input type="text" class="form-control" name="about_btn_link"
                            value="<?= htmlspecialchars($row['about_btn_link'] ?? '') ?>">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Section -->
    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">Statistics Section</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <div class="mb-3">
                        <label>Excellence Title</label>
                        <input type="text" class="form-control" name="excellence_title"
                            value="<?= htmlspecialchars($row['excellence_title'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label>Excellence Number</label>
                        <input type="text" class="form-control" name="excellence_number"
                            value="<?= htmlspecialchars($row['excellence_number'] ?? '') ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label>Skilled Title</label>
                        <input type="text" class="form-control" name="skilled_title"
                            value="<?= htmlspecialchars($row['skilled_title'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label>Skilled Number</label>
                        <input type="text" class="form-control" name="skilled_number"
                            value="<?= htmlspecialchars($row['skilled_number'] ?? '') ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label>Dealer Title</label>
                        <input type="text" class="form-control" name="dealer_title"
                            value="<?= htmlspecialchars($row['dealer_title'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label>Dealer Number</label>
                        <input type="text" class="form-control" name="dealer_number"
                            value="<?= htmlspecialchars($row['dealer_number'] ?? '') ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label>Quality Title</label>
                        <input type="text" class="form-control" name="quality_title"
                            value="<?= htmlspecialchars($row['quality_title'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label>Quality Brief</label>
                        <textarea class="form-control" name="quality_brief"
                            rows="2"><?= htmlspecialchars($row['quality_brief'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Cards Section -->
    <div class="card mb-4">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0">Features Cards (5 Cards)</h5>
        </div>
        <div class="card-body">
            <?php for ($i = 1; $i <= 5; $i++): ?>
                <div class="card mb-3">
                    <div class="card-header bg-light">
                        <strong>Card
                            <?= $i ?>
                        </strong>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label>Card
                                <?= $i ?> Title
                            </label>
                            <input type="text" class="form-control" name="cards_title_<?= $i ?>"
                                value="<?= htmlspecialchars($row['cards_title_' . $i] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label>Card
                                <?= $i ?> Brief
                            </label>
                            <textarea class="form-control" name="cards_brief_<?= $i ?>"
                                rows="2"><?= htmlspecialchars($row['cards_brief_' . $i] ?? '') ?></textarea>
                        </div>
                    </div>
                </div>
            <?php endfor; ?>
        </div>
    </div>

    <!-- Products Category Section -->
    <div class="card mb-4">
        <div class="card-header bg-warning">
            <h5 class="mb-0">Product Category Section</h5>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label>Product Category Title</label>
                <input type="text" class="form-control" name="product_category_title"
                    value="<?= htmlspecialchars($row['product_category_title'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label>Product Category Brief</label>
                <textarea class="form-control" name="product_category_brief"
                    rows="3"><?= htmlspecialchars($row['product_category_brief'] ?? '') ?></textarea>
            </div>
        </div>
    </div>

    <!-- CTA Section 1 -->
    <div class="card mb-4">
        <div class="card-header bg-danger text-white">
            <h5 class="mb-0">CTA Section 1</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>CTA Banner Image 1</label>
                        <input type="file" class="form-control" name="cta_banner_1" accept="image/*">
                        <?php if (!empty($row['cta_banner_1'])): ?>
                            <img src="<?= base_url('uploads/home/' . $row['cta_banner_1']) ?>" height="80" class="mt-2">
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>CTA Title 1</label>
                        <input type="text" class="form-control" name="cta_title_1"
                            value="<?= htmlspecialchars($row['cta_title_1'] ?? '') ?>">
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <label>CTA Brief 1</label>
                <textarea class="form-control" name="cta_brief_1"
                    rows="2"><?= htmlspecialchars($row['cta_brief_1'] ?? '') ?></textarea>
            </div>
            <div class="mb-3">
                <label>CTA Link 1</label>
                <input type="text" class="form-control" name="cta_link_1"
                    value="<?= htmlspecialchars($row['cta_link_1'] ?? '') ?>">
            </div>
        </div>
    </div>

    <!-- Video Section -->
    <div class="card mb-4">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Video Section</h5>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label>Video File URL or Embed Code</label>
                <input type="text" class="form-control" name="video_file"
                    value="<?= htmlspecialchars($row['video_file'] ?? '') ?>">
                <small class="text-muted">YouTube link or video embed code</small>
            </div>
        </div>
    </div>

    <!-- CTA Section 2 -->
    <div class="card mb-4">
        <div class="card-header bg-danger text-white">
            <h5 class="mb-0">CTA Section 2</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>CTA Banner Image 2</label>
                        <input type="file" class="form-control" name="cta_banner_2" accept="image/*">
                        <?php if (!empty($row['cta_banner_2'])): ?>
                            <img src="<?= base_url('uploads/home/' . $row['cta_banner_2']) ?>" height="80" class="mt-2">
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>CTA Title 2</label>
                        <input type="text" class="form-control" name="cta_title_2"
                            value="<?= htmlspecialchars($row['cta_title_2'] ?? '') ?>">
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <label>CTA Brief 2</label>
                <textarea class="form-control" name="cta_brief_2"
                    rows="2"><?= htmlspecialchars($row['cta_brief_2'] ?? '') ?></textarea>
            </div>
            <div class="mb-3">
                <label>CTA Link 2</label>
                <input type="text" class="form-control" name="cta_link_2"
                    value="<?= htmlspecialchars($row['cta_link_2'] ?? '') ?>">
            </div>
        </div>
    </div>

    <div class="text-center mb-4">
        <button type="submit" class="btn btn-success btn-lg">
            <i class="fa fa-save"></i> Update Home Page
        </button>
    </div>
</form>
<script src="<?php echo base_url(); ?>assets/admin/vendors/bower_components/ckeditor/ckeditor.js"></script>
<script src="<?php echo base_url(); ?>assets/admin/vendors/bower_components/ckfinder/ckfinder.js"></script>
<script type="text/javascript">
    var editor = CKEDITOR.replace('about_brief', {
        filebrowserBrowseUrl: '<?php echo base_url(); ?>assets/admin/vendors/bower_components/ckfinder/ckfinder.html',
        filebrowserImageBrowseUrl: '<?php echo base_url(); ?>assets/admin/vendors/bower_components/ckfinder/ckfinder.html?type=Images',
        filebrowserFlashBrowseUrl: '<?php echo base_url(); ?>assets/admin/vendors/bower_components/ckfinder/ckfinder.html?type=Flash',
        filebrowserUploadUrl: '<?php echo base_url(); ?>assets/admin/vendors/bower_components/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files',
        filebrowserImageUploadUrl: '<?php echo base_url(); ?>assets/admin/vendors/bower_components/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Images',
        filebrowserFlashUploadUrl: '<?php echo base_url(); ?>assets/admin/vendors/bower_components/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Flash'
    });
</script>
<?= view('admin/common/form-footer') ?>