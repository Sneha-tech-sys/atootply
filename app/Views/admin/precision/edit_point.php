<?= view('admin/common/form-header', ['title' => $title]) ?>

<form action="<?= base_url('admin/precision/update-point/' . $point['id']) ?>" method="post"
    enctype="multipart/form-data">
    <?= csrf_field() ?>
    <input type="hidden" name="old_image" value="<?= $point['image'] ?? '' ?>">

    <div class="card">
        <div class="card-header bg-warning">
            <h5 class="mb-0">Edit Point</h5>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label>Point Text <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="point_text"
                    value="<?= htmlspecialchars($point['point_text']) ?>" required>
            </div>

            <div class="mb-3">
                <label>Icon Image</label>
                <input type="file" class="form-control" name="image" accept="image/*">
                <?php if (!empty($point['image']) && file_exists('uploads/precision/points/' . $point['image'])): ?>
                    <div class="mt-2">
                        <img src="<?= base_url('uploads/precision/points/' . $point['image']) ?>" height="40">
                        <label class="ms-2">
                            <input type="checkbox" name="remove_image" value="1"> Remove current image
                        </label>
                    </div>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label>Order</label>
                <input type="number" class="form-control" name="order" value="<?= $point['order'] ?>">
            </div>
        </div>
        <div class="card-footer text-center">
            <a href="<?= base_url('admin/precision/edit-tab/' . $point['tab_id']) ?>"
                class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-warning">Update Point</button>
        </div>
    </div>
</form>

<?= view('admin/common/form-footer') ?>