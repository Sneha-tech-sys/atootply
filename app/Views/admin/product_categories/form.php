<?= view('admin/common/form-header', ['title' => $title]) ?>

<form method="post" action="<?= base_url('admin/product-categories/save') ?>" id="categoryForm">
    <input type="hidden" name="id" value="<?= $row['id'] ?? '' ?>">

    <div class="row">
        <div class="col-md-8">
            <div class="mb-3">
                <label>Category Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($row['name'] ?? '') ?>"
                    id="categoryName" required>
                <small class="text-muted">Example: Plywood, Laminates, Veneers, etc.</small>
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
        <div class="col-md-8">
            <div class="mb-3">
                <label>Slug (URL) <span class="text-danger">*</span></label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">
                            <?= base_url() ?>product/category/
                        </span>
                    </div>
                    <input type="text" class="form-control" name="slug" value="<?= $row['slug'] ?? '' ?>" id="slug"
                        required>
                    <div class="input-group-append">
                        <button type="button" class="btn btn-secondary" id="generateSlugBtn">
                            <i class="fa fa-sync"></i> Generate
                        </button>
                    </div>
                </div>
                <small class="text-muted">Auto-generated from name. Only lowercase letters, numbers, and
                    hyphens.</small>
                <div id="slugError" class="invalid-feedback"></div>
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

    <!-- Preview Card -->
    <div class="card mb-3">
        <div class="card-header bg-light">
            <strong>Preview</strong>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <strong>Category Name:</strong>
                    <div id="previewName" class="mt-1 p-2 bg-light rounded">
                        <?= htmlspecialchars($row['name'] ?? 'Category Name Will Appear Here') ?>
                    </div>
                </div>
                <div class="col-md-6">
                    <strong>URL:</strong>
                    <div id="previewUrl" class="mt-1 p-2 bg-light rounded">
                        <code><?= base_url() ?>product/category/<?= $row['slug'] ?? 'category-slug' ?></code>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center">
        <button type="submit" class="btn btn-success btn-lg">
            <i class="fa fa-save"></i>
            <?= isset($row['id']) ? 'Update Category' : 'Save Category' ?>
        </button>
        <a href="<?= base_url('admin/product-categories') ?>" class="btn btn-secondary btn-lg">
            <i class="fa fa-times"></i> Cancel
        </a>
    </div>
</form>

<script>
    $(document).ready(function () {
        let originalSlug = $('#slug').val();

        // Generate slug from name
        function generateSlug() {
            let name = $('#categoryName').val();
            if (name) {
                $.ajax({
                    url: '<?= base_url("admin/product-categories/generateSlugAjax") ?>',
                    type: 'POST',
                    data: { name: name },
                    dataType: 'json',
                    success: function (response) {
                        $('#slug').val(response.slug);
                        checkSlugAvailability(response.slug);
                        updatePreview();
                    }
                });
            }
        }

        // Check slug availability
        function checkSlugAvailability(slug) {
            let id = $('input[name="id"]').val();

            $.ajax({
                url: '<?= base_url("admin/product-categories/checkSlug") ?>',
                type: 'POST',
                data: { slug: slug, id: id },
                dataType: 'json',
                success: function (response) {
                    if (!response.available) {
                        $('#slug').addClass('is-invalid');
                        $('#slugError').text('This slug is already taken. Please use a different one.');
                    } else {
                        $('#slug').removeClass('is-invalid');
                        $('#slugError').text('');
                    }
                }
            });
        }

        // Update preview
        function updatePreview() {
            let name = $('#categoryName').val();
            let slug = $('#slug').val();

            if (name) {
                $('#previewName').html(escapeHtml(name));
            } else {
                $('#previewName').html('<span class="text-muted">Category Name Will Appear Here</span>');
            }

            if (slug) {
                $('#previewUrl').html('<code><?= base_url() ?>product/category/' + escapeHtml(slug) + '</code>');
            } else {
                $('#previewUrl').html('<code><?= base_url() ?>product/category/category-slug</code>');
            }
        }

        // Escape HTML for preview
        function escapeHtml(text) {
            if (!text) return text;
            return text
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#39;");
        }

        // Events
        $('#categoryName').on('keyup', function () {
            generateSlug();
        });

        $('#generateSlugBtn').on('click', function () {
            generateSlug();
        });

        $('#slug').on('keyup', function () {
            let slug = $(this).val();
            let validSlug = slug.toLowerCase().replace(/[^a-z0-9-]/g, '-').replace(/-+/g, '-');
            $(this).val(validSlug);
            checkSlugAvailability(validSlug);
            updatePreview();
        });

        // Form validation before submit
        $('#categoryForm').on('submit', function (e) {
            let slug = $('#slug').val();
            if (slug && $('#slug').hasClass('is-invalid')) {
                e.preventDefault();
                toastr.error('Please fix slug errors before submitting');
            }
        });

        // Initial preview
        updatePreview();
    });
</script>

<?= view('admin/common/form-footer') ?>