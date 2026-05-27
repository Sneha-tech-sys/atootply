<?= view('admin/common/form-header', ['title' => $title]) ?>

<form action="<?= base_url('admin/precision/update-tab/' . $tab['id']) ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <input type="hidden" name="old_image" value="<?= $tab['image'] ?? '' ?>">

    <div class="card">
        <div class="card-header bg-warning">
            <h5 class="mb-0">Edit Tab:
                <?= htmlspecialchars($tab['tab_name']) ?>
            </h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="mb-3">
                        <label>Section Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="section_title"
                            value="<?= htmlspecialchars($tab['section_title']) ?>" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Tab Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="tab_name"
                            value="<?= htmlspecialchars($tab['tab_name']) ?>" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Order</label>
                        <input type="number" class="form-control" name="order" value="<?= $tab['order'] ?>">
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label>Description</label>
                <textarea class="form-control" name="description"
                    rows="5"><?= htmlspecialchars($tab['description']) ?></textarea>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Button Text</label>
                        <input type="text" class="form-control" name="button_text"
                            value="<?= htmlspecialchars($tab['button_text']) ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Button Link</label>
                        <input type="text" class="form-control" name="button_link"
                            value="<?= htmlspecialchars($tab['button_link']) ?>">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label>Tab Image</label>
                        <input type="file" class="form-control" name="image" accept="image/*">
                        <?php if (!empty($tab['image'])): ?>
                            <div class="mt-2">
                                <img src="<?= base_url('uploads/precision/' . $tab['image']) ?>" height="80"
                                    class="img-thumbnail">
                                <div class="mt-1">
                                    <label class="text-danger">
                                        <input type="checkbox" name="remove_image" value="1"> Remove current image
                                    </label>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label>Image Alt Text</label>
                        <input type="text" class="form-control" name="image_alt"
                            value="<?= htmlspecialchars($tab['image_alt'] ?? '') ?>">
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="1" <?= $tab['status'] == 1 ? 'selected' : '' ?>>Active</option>
                    <option value="0" <?= $tab['status'] == 0 ? 'selected' : '' ?>>Inactive</option>
                </select>
            </div>
        </div>
        <div class="card-footer text-center">
            <a href="<?= base_url('admin/precision') ?>" class="btn btn-secondary">Back to List</a>
            <button type="submit" class="btn btn-warning">Update Tab</button>
        </div>
    </div>
</form>

<!-- Points Management Section -->
<div class="card mt-4">
    <div class="card-header bg-info text-white">
        <h5 class="mb-0">Manage Points for
            <?= htmlspecialchars($tab['tab_name']) ?>
        </h5>
    </div>
    <div class="card-body">
        <a href="<?= base_url('admin/precision/add-point/' . $tab['id']) ?>" class="btn btn-primary mb-3">
            <i class="fa fa-plus"></i> Add New Point
        </a>

        <div class="table-responsive">
            <!-- In edit_tab.php - Points Table -->
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Image</th>
                        <th>Point Text</th>
                        <th>Order</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $j = 1;
                    foreach ($tab['points'] as $point): ?>
                        <tr>
                            <td><?= $j++ ?></td>
                            <td>
                                <?php if (!empty($point['image']) && file_exists('uploads/precision/points/' . $point['image'])): ?>
                                    <img src="<?= base_url('uploads/precision/points/' . $point['image']) ?>" height="30">
                                <?php else: ?>
                                    <i class="fa fa-check-circle"></i>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($point['point_text']) ?>
            </div>
            <td><?= $point['order'] ?>
        </div>
        <td>
            <a href="<?= base_url('admin/precision/edit-point/' . $point['id']) ?>" class="btn btn-sm btn-warning">Edit</a>
            <a href="<?= base_url('admin/precision/delete-point/' . $point['id']) ?>" class="btn btn-sm btn-danger"
                onclick="return confirm('Delete?')">Delete</a>
    </div>
    </div>
<?php endforeach; ?>
</tbody>
</table>
</div>
</div>
</div>

<?= view('admin/common/form-footer') ?>