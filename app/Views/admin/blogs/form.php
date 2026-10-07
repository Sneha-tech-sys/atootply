<?= view('admin/common/form-header', ['title' => $title]) ?>

<form method="post" action="<?= base_url('admin/blogs/save') ?>" enctype="multipart/form-data" id="blogForm">
    <input type="hidden" name="id" value="<?= $row['id'] ?? '' ?>">
    <input type="hidden" name="old_image" value="<?= $row['image'] ?? '' ?>">

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Blog Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label>Category <span class="text-danger">*</span></label>
                                <select name="cat_id" class="form-control" required>
                                    <option value="">-- Select Category --</option>
                                    <?php foreach($categories as $cat): ?>
                                        <option value="<?= $cat['id'] ?>" 
                                            <?= isset($row['cat_id']) && $row['cat_id'] == $cat['id'] ? 'selected' : '' ?>>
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
                        <label>Blog Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" id="blogName" 
                               value="<?= htmlspecialchars($row['name'] ?? '') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label>Blog Title (SEO Title)</label>
                        <input type="text" class="form-control" name="title" 
                               value="<?= htmlspecialchars($row['title'] ?? '') ?>">
                        <small class="text-muted">Optional. Will use name if empty.</small>
                    </div>

                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label>Slug (URL)</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><?= base_url() ?>blog/</span>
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
                                    <option value="1" <?= isset($row['status']) && $row['status'] == 1 ? 'selected' : '' ?>>Active</option>
                                    <option value="0" <?= isset($row['status']) && $row['status'] == 0 ? 'selected' : '' ?>>Inactive</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Brief Description <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="brief" rows="3" required><?= htmlspecialchars($row['brief'] ?? '') ?></textarea>
                        <small class="text-muted">Short summary shown in blog listings (150-200 characters recommended)</small>
                    </div>

                    <div class="mb-3">
                        <label>Full Content</label>
                        <textarea class="form-control" id="descriptions" name="descriptions" rows="15"><?= $row['descriptions'] ?? '' ?></textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Image Card -->
            <div class="card mb-4">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">Featured Image</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label>Blog Image</label>
                        <input type="file" class="form-control" name="image" accept="image/jpeg,image/png,image/webp" id="blogImage">
                        <small class="text-muted">Allowed: JPG, JPEG, PNG, WEBP only (Max: 5MB)</small>
                        <small class="text-muted d-block">Recommended size: 800x500px</small>
                        
                        <?php if (!empty($row['image'])): ?>
                            <div class="mt-3 text-center">
                                <img src="<?= base_url('uploads/blogs/' . $row['image']) ?>" 
                                     id="previewImg" class="img-fluid rounded" style="max-height: 150px;">
                                <div class="mt-2">
                                    <label class="text-danger">
                                        <input type="checkbox" name="remove_image" value="1"> Remove this image
                                    </label>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="mt-3 text-center text-muted" id="imagePreviewArea" style="display:none;">
                                <img id="previewImg" class="img-fluid rounded" style="max-height: 150px;">
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label>Alt Text (Image Description)</label>
                        <input type="text" class="form-control" name="alt" 
                               value="<?= htmlspecialchars($row['alt'] ?? '') ?>"
                               placeholder="Describe the image for SEO">
                        <small class="text-muted">Important for SEO and accessibility</small>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <!-- SEO Card -->
                <div class="card mb-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">SEO Settings</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label>Meta Title</label>
                            <input type="text" class="form-control" name="meta_title" 
                                value="<?= htmlspecialchars($row['meta_title'] ?? '') ?>">
                            <div class="small text-muted mt-1">
                                <span id="metaTitleCount">0</span>/60 characters
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label>Meta Description</label>
                            <textarea class="form-control" name="meta_descriptions" rows="3"><?= htmlspecialchars($row['meta_descriptions'] ?? '') ?></textarea>
                            <div class="small text-muted mt-1">
                                <span id="metaDescCount">0</span>/160 characters
                            </div>
                        </div>
                        
                        <div class="alert alert-secondary mt-3">
                            <i class="fa fa-info-circle"></i> 
                            <strong>SEO Preview:</strong>
                            <div class="mt-2">
                                <div class="text-primary" id="seoPreviewTitle">
                                    <?= htmlspecialchars($row['meta_title'] ?? $row['name'] ?? 'Blog Title') ?>
                                </div>
                                <div class="text-success small"><?= base_url() ?>blog/<span id="seoPreviewSlug"><?= $row['slug'] ?? 'blog-slug' ?></span></div>
                                <div class="small text-muted" id="seoPreviewDesc">
                                    <?= htmlspecialchars(substr($row['meta_descriptions'] ?? $row['brief'] ?? '', 0, 160)) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Preview Card -->
                <div class="card">
                    <div class="card-header bg-success text-black">
                        <h5 class="mb-0">Live Preview</h5>
                    </div>
                    <div class="card-body">
                        <div class="blog-preview">
                            <div id="previewImageContainer">
                                <?php if (!empty($row['image'])): ?>
                                    <img src="<?= base_url('uploads/blogs/' . $row['image']) ?>" 
                                        class="img-fluid rounded mb-2" id="livePreviewImg">
                                <?php else: ?>
                                    <div class="bg-light text-center p-3 mb-2 rounded" id="noImagePreview">
                                        <i class="fa fa-image fa-2x text-muted"></i>
                                        <p class="mb-0 small">No image selected</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <h5 id="previewName"><?= htmlspecialchars($row['name'] ?? 'Blog Name') ?></h5>
                            <div class="small text-muted mb-2">
                                <i class="fa fa-calendar"></i> <?= date('d M Y') ?>
                                <span class="mx-2">|</span>
                                <i class="fa fa-folder"></i> <span id="previewCategory"><?= isset($row['cat_id']) ? 'Category' : 'Uncategorized' ?></span>
                            </div>
                            <div class=" alert-light" id="previewBrief">
                                <?= htmlspecialchars(substr($row['brief'] ?? 'Brief description will appear here', 0, 150)) ?>...
                            </div>
                        </div>
                    </div>
                </div>
            </div>
       </div>

    <div class="text-center mb-4">
        <button type="submit" class="btn btn-success btn-lg">
            <i class="fa fa-save"></i> <?= isset($row['id']) ? 'Update Blog' : 'Save Blog' ?>
        </button>
        <a href="<?= base_url('admin/blogs') ?>" class="btn btn-secondary btn-lg">Cancel</a>
    </div>
