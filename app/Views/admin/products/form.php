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
                            <option value="1" <?= isset($row['status']) && $row['status'] == 1 ? 'selected' : '' ?>>Active</option>
                            <option value="0" <?= isset($row['status']) && $row['status'] == 0 ? 'selected' : '' ?>>Inactive</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label>Brief Description</label>
                <textarea class="form-control" name="brief" rows="3"><?= htmlspecialchars($row['brief'] ?? '') ?></textarea>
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
            <h5 class="mb-0">Key Points / Bullet Features</h5>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label>Points (one per line)</label>
                <textarea class="form-control" name="points" rows="4"
                    placeholder="Eco-friendly material&#10;100% waterproof&#10;5 year warranty"><?= isset($row['points']) && is_array($row['points']) ? implode("\n", $row['points']) : '' ?></textarea>
                <small class="text-muted">Each line will become a bullet point under the product description</small>
            </div>
        </div>
    </div>

    <!-- SECTION A: HERO SECTION RIGHT COLUMN (Icon Boxes & Available In) -->
    <div class="card mb-4">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0"><i class="fa fa-th-large me-2"></i> Hero Section: Icon Boxes & Available In</h5>
        </div>
        <div class="card-body">
            <h6 class="fw-bold mb-3">1. Icon Boxes (Right Column Badges)</h6>
            <div id="heroIconsContainer">
                <?php
                $heroIcons = $row['hero_icons'] ?? [];
                if (empty($heroIcons)) {
                    $heroIcons = [
                        ['title' => 'Trusted Quality', 'icon' => 'shield-check'],
                        ['title' => 'Hardwood Core', 'icon' => 'tree'],
                        ['title' => 'Termite Resistant', 'icon' => 'bug-slash']
                    ];
                }
                foreach ($heroIcons as $hIndex => $hIcon):
                ?>
                    <div class="row g-2 mb-2 hero-icon-row align-items-center">
                        <div class="col-md-5">
                            <label class="small text-muted">Box Title</label>
                            <input type="text" class="form-control" name="hero_icons[<?= $hIndex ?>][title]"
                                value="<?= htmlspecialchars($hIcon['title'] ?? '') ?>" placeholder="e.g. Trusted Quality" required>
                        </div>
                        <div class="col-md-5">
                            <label class="small text-muted">Icon (shield-check, tree, bug-slash or bi icon)</label>
                            <input type="text" class="form-control" name="hero_icons[<?= $hIndex ?>][icon]"
                                value="<?= htmlspecialchars($hIcon['icon'] ?? 'shield-check') ?>" placeholder="e.g. shield-check">
                        </div>
                        <div class="col-md-2 text-end pt-3">
                            <button type="button" class="btn btn-sm btn-danger remove-hero-icon-btn">
                                <i class="fa fa-trash"></i> Remove
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <button type="button" class="btn btn-sm btn-outline-info mt-2" id="addHeroIconBtn">
                <i class="fa fa-plus"></i> Add Icon Box
            </button>

            <hr class="my-4">

            <h6 class="fw-bold mb-2">2. Available In (Sizes / Thickness)</h6>
            <div class="mb-2">
                <label>Available Items (comma-separated)</label>
                <input type="text" class="form-control" name="available_in"
                    value="<?= isset($row['available_in']) && is_array($row['available_in']) ? implode(', ', $row['available_in']) : '6mm, 12mm, 18mm' ?>"
                    placeholder="e.g. 6mm, 12mm, 18mm, 25mm">
                <small class="text-muted">Separate thickness or options with commas (e.g. 6mm, 12mm, 18mm)</small>
            </div>
        </div>
    </div>

    <!-- Images Section -->
    <div class="card mb-4">
        <div class="card-header bg-secondary text-white">
            <h5 class="mb-0">Product Images (Gallery)</h5>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label>Upload New Images</label>
                <input type="file" class="form-control" name="images[]" multiple accept="image/jpeg,image/png,image/webp">
                <small class="text-muted">Allowed formats: JPG, JPEG, PNG, WEBP only. You can select multiple images.</small>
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
                        <input type="file" class="form-control" name="wood_img" accept="image/jpeg,image/png,image/webp">
                        <small class="text-muted">Allowed formats: JPG, JPEG, PNG, WEBP. Recommended size: 400x400px</small>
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

    <!-- SECTION B: SPECIFICATION SECTION (Dynamic) -->
    <?php
    $specData = $row['specifications_data'] ?? [];
    $specItems = $specData['items'] ?? [];
    ?>
    <div class="card mb-4">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0"><i class="fa fa-list-alt me-2"></i> Specification Section</h5>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <label>Section Title</label>
                    <input type="text" class="form-control" name="spec_title"
                        value="<?= htmlspecialchars($specData['title'] ?? 'SPECIFICATIONS') ?>">
                </div>
                <div class="col-md-6">
                    <label>Section Subtitle</label>
                    <input type="text" class="form-control" name="spec_subtitle"
                        value="<?= htmlspecialchars($specData['subtitle'] ?? '') ?>">
                </div>
            </div>

            <label class="fw-bold mb-2">Specification Items</label>
            <div id="specItemsContainer">
                <?php foreach ($specItems as $sIdx => $sItem): ?>
                    <div class="row g-2 mb-2 spec-row align-items-center">
                        <div class="col-md-4">
                            <input type="text" class="form-control" name="spec_items[<?= $sIdx ?>][label]"
                                value="<?= htmlspecialchars($sItem['label'] ?? '') ?>" placeholder="Label (e.g. GRADE:)" required>
                        </div>
                        <div class="col-md-7">
                            <input type="text" class="form-control" name="spec_items[<?= $sIdx ?>][value]"
                                value="<?= htmlspecialchars($sItem['value'] ?? '') ?>" placeholder="Value (e.g. BWP Grade, Marine Grade (IS:710))" required>
                        </div>
                        <div class="col-md-1 text-end">
                            <button type="button" class="btn btn-sm btn-danger remove-spec-btn">
                                <i class="fa fa-trash"></i>
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <button type="button" class="btn btn-sm btn-outline-dark mt-2" id="addSpecItemBtn">
                <i class="fa fa-plus"></i> Add Specification Item
            </button>
        </div>
    </div>

    <!-- SECTION C: USPS AND FEATURES SECTION (Dynamic) -->
    <?php
    $uspData = $row['usp_features'] ?? [];
    $uspItems = $uspData['items'] ?? [];
    ?>
    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0"><i class="fa fa-star me-2"></i> USPs and Features Section</h5>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <label>Section Title</label>
                    <input type="text" class="form-control" name="usp_title"
                        value="<?= htmlspecialchars($uspData['title'] ?? 'USPs and Features') ?>">
                </div>
                <div class="col-md-6">
                    <label>Section Subtitle</label>
                    <input type="text" class="form-control" name="usp_subtitle"
                        value="<?= htmlspecialchars($uspData['subtitle'] ?? '') ?>">
                </div>
            </div>

            <div class="mb-3">
                <label>Feature Items (one per line)</label>
                <textarea class="form-control" name="usp_items" rows="8"
                    placeholder="EBWP grade for reliable moisture resistance&#10;100% hardwood core for consistent strength"><?= is_array($uspItems) ? implode("\n", $uspItems) : '' ?></textarea>
                <small class="text-muted">Each line will become a bullet feature in the USPs section</small>
            </div>
        </div>
    </div>

    <!-- SECTION D: APPLICATIONS SECTION (Dynamic) -->
    <?php
    $appData = $row['applications'] ?? [];
    $appItems = $appData['items'] ?? [];
    ?>
    <div class="card mb-4">
        <div class="card-header bg-warning">
            <h5 class="mb-0"><i class="fa fa-building me-2"></i> Applications Section</h5>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <label>Section Title</label>
                    <input type="text" class="form-control" name="app_title"
                        value="<?= htmlspecialchars($appData['title'] ?? 'Applications') ?>">
                </div>
                <div class="col-md-6">
                    <label>Section Subtitle</label>
                    <input type="text" class="form-control" name="app_subtitle"
                        value="<?= htmlspecialchars($appData['subtitle'] ?? '') ?>">
                </div>
            </div>

            <label class="fw-bold mb-2">Application Cards</label>
            <div id="appItemsContainer">
                <?php foreach ($appItems as $aIdx => $aItem): ?>
                    <div class="row g-2 mb-2 app-row align-items-center">
                        <div class="col-md-5">
                            <input type="text" class="form-control" name="app_items[<?= $aIdx ?>][title]"
                                value="<?= htmlspecialchars($aItem['title'] ?? '') ?>" placeholder="Application Title (e.g. Furniture Manufacturing)" required>
                        </div>
                        <div class="col-md-5">
                            <input type="text" class="form-control" name="app_items[<?= $aIdx ?>][icon]"
                                value="<?= htmlspecialchars($aItem['icon'] ?? 'bi-house-door') ?>" placeholder="Bootstrap Icon class (e.g. bi-house-door)">
                        </div>
                        <div class="col-md-2 text-end">
                            <button type="button" class="btn btn-sm btn-danger remove-app-btn">
                                <i class="fa fa-trash"></i> Remove
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <button type="button" class="btn btn-sm btn-outline-warning text-dark mt-2" id="addAppItemBtn">
                <i class="fa fa-plus"></i> Add Application Card
            </button>
        </div>
    </div>

    <!-- SECTION E: WHY PLYWOOD IS BETTER THAN MDF & HDHMR (Comparison Table) -->
    <?php
    $compData = $row['comparison_data'] ?? [];
    $compRows = $compData['rows'] ?? [];
    ?>
    <div class="card mb-4">
        <div class="card-header bg-danger text-white">
            <h5 class="mb-0"><i class="fa fa-balance-scale me-2"></i> Why Plywood is Better than MDF & HDHMR (Comparison Table)</h5>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <label>Section Title</label>
                    <input type="text" class="form-control" name="comp_title"
                        value="<?= htmlspecialchars($compData['title'] ?? 'Why Plywood is Better than MDF & HDHMR') ?>">
                </div>
                <div class="col-md-6">
                    <label>Section Subtitle</label>
                    <input type="text" class="form-control" name="comp_subtitle"
                        value="<?= htmlspecialchars($compData['subtitle'] ?? '') ?>">
                </div>
            </div>

            <label class="fw-bold mb-2">Comparison Rows</label>
            <div class="table-responsive">
                <table class="table table-bordered align-middle" id="compTable">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 25%;">Feature</th>
                            <th style="width: 30%;">Plywood</th>
                            <th style="width: 20%;">MDF</th>
                            <th style="width: 20%;">HDHMR</th>
                            <th style="width: 5%;"></th>
                        </tr>
                    </thead>
                    <tbody id="compRowsContainer">
                        <?php foreach ($compRows as $cIdx => $cRow): ?>
                            <tr class="comp-row">
                                <td>
                                    <input type="text" class="form-control form-control-sm" name="comp_rows[<?= $cIdx ?>][feature]"
                                        value="<?= htmlspecialchars($cRow['feature'] ?? '') ?>" placeholder="Feature name" required>
                                </td>
                                <td>
                                    <input type="text" class="form-control form-control-sm" name="comp_rows[<?= $cIdx ?>][plywood]"
                                        value="<?= htmlspecialchars($cRow['plywood'] ?? '') ?>" placeholder="Plywood value">
                                </td>
                                <td>
                                    <input type="text" class="form-control form-control-sm" name="comp_rows[<?= $cIdx ?>][mdf]"
                                        value="<?= htmlspecialchars($cRow['mdf'] ?? '') ?>" placeholder="MDF value">
                                </td>
                                <td>
                                    <input type="text" class="form-control form-control-sm" name="comp_rows[<?= $cIdx ?>][hdhmr]"
                                        value="<?= htmlspecialchars($cRow['hdhmr'] ?? '') ?>" placeholder="HDHMR value">
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-danger remove-comp-btn">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <button type="button" class="btn btn-sm btn-outline-danger mt-2" id="addCompRowBtn">
                <i class="fa fa-plus"></i> Add Comparison Row
            </button>
        </div>
    </div>

    <!-- Descriptions & Specifications HTML (Optional) -->
    <div class="card mb-4">
        <div class="card-header bg-secondary text-white">
            <h5 class="mb-0">Extra Custom HTML Content (Optional)</h5>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label>Additional Specifications Tab Content (Optional HTML)</label>
                <textarea class="form-control" id="specifications" name="specifications"
                    rows="5"><?= $row['specifications'] ?? '' ?></textarea>
            </div>
        </div>
    </div>

    <!-- FAQs Section -->
    <div class="card mb-4">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">FAQs Section Headers</h5>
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
            <i class="fa fa-save"></i> <?= isset($row['id']) && $row['id'] ? 'Update Product' : 'Save Product' ?>
        </button>
        <a href="<?= base_url('admin/products') ?>" class="btn btn-secondary btn-lg">Cancel</a>
    </div>
