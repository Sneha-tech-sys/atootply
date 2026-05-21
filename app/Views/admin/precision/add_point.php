<?= view('admin/common/form-header', ['title' => $title]) ?>

<form action="<?= base_url('admin/precision/save-point') ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <input type="hidden" name="tab_id" value="<?= $tab['id'] ?>">

    <div class="card">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">Add New Point for: <?= htmlspecialchars($tab['tab_name']) ?></h5>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label>Point Text <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="point_text" required>
            </div>

            <div class="mb-3">
                <label>Icon Image</label>
                <input type="file" class="form-control" name="image" accept="image/*">
                <small class="text-muted">PNG, JPG, SVG (24x24px recommended)</small>
            </div>

            <div class="mb-3">
                <label>Order</label>
                <input type="number" class="form-control" name="order" value="0">
            </div>
        </div>
        <div class="card-footer text-center">
            <a href="<?= base_url('admin/precision/edit-tab/' . $tab['id']) ?>" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-success">Save Point</button>
        </div>
    </div>
</form>

<?= view('admin/common/form-footer') ?>