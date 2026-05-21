<?= view('admin/common/form-header', ['title' => $title]) ?>

<form method="post" action="<?= base_url('admin/blog-categories/save') ?>" id="categoryForm">
    <input type="hidden" name="id" value="<?= $row['id'] ?? '' ?>">

    <div class="row">
        <div class="col-md-8">
            <div class="mb-3">
                <label>Category Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="name" id="categoryName"
                    value="<?= htmlspecialchars($row['name'] ?? '') ?>" required>
                <small class="text-muted">Example: News, Updates, Guides, Tips & Tricks, etc.</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="mb-3">
                <label>Order</label>
                <input type="number" class="form-control" name="order" value="<?= $row['order'] ?? 0 ?>">
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="mb-3">
                <label>Slug (URL)</label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">
                            <?= base_url() ?>blog/category/
                        </span>
                    </div>
                    <input type="text" class="form-control" name="slug" id="slug" value="<?= $row['slug'] ?? '' ?>"
                        required>
                    <div class="input-group-append">
                        <button type="button" class="btn btn-secondary" id="generateSlugBtn">
                            <i class="fa fa-sync"></i> Generate
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="1" <?= isset($row['status']) && $row['status'] == 1 ? 'selected' : '' ?>>Active</option>
                    <option value="0" <?= isset($row['status']) && $row['status'] == 0 ? 'selected' : '' ?>>Inactive
                    </option>
                </select>
            </div>
        </div>
    </div>

    <div class="text-center">
        <button type="submit" class="btn btn-success btn-lg">
            <i class="fa fa-save"></i>
            <?= isset($row['id']) ? 'Update Category' : 'Save Category' ?>
        </button>
        <a href="<?= base_url('admin/blog-categories') ?>" class="btn btn-secondary btn-lg">Cancel</a>
    </div>
</form>

<script>
    $('#categoryName').on('keyup', function () {
        let name = $(this).val();
        let slug = name.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
        $('#slug').val(slug);
    });

    $('#generateSlugBtn').on('click', function () {
        let name = $('#categoryName').val();
        if (name) {
            $.ajax({
                url: '<?= base_url("admin/blog-categories/generateSlug") ?>',
                type: 'POST',
                data: { name: name },
                dataType: 'json',
                success: function (response) {
                    $('#slug').val(response.slug);
                }
            });
        }
    });
</script>

<?= view('admin/common/form-footer') ?>