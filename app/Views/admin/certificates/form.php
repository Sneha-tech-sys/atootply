<?= view('admin/common/form-header', ['title' => $title]) ?>

<form method="post" action="<?= base_url('admin/certificates/save') ?>" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= $row['id'] ?? '' ?>">
    <input type="hidden" name="old_image" value="<?= $row['image'] ?? '' ?>">

    <div class="row">
        <div class="col-md-8">
            <div class="mb-3">
                <label>Certificate Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($row['name'] ?? '') ?>"
                    required>
                <small class="text-muted">Example: ISO 9001:2015 Certification, FSC Certified, etc.</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="mb-3">
                <label>Order</label>
                <input type="number" class="form-control" name="order" value="<?= $row['order'] ?? 0 ?>">
                <small class="text-muted">Lower number = Higher priority</small>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label>Certificate Image</label>
                <input type="file" class="form-control" name="image" accept="image/jpeg,image/png,image/webp" <?= isset($row) ? '' : 'required' ?>>
                <small class="text-muted">Allowed: JPG, JPEG, PNG, WEBP only</small>

                <?php if (!empty($row['image'])): ?>
                    <div class="mt-2">
                        <img src="<?= base_url('uploads/certificates/' . $row['image']) ?>" height="100"
                            class="img-thumbnail">
                        <div class="mt-1">
                            <label class="text-warning">
                                <input type="checkbox" name="remove_image" value="1"> Remove this image
                            </label>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="1" <?= isset($row['status']) && $row['status'] == 1 ? 'selected' : '' ?>>Active</option>
                    <option value="0" <?= isset($row['status']) && $row['status'] == 0 ? 'selected' : '' ?>>Inactive
                    </option>
                </select>
            </div>

            <div class="mb-3">
                <label>Preview</label>
                <div class="border rounded p-3 bg-light">
                    <div class="d-flex align-items-center">
                        <?php if (!empty($row['image'])): ?>
                            <img src="<?= base_url('uploads/certificates/' . $row['image']) ?>" height="40" class="mr-2">
                        <?php else: ?>
                            <i class="fa fa-file-image-o fa-2x text-muted mr-2"></i>
                        <?php endif; ?>
                        <span>
                            <?= htmlspecialchars($row['name'] ?? 'Certificate Name') ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center">
        <button class="btn btn-success btn-lg">
            <i class="fa fa-save"></i>
            <?= isset($row['id']) ? 'Update Certificate' : 'Save Certificate' ?>
        </button>
        <a href="<?= base_url('admin/certificates') ?>" class="btn btn-secondary btn-lg">
            <i class="fa fa-times"></i> Cancel
        </a>
    </div>
</form>

<script>
    // Handle remove image checkbox
    $('input[name="remove_image"]').on('change', function () {
        if ($(this).is(':checked')) {
            $('#old_image_holder').remove();
            $(this).closest('.mt-2').find('img').hide();
        } else {
            $(this).closest('.mt-2').find('img').show();
        }
    });
</script>

<?= view('admin/common/form-footer') ?>