</form>

<script src="https://cdn.ckeditor.com/ckeditor5/38.0.1/classic/ckeditor.js"></script>
<script>
// CKEditor for blog content (configured without arbitrary file upload plugins)
const secureBlogEditorConfig = {
    toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', 'insertTable', 'undo', 'redo']
};
ClassicEditor.create(document.querySelector('#descriptions'), secureBlogEditorConfig).catch(error => console.error(error));

// Image preview
$('#blogImage').on('change', function(e) {
    if(e.target.files && e.target.files[0]) {
        let reader = new FileReader();
        reader.onload = function(ev) {
            $('#imagePreviewArea').show();
            $('#previewImg').attr('src', ev.target.result);
            $('#livePreviewImg').attr('src', ev.target.result);
            $('#noImagePreview').hide();
        };
        reader.readAsDataURL(e.target.files[0]);
    }
});

// Generate Slug
$('#generateSlugBtn').on('click', function() {
    let name = $('#blogName').val();
    if(name) {
        $.ajax({
            url: '<?= base_url("admin/blogs/generateSlug") ?>',
            type: 'POST',
            data: {name: name},
            dataType: 'json',
            success: function(response) {
                $('#slug').val(response.slug);
                $('#seoPreviewSlug').text(response.slug);
            }
        });
    }
});

$('#blogName').on('keyup', function() {
    let name = $(this).val();
    let slug = name.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
    $('#slug').val(slug);
    $('#seoPreviewSlug').text(slug || 'blog-slug');
    $('#previewName').text(name || 'Blog Name');
});

$('textarea[name="brief"]').on('keyup', function() {
    let val = $(this).val();
    $('#previewBrief').text((val.substring(0, 150) || 'Brief description will appear here') + (val.length > 150 ? '...' : ''));
});

// SEO Character Count
$('input[name="meta_title"]').on('keyup', function() {
    let count = $(this).val().length;
    $('#metaTitleCount').text(count);
    $('#seoPreviewTitle').text($(this).val() || $('#blogName').val() || 'Blog Title');
    if(count > 60) {
        $(this).addClass('is-invalid');
    } else {
        $(this).removeClass('is-invalid');
    }
});

$('textarea[name="meta_descriptions"]').on('keyup', function() {
    let count = $(this).val().length;
    $('#metaDescCount').text(count);
    $('#seoPreviewDesc').text($(this).val() || $('textarea[name="brief"]').val() || '');
    if(count > 160) {
        $(this).addClass('is-invalid');
    } else {
        $(this).removeClass('is-invalid');
    }
});

// Update preview category when select changes
$('select[name="cat_id"]').on('change', function() {
    let text = $(this).find('option:selected').text();
    $('#previewCategory').text(text === '-- Select Category --' ? 'Uncategorized' : text);
});

// Remove image preview when checkbox is checked
$('input[name="remove_image"]').on('change', function() {
    if($(this).is(':checked')) {
        $('#previewImg').hide();
        $('#livePreviewImg').hide();
        $('#noImagePreview').show();
    } else {
        $('#previewImg').show();
        $('#livePreviewImg').show();
        $('#noImagePreview').hide();
    }
});

// Initial SEO counts
$('input[name="meta_title"]').trigger('keyup');
$('textarea[name="meta_descriptions"]').trigger('keyup');
</script>

<style>
.blog-preview {
    background-color: #f8f9fa;
    padding: 15px;
    border-radius: 10px;
}
#livePreviewImg {
    max-height: 120px;
    object-fit: cover;
    width: 100%;
}
</style>

<?= view('admin/common/form-footer') ?>