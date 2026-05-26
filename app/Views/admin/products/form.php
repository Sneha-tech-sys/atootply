<?= view('admin/common/form-header', ['title' => $title]) ?>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<form method="post" action="<?= base_url('admin/products/save') ?>" enctype="multipart/form-data" id="productForm">
    <input type="hidden" name="id" value="<?= $row['id'] ?? '' ?>">

    <!-- Basic Information -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Basic Information</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Category <span class="text-danger">*</span></label>
                        <select name="cat_id" class="form-control select2" required>
                            <option value="">-- Select Category --</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= isset($row['cat_id']) && $row['cat_id'] == $cat['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['name']) ?>
                                </option>
                            <?php endforeach; ?>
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

            <div class="mb-3">
                <label>Product Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="name" id="productName"
                    value="<?= htmlspecialchars($row['name'] ?? '') ?>" required>
            </div>

            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label>Slug (URL)</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><?= base_url() ?>product/</span>
                            </div>
                            <input type="text" class="form-control" name="slug" id="slug"
                                value="<?= $row['slug'] ?? '' ?>" required>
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
                            <option value="1" <?= isset($row['status']) && $row['status'] == 1 ? 'selected' : '' ?>>Active
                            </option>
                            <option value="0" <?= isset($row['status']) && $row['status'] == 0 ? 'selected' : '' ?>>
                                Inactive</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label>Brief Description</label>
                <textarea class="form-control" name="brief"
                    rows="3"><?= htmlspecialchars($row['brief'] ?? '') ?></textarea>
            </div>

            <div class="mb-3">
                <label>Tags (comma separated)</label>
                <input type="text" class="form-control" name="tags"
                    value="<?= isset($row['tags']) && is_array($row['tags']) ? implode(', ', $row['tags']) : '' ?>"
                    placeholder="e.g., Plywood, Waterproof, Premium">
                <small class="text-muted">Separate tags with commas</small>
            </div>
        </div>
    </div>

    <!-- Points Section -->
    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">Key Points / Features</h5>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label>Points (one per line)</label>
                <textarea class="form-control" name="points" rows="6"
                    placeholder="Eco-friendly material&#10;100% waterproof&#10;5 year warranty"><?= isset($row['points']) && is_array($row['points']) ? implode("\n", $row['points']) : '' ?></textarea>
                <small class="text-muted">Each line will become a bullet point</small>
            </div>
        </div>
    </div>

    <!-- Images Section -->
    <div class="card mb-4">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0">Product Images</h5>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label>Upload New Images</label>
                <input type="file" class="form-control" name="images[]" multiple accept="image/*">
                <small class="text-muted">You can select multiple images at once</small>
            </div>

            <?php if (isset($row['images']) && is_array($row['images']) && !empty($row['images'])): ?>
                <div class="mt-3">
                    <label>Existing Images (Check to delete)</label>
                    <div class="row">
                        <?php foreach ($row['images'] as $index => $img): ?>
                            <div class="col-md-3 mb-2">
                                <div class="card">
                                    <img src="<?= base_url('uploads/products/' . $img) ?>" class="card-img-top"
                                        style="height:150px;object-fit:cover;">
                                    <div class="card-body p-2 text-center">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="delete_images[]"
                                                value="<?= $img ?>" id="delete_<?= $index ?>">
                                            <label class="form-check-label text-danger" for="delete_<?= $index ?>">
                                                Delete this image
                                            </label>
                                        </div>
                                        <input type="hidden" name="existing_images[]" value="<?= $img ?>">
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Wood Image Section -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Wood Image (Feature Image)</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Upload Wood Image</label>
                        <input type="file" class="form-control" name="wood_img" accept="image/*">
                        <small class="text-muted">This image will be used as feature image for the product. Recommended
                            size: 400x400px</small>
                    </div>
                </div>
                <div class="col-md-6">
                    <?php if (!empty($row['wood_img']) && file_exists(FCPATH . 'uploads/products/' . $row['wood_img'])): ?>
                        <div class="card">
                            <img src="<?= base_url('uploads/products/' . $row['wood_img']) ?>" class="card-img-top"
                                style="height:150px;object-fit:cover;">
                            <div class="card-body p-2 text-center">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="delete_wood_img" value="1"
                                        id="delete_wood_img">
                                    <label class="form-check-label text-danger" for="delete_wood_img">
                                        Delete this wood image
                                    </label>
                                </div>
                                <input type="hidden" name="old_wood_img" value="<?= $row['wood_img'] ?>">
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Descriptions & Specifications -->
    <div class="card mb-4">
        <div class="card-header bg-warning">
            <h5 class="mb-0">Detailed Content</h5>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label>Full Description</label>
                <textarea class="form-control" id="descriptions" name="descriptions"
                    rows="10"><?= $row['descriptions'] ?? '' ?></textarea>
            </div>

            <div class="mb-3">
                <label>Specifications</label>
                <textarea class="form-control" id="specifications" name="specifications"
                    rows="8"><?= $row['specifications'] ?? '' ?></textarea>
            </div>
        </div>
    </div>

    <!-- FAQs Section -->
    <div class="card mb-4">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">FAQs Section</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>FAQs Title</label>
                        <input type="text" class="form-control" name="faqs_title"
                            value="<?= htmlspecialchars($row['faqs_title'] ?? '') ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>FAQs Brief</label>
                        <input type="text" class="form-control" name="faqs_brief"
                            value="<?= htmlspecialchars($row['faqs_brief'] ?? '') ?>">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Product FAQs -->
    <div class="card mb-4">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Product FAQs</h5>
        </div>
        <div class="card-body">
            <div class="alert alert-info">
                <i class="fa fa-info-circle"></i>
                You can manage FAQs for this product from the
                <a href="<?= base_url('admin/product-faqs') ?>" target="_blank">FAQs Manager</a>
            </div>
            <div id="productFaqsList">
                <div class="text-center text-muted" id="faqLoading">
                    <i class="fa fa-spinner fa-spin"></i> Loading FAQs...
                </div>
            </div>
            <div class="mt-3">
                <a href="<?= base_url('admin/product-faqs/form') ?>" class="btn btn-sm btn-primary" target="_blank">
                    <i class="fa fa-plus"></i> Add New FAQ for This Product
                </a>
            </div>
        </div>
    </div>

    <!-- SEO Section -->
    <div class="card mb-4">
        <div class="card-header bg-secondary text-white">
            <h5 class="mb-0">SEO Settings</h5>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label>Meta Title</label>
                <input type="text" class="form-control" name="meta_title"
                    value="<?= htmlspecialchars($row['meta_title'] ?? '') ?>">
                <small class="text-muted">Recommended: 50-60 characters</small>
                <div id="metaTitleCount" class="small"></div>
            </div>

            <div class="mb-3">
                <label>Meta Description</label>
                <textarea class="form-control" name="meta_desc"
                    rows="3"><?= htmlspecialchars($row['meta_desc'] ?? '') ?></textarea>
                <small class="text-muted">Recommended: 150-160 characters</small>
                <div id="metaDescCount" class="small"></div>
            </div>
        </div>
    </div>

    <div class="text-center mb-4">
        <button type="submit" class="btn btn-success btn-lg">
            <i class="fa fa-save"></i> <?= isset($row['id']) ? 'Update Product' : 'Save Product' ?>
        </button>
        <a href="<?= base_url('admin/products') ?>" class="btn btn-secondary btn-lg">Cancel</a>
    </div>
</form>

<script src="https://cdn.ckeditor.com/ckeditor5/38.0.1/classic/ckeditor.js"></script>
<script>
    // CKEditor
    ClassicEditor.create(document.querySelector('#descriptions')).catch(error => console.error(error));
    ClassicEditor.create(document.querySelector('#specifications')).catch(error => console.error(error));

    // Select2
    $('.select2').select2();

    // Generate Slug
    $('#generateSlugBtn').on('click', function () {
        let name = $('#productName').val();
        if (name) {
            $.ajax({
                url: '<?= base_url("admin/products/generateSlug") ?>',
                type: 'POST',
                data: { name: name },
                dataType: 'json',
                success: function (response) {
                    $('#slug').val(response.slug);
                }
            });
        }
    });

    $('#productName').on('keyup', function () {
        let name = $(this).val();
        let slug = name.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
        $('#slug').val(slug);
    });

    // Meta character count
    $('input[name="meta_title"]').on('keyup', function () {
        let count = $(this).val().length;
        $('#metaTitleCount').html(count + '/60 characters');
    });

    $('textarea[name="meta_desc"]').on('keyup', function () {
        let count = $(this).val().length;
        $('#metaDescCount').html(count + '/160 characters');
    });

    // Load FAQs for this product
    function loadProductFaqs() {
        let productId = <?= $row['id'] ?? 0 ?>;
        if (productId) {
            $.ajax({
                url: '<?= base_url("admin/product-faqs/getProductFaqs") ?>',
                type: 'POST',
                data: { product_id: productId },
                dataType: 'json',
                success: function (response) {
                    if (response.faqs && response.faqs.length > 0) {
                        let html = '<div class="list-group">';
                        $.each(response.faqs, function (i, faq) {
                            html += '<div class="list-group-item">' +
                                '<h6 class="mb-1">' + (faq.questions || '') + '</h6>' +
                                '<p class="mb-1">' + (faq.answers || '') + '</p>' +
                                '</div>';
                        });
                        html += '</div>';
                        $('#productFaqsList').html(html);
                    } else {
                        $('#productFaqsList').html('<div class="alert alert-warning">No FAQs added for this product yet.</div>');
                    }
                },
                error: function () {
                    $('#productFaqsList').html('<div class="alert alert-danger">Error loading FAQs</div>');
                }
            });
        } else {
            $('#productFaqsList').html('<div class="alert alert-info">Save the product first, then you can add FAQs.</div>');
        }
    }

    $(document).ready(function () {
        loadProductFaqs();
    });
</script>

<?= view('admin/common/form-footer') ?>