</form>

<?= view('admin/common/form-footer') ?>

<script src="https://cdn.ckeditor.com/ckeditor5/38.0.1/classic/ckeditor.js"></script>
<script>
    // 1. Event Delegation for All Dynamic Repeaters (Vanilla JS - 100% reliable)
    document.addEventListener('click', function (e) {
        // --- 1. Hero Icons Repeater ---
        const addHeroBtn = e.target.closest('#addHeroIconBtn');
        if (addHeroBtn) {
            e.preventDefault();
            const container = document.getElementById('heroIconsContainer');
            const idx = Date.now();
            const html = `
                <div class="row g-2 mb-2 hero-icon-row align-items-center">
                    <div class="col-md-5">
                        <label class="small text-muted">Box Title</label>
                        <input type="text" class="form-control" name="hero_icons[${idx}][title]" placeholder="e.g. Trusted Quality" required>
                    </div>
                    <div class="col-md-5">
                        <label class="small text-muted">Icon</label>
                        <input type="text" class="form-control" name="hero_icons[${idx}][icon]" value="shield-check" placeholder="e.g. shield-check">
                    </div>
                    <div class="col-md-2 text-end pt-3">
                        <button type="button" class="btn btn-sm btn-danger remove-hero-icon-btn">
                            <i class="fa fa-trash"></i> Remove
                        </button>
                    </div>
                </div>`;
            container.insertAdjacentHTML('beforeend', html);
            return;
        }

        const removeHeroBtn = e.target.closest('.remove-hero-icon-btn');
        if (removeHeroBtn) {
            e.preventDefault();
            const row = removeHeroBtn.closest('.hero-icon-row');
            if (row) row.remove();
            return;
        }

        // --- 2. Specifications Items Repeater ---
        const addSpecBtn = e.target.closest('#addSpecItemBtn');
        if (addSpecBtn) {
            e.preventDefault();
            const container = document.getElementById('specItemsContainer');
            const idx = Date.now();
            const html = `
                <div class="row g-2 mb-2 spec-row align-items-center">
                    <div class="col-md-4">
                        <input type="text" class="form-control" name="spec_items[${idx}][label]" placeholder="Label (e.g. GRADE:)" required>
                    </div>
                    <div class="col-md-7">
                        <input type="text" class="form-control" name="spec_items[${idx}][value]" placeholder="Value (e.g. BWP Grade)" required>
                    </div>
                    <div class="col-md-1 text-end">
                        <button type="button" class="btn btn-sm btn-danger remove-spec-btn" title="Remove this row">
                            <i class="fa fa-trash"></i>
                        </button>
                    </div>
                </div>`;
            container.insertAdjacentHTML('beforeend', html);
            return;
        }

        const removeSpecBtn = e.target.closest('.remove-spec-btn');
        if (removeSpecBtn) {
            e.preventDefault();
            const row = removeSpecBtn.closest('.spec-row');
            if (row) row.remove();
            return;
        }

        // --- 3. Applications Cards Repeater ---
        const addAppBtn = e.target.closest('#addAppItemBtn');
        if (addAppBtn) {
            e.preventDefault();
            const container = document.getElementById('appItemsContainer');
            const idx = Date.now();
            const html = `
                <div class="row g-2 mb-2 app-row align-items-center">
                    <div class="col-md-5">
                        <input type="text" class="form-control" name="app_items[${idx}][title]" placeholder="Application Title" required>
                    </div>
                    <div class="col-md-5">
                        <input type="text" class="form-control" name="app_items[${idx}][icon]" value="bi-house-door" placeholder="Bootstrap Icon class">
                    </div>
                    <div class="col-md-2 text-end">
                        <button type="button" class="btn btn-sm btn-danger remove-app-btn" title="Remove this application">
                            <i class="fa fa-trash"></i> Remove
                        </button>
                    </div>
                </div>`;
            container.insertAdjacentHTML('beforeend', html);
            return;
        }

        const removeAppBtn = e.target.closest('.remove-app-btn');
        if (removeAppBtn) {
            e.preventDefault();
            const row = removeAppBtn.closest('.app-row');
            if (row) row.remove();
            return;
        }

        // --- 4. Comparison Rows Repeater ---
        const addCompBtn = e.target.closest('#addCompRowBtn');
        if (addCompBtn) {
            e.preventDefault();
            const container = document.getElementById('compRowsContainer');
            const idx = Date.now();
            const html = `
                <tr class="comp-row">
                    <td>
                        <input type="text" class="form-control form-control-sm" name="comp_rows[${idx}][feature]" placeholder="Feature name" required>
                    </td>
                    <td>
                        <input type="text" class="form-control form-control-sm" name="comp_rows[${idx}][plywood]" placeholder="Plywood value">
                    </td>
                    <td>
                        <input type="text" class="form-control form-control-sm" name="comp_rows[${idx}][mdf]" placeholder="MDF value">
                    </td>
                    <td>
                        <input type="text" class="form-control form-control-sm" name="comp_rows[${idx}][hdhmr]" placeholder="HDHMR value">
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-danger remove-comp-btn" title="Remove row">
                            <i class="fa fa-trash"></i>
                        </button>
                    </td>
                </tr>`;
            container.insertAdjacentHTML('beforeend', html);
            return;
        }

        const removeCompBtn = e.target.closest('.remove-comp-btn');
        if (removeCompBtn) {
            e.preventDefault();
            const row = removeCompBtn.closest('.comp-row');
            if (row) row.remove();
            return;
        }
    });

    // 2. jQuery-dependent initializations (after footer bundle has loaded)
    $(document).ready(function() {
        // CKEditor
        const secureEditorConfig = {
            toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', 'insertTable', 'undo', 'redo']
        };
        if (document.querySelector('#specifications')) {
            ClassicEditor.create(document.querySelector('#specifications'), secureEditorConfig).catch(error => console.error(error));
        }

        // Select2
        if ($.fn.select2) {
            $('.select2').select2();
        }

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

        // Character Counts
        $('input[name="meta_title"]').on('keyup', function () {
            $('#metaTitleCount').html($(this).val().length + '/60 characters');
        });
        $('textarea[name="meta_desc"]').on('keyup', function () {
            $('#metaDescCount').html($(this).val().length + '/160 characters');
        });
    });
</script>