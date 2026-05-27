<?= view('admin/common/form-header', ['title' => $title]) ?>

<form action="<?= base_url('admin/precision/save-tab') ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <input type="hidden" name="section_id" value="<?= $section['id'] ?>">

    <div class="card">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">Add New Tab</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="mb-3">
                        <label>Section Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="section_title" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Tab Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="tab_name" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Order</label>
                        <input type="number" class="form-control" name="order" value="0">
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label>Description</label>
                <textarea class="form-control" name="description" rows="5"
                    placeholder="Enter description here..."></textarea>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Button Text</label>
                        <input type="text" class="form-control" name="button_text" value="Explore More">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Button Link</label>
                        <input type="text" class="form-control" name="button_link" value="#">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label>Tab Image</label>
                        <input type="file" class="form-control" name="image" accept="image/*">
                        <small class="text-muted">Recommended size: 800x600px</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label>Image Alt Text</label>
                        <input type="text" class="form-control" name="image_alt"
                            placeholder="Image description for SEO">
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </div>
        </div>
        <div class="card-footer text-center">
            <a href="<?= base_url('admin/precision') ?>" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-success">Save Tab</button>
        </div>
    </div>
</form>

<?= view('admin/common/form-footer') ?>