<?= view('admin/common/form-header', ['title' => $title]) ?>
<form method="post" action="<?= base_url('admin/banners/save') ?>" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= $row['id'] ?? '' ?>">
    <input type="hidden" name="old_banner" value="<?= $row['banner'] ?? '' ?>">
    <input type="hidden" name="old_tag_image" value="<?= $row['tag_image'] ?? '' ?>">

    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label>Title</label>
                <input type="text" class="form-control" name="title"
                    value="<?= isset($row['title']) ? htmlspecialchars($row['title']) : '' ?>" required>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label>Tag Line</label>
                <input type="text" class="form-control" name="tag"
                    value="<?= isset($row['tag']) ? htmlspecialchars($row['tag']) : '' ?>">
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label>Banner Image</label>
                <input type="file" class="form-control" name="banner" accept="image/jpeg,image/png,image/webp">
                <small class="text-muted">Strictly Allowed: JPG, JPEG, PNG, WEBP (Max: 5MB)</small>
                <?php if (!empty($row['banner'])): ?>
                    <img src="<?= base_url('uploads/banners/' . $row['banner']) ?>" height="80" class="mt-2">
                <?php endif; ?>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label>Tag Image (Icon)</label>
                <input type="file" class="form-control" name="tag_image" accept="image/jpeg,image/png,image/webp">
                <small class="text-muted">Strictly Allowed: JPG, JPEG, PNG, WEBP (Max: 2MB)</small>
                <?php if (!empty($row['tag_image'])): ?>
                    <img src="<?= base_url('uploads/banners/tags/' . $row['tag_image']) ?>" height="50" class="mt-2">
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="mb-3">
        <label>Alt Text</label>
        <input type="text" class="form-control" name="alt" value="<?= $row['alt'] ?? '' ?>">
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label>Button Text</label>
                <input type="text" class="form-control" name="btn_txt" value="<?= $row['btn_txt'] ?? '' ?>">
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label>Button Link</label>
                <input type="text" class="form-control" name="btn_link" value="<?= $row['btn_link'] ?? '' ?>">
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="1" <?= isset($row['status']) && $row['status'] == 1 ? 'selected' : '' ?>>Active</option>
                    <option value="0" <?= isset($row['status']) && $row['status'] == 0 ? 'selected' : '' ?>>Inactive
                    </option>
                </select>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label>Order</label>
                <input type="number" class="form-control" name="order" value="<?= $row['order'] ?? 0 ?>">
            </div>
        </div>
    </div>

    <button class="btn btn-success">
        <?= isset($row) ? 'Update Banner' : 'Save Banner' ?>
    </button>
</form>
<?= view('admin/common/form-footer') ?>