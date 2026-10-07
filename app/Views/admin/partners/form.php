<?= view('admin/common/form-header', ['title' => $title]) ?>

<form method="post" action="<?= base_url('admin/partners/save') ?>" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= $row['id'] ?? '' ?>">
    <input type="hidden" name="old_image" value="<?= $row['image'] ?? '' ?>">

    <div class="row">
        <div class="col-md-8">
            <div class="mb-3">
                <label>Partner Name</label>
                <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($row['name'] ?? '') ?>"
                    placeholder="e.g. Wigwam, Associate Partner">
            </div>

            <div class="mb-3">
                <label>Partner Website / Link (Optional)</label>
                <input type="url" class="form-control" name="link" value="<?= htmlspecialchars($row['link'] ?? '') ?>"
                    placeholder="https://example.com">
            </div>
        </div>
        <div class="col-md-4">
            <div class="mb-3">
                <label>Order</label>
                <input type="number" class="form-control" name="order" value="<?= $row['order'] ?? 0 ?>">
                <small class="text-muted">Lower number = Appears earlier in slider</small>
            </div>
            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="1" <?= (!isset($row) || (isset($row['status']) && $row['status'] == 1)) ? 'selected' : '' ?>>Active</option>
                    <option value="0" <?= (isset($row['status']) && $row['status'] == 0) ? 'selected' : '' ?>>Inactive</option>
                </select>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label>Partner Logo Image <span class="text-danger">*</span></label>
                <input type="file" class="form-control" name="image" accept="image/jpeg,image/png,image/webp" <?= isset($row) ? '' : 'required' ?> id="partnerImageInput">
                <small class="text-muted">Strictly Allowed: JPG, JPEG, PNG, WEBP (Max: 5MB)</small>

                <?php if (!empty($row['image'])): ?>
                    <div class="mt-3 p-2 border bg-light text-center">
                        <img src="<?= base_url('uploads/partners/' . $row['image']) ?>" height="70" style="max-width: 150px; object-fit: contain;" id="partnerCurrentImg">
                        <div class="small text-muted mt-1">Current Logo</div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="text-center mt-4">
        <button type="submit" class="btn btn-success btn-lg">
            <i class="fa fa-save"></i>
            <?= isset($row['id']) ? 'Update Partner' : 'Save Partner' ?>
        </button>
        <a href="<?= base_url('admin/partners') ?>" class="btn btn-secondary btn-lg">
            <i class="fa fa-times"></i> Cancel
        </a>
    </div>
</form>

<?= view('admin/common/form-footer') ?>

<script>
    document.addEventListener('change', function(e) {
        if (e.target && e.target.id === 'partnerImageInput') {
            const file = e.target.files[0];
            if (file) {
                const allowedExts = ['jpg', 'jpeg', 'png', 'webp'];
                const ext = file.name.split('.').pop().toLowerCase();
                if (!allowedExts.includes(ext)) {
                    alert('Invalid file selected! Strictly only JPG, JPEG, PNG, and WEBP images are allowed.');
                    e.target.value = '';
                    return false;
                }
                if (file.size > 5242880) {
                    alert('File size exceeds 5MB limit.');
                    e.target.value = '';
                    return false;
                }
            }
        }
    });
</script>
