<?= view('admin/common/form-header', ['title' => $title]) ?>

<form method="post" action="<?= base_url('admin/aboutpage/save') ?>" enctype="multipart/form-data" id="aboutForm">
    <input type="hidden" name="old_image1" value="<?= $row['image1'] ?? '' ?>">
    <input type="hidden" name="old_image2" value="<?= $row['image2'] ?? '' ?>">
    <input type="hidden" name="old_craft_image" value="<?= $row['craft_image'] ?? '' ?>">

    <!-- Craftsmanship Section (Where Superior Craftsmanship Meets Modern Living) -->
    <div class="card mb-4 border-primary">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Superior Craftsmanship Section (Where Superior Craftsmanship Meets Modern Living)</h5>
            <button type="button" class="btn btn-sm btn-light" id="addCraftFeature">
                <i class="fa fa-plus"></i> Add Feature Box
            </button>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Section Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="craft_title"
                            value="<?= htmlspecialchars($row['craft_title'] ?? 'Where Superior Craftsmanship Meets Modern Living') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>Section Description</label>
                        <textarea class="form-control" name="craft_desc" rows="4"><?= htmlspecialchars($row['craft_desc'] ?? '') ?></textarea>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Craft Section Main Image</label>
                        <input type="file" class="form-control secure-image-input" name="craft_image" accept="image/jpeg,image/png,image/webp">
                        <small class="text-muted">Strictly Allowed: JPG, JPEG, PNG, WEBP (Max: 5MB)</small>
                        <?php if (!empty($row['craft_image'])): ?>
                            <div class="mt-2">
                                <?php
                                $cImg = $row['craft_image'];
                                $cSrc = file_exists(FCPATH . 'uploads/about/' . $cImg)
                                    ? base_url('uploads/about/' . $cImg)
                                    : base_url('assets/front/img/pages/' . $cImg);
                                ?>
                                <img src="<?= $cSrc ?>" height="90" class="img-thumbnail">
                                <small class="text-muted d-block"><?= htmlspecialchars($cImg) ?></small>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <h6 class="text-primary font-weight-bold mt-3 mb-2">Feature Boxes (Add, Edit, or Remove):</h6>
            <div id="craftFeaturesContainer">
                <?php
                $craftFeatures = $row['craft_features'] ?? [];
                if (empty($craftFeatures)) {
                    $craftFeatures = [
                        [
                            'title' => 'Innovation',
                            'subtitle' => 'Perfect Designs ke saath. Precision Finish ka waada',
                            'desc' => 'At Atoot Ply, innovation means building Ply that adapts to modern design needs...',
                            'icon' => 'assets/front/img/icons/about-cont1.svg'
                        ],
                        [
                            'title' => 'Sustainability',
                            'subtitle' => 'Nature ki suraksha guaranteed',
                            'desc' => 'We source responsibly and run production processes that minimise environmental waste...',
                            'icon' => 'assets/front/img/icons/about-cont2.svg'
                        ],
                        [
                            'title' => 'Community',
                            'subtitle' => 'Pakka Ply Pakka Parivar',
                            'desc' => 'From the skilled craftsmen on our production floor to the 100+ dealers...',
                            'icon' => 'assets/front/img/icons/about-cont3.svg'
                        ],
                        [
                            'title' => 'Certifications',
                            'subtitle' => 'Jab Baat ho Plywood ki, tab no compromise',
                            'desc' => 'ISI marked. E0 rated. Internationally compliant...',
                            'icon' => 'assets/front/img/icons/about-cont4.svg'
                        ]
                    ];
                }
                foreach ($craftFeatures as $cfIdx => $cf):
                ?>
                    <div class="card mb-3 craft-feature-row border">
                        <div class="card-header bg-light d-flex justify-content-between align-items-center py-2">
                            <strong>Feature <?= $cfIdx + 1 ?>: <?= htmlspecialchars($cf['title'] ?? 'Box') ?></strong>
                            <button type="button" class="btn btn-sm btn-danger remove-craft-feature">
                                <i class="fa fa-trash"></i> Remove
                            </button>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="mb-2">
                                        <label>Title <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="craft_feature_title[]"
                                            value="<?= htmlspecialchars($cf['title'] ?? '') ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-2">
                                        <label>Subtitle / Tagline</label>
                                        <input type="text" class="form-control" name="craft_feature_subtitle[]"
                                            value="<?= htmlspecialchars($cf['subtitle'] ?? '') ?>">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-2">
                                        <label>Icon / Image</label>
                                        <input type="hidden" name="existing_craft_feature_icon[]" value="<?= htmlspecialchars($cf['icon'] ?? '') ?>">
                                        <input type="file" class="form-control secure-image-input" name="craft_feature_icon_<?= $cfIdx ?>" accept="image/jpeg,image/png,image/webp">
                                        <small class="text-muted">JPG, PNG, WEBP</small>
                                        <?php if (!empty($cf['icon'])): ?>
                                            <div class="mt-1">
                                                <img src="<?= base_url($cf['icon']) ?>" height="30" class="img-thumbnail" onerror="this.style.display='none'">
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="col-md-12 mt-2">
                                    <label>Description</label>
                                    <textarea class="form-control" name="craft_feature_desc[]" rows="2"><?= htmlspecialchars($cf['desc'] ?? '') ?></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Welcome / Hero Section -->
    <div class="card mb-4">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Welcome Section</h5>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label>Page Title</label>
                <input type="text" class="form-control" name="title"
                    value="<?= htmlspecialchars($row['title'] ?? '') ?>">
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Description 1</label>
                        <textarea class="form-control" name="description1"
                            rows="5"><?= htmlspecialchars($row['description1'] ?? '') ?></textarea>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Image 1</label>
                        <input type="file" class="form-control secure-image-input" name="image1" accept="image/jpeg,image/png,image/webp">
                        <small class="text-muted">Strictly Allowed: JPG, JPEG, PNG, WEBP (Max: 5MB)</small>
                        <?php if (!empty($row['image1'])): ?>
                            <div class="mt-2">
                                <img src="<?= base_url('uploads/about/' . $row['image1']) ?>" height="90" class="img-thumbnail">
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Description 2</label>
                        <textarea class="form-control" name="description2"
                            rows="5"><?= htmlspecialchars($row['description2'] ?? '') ?></textarea>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Image 2</label>
                        <input type="file" class="form-control secure-image-input" name="image2" accept="image/jpeg,image/png,image/webp">
                        <small class="text-muted">Strictly Allowed: JPG, JPEG, PNG, WEBP (Max: 5MB)</small>
                        <?php if (!empty($row['image2'])): ?>
                            <div class="mt-2">
                                <img src="<?= base_url('uploads/about/' . $row['image2']) ?>" height="90" class="img-thumbnail">
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Excellence Section -->
    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">Excellence Section</h5>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label>Years of Excellence</label>
                <input type="text" class="form-control" name="excellence"
                    value="<?= htmlspecialchars($row['excellence'] ?? '') ?>" placeholder="e.g. 25">
            </div>
        </div>
    </div>

    <!-- Founder Section -->
    <div class="card mb-4">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0">Founder Section</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Founder Title</label>
                        <input type="text" class="form-control" name="founder_title"
                            value="<?= htmlspecialchars($row['founder_title'] ?? '') ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Destination</label>
                        <input type="text" class="form-control" name="destination"
                            value="<?= htmlspecialchars($row['destination'] ?? '') ?>">
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <label>Founder Message</label>
                <textarea class="form-control" name="founder_message"
                    rows="4"><?= htmlspecialchars($row['founder_message'] ?? '') ?></textarea>
            </div>

            <!-- Dynamic Founders List -->
            <h6 class="mt-4 mb-3">Founders / Leadership Team</h6>
            <div id="foundersContainer">
                <?php if (!empty($row['founders'])): ?>
                    <?php foreach ($row['founders'] as $index => $founder): ?>
                        <div class="founder-item card mb-3 p-3">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="mb-2">
                                        <label>Name</label>
                                        <input type="text" class="form-control" name="founder_name[]"
                                            value="<?= htmlspecialchars($founder['name'] ?? '') ?>">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-2">
                                        <label>Designation</label>
                                        <input type="text" class="form-control" name="founder_designation[]"
                                            value="<?= htmlspecialchars($founder['designation'] ?? '') ?>">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-2">
                                        <label>Message</label>
                                        <input type="text" class="form-control" name="founder_message_text[]"
                                            value="<?= htmlspecialchars($founder['message'] ?? '') ?>">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-2">
                                        <label>Image</label>
                                        <input type="file" class="form-control secure-image-input" name="founder_image_<?= $index ?>" accept="image/jpeg,image/png,image/webp">
                                        <input type="hidden" name="existing_founder_image[]"
                                            value="<?= htmlspecialchars($founder['image'] ?? '') ?>">
                                        <?php if (!empty($founder['image'])): ?>
                                            <div class="mt-1">
                                                <img src="<?= base_url('uploads/about/founders/' . $founder['image']) ?>"
                                                    height="50" class="img-thumbnail">
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="btn btn-danger btn-sm remove-founder mt-2">Remove Founder</button>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <button type="button" class="btn btn-info btn-sm" id="addFounder">
                <i class="fa fa-plus"></i> Add Founder
            </button>
        </div>
    </div>

    <!-- Why Choose Us Section -->
    <div class="card mb-4">
        <div class="card-header bg-warning">
            <h5 class="mb-0">Why Choose Us Section</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Why Choose Title</label>
                        <input type="text" class="form-control" name="why_choose_title"
                            value="<?= htmlspecialchars($row['why_choose_title'] ?? '') ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Why Choose Subtitle</label>
                        <input type="text" class="form-control" name="why_choose_subtitle"
                            value="<?= htmlspecialchars($row['why_choose_subtitle'] ?? '') ?>">
                    </div>
                </div>
            </div>

            <h6 class="mt-3">Why Choose Cards (4 Cards)</h6>
            <div class="row">
                <?php for ($i = 1; $i <= 4; $i++): ?>
                    <div class="col-md-6 mb-3">
                        <div class="card p-3 bg-light">
                            <label><strong>Card <?= $i ?></strong></label>
                            <div class="mb-2">
                                <label>Title</label>
                                <input type="text" class="form-control" name="cards_title_<?= $i ?>"
                                    value="<?= htmlspecialchars($row['cards_title_' . $i] ?? '') ?>">
                            </div>
                            <div class="mb-2">
                                <label>Brief</label>
                                <textarea class="form-control" name="cards_brief_<?= $i ?>"
                                    rows="2"><?= htmlspecialchars($row['cards_brief_' . $i] ?? '') ?></textarea>
                            </div>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
        </div>
    </div>

    <div class="text-center mb-4">
        <button type="submit" class="btn btn-success btn-lg">
            <i class="fa fa-save"></i> Update About Page
        </button>
    </div>
</form>

<?= view('admin/common/form-footer') ?>

<script>
    document.addEventListener('click', function (e) {
        // Add Craft Feature button
        const addFeatureBtn = e.target.closest('#addCraftFeature');
        if (addFeatureBtn) {
            e.preventDefault();
            const container = document.getElementById('craftFeaturesContainer');
            const count = container.querySelectorAll('.craft-feature-row').length;
            const newIdx = count;
            const html = `
            <div class="card mb-3 craft-feature-row border">
                <div class="card-header bg-light d-flex justify-content-between align-items-center py-2">
                    <strong>Feature ${newIdx + 1}: New Feature</strong>
                    <button type="button" class="btn btn-sm btn-danger remove-craft-feature" title="Remove this feature box">
                        <i class="fa fa-trash"></i> Remove
                    </button>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="mb-2">
                                <label>Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="craft_feature_title[]" value="" placeholder="e.g. Innovation" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-2">
                                <label>Subtitle / Tagline</label>
                                <input type="text" class="form-control" name="craft_feature_subtitle[]" value="" placeholder="Tagline">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-2">
                                <label>Icon / Image</label>
                                <input type="hidden" name="existing_craft_feature_icon[]" value="assets/front/img/icons/about-cont1.svg">
                                <input type="file" class="form-control secure-image-input" name="craft_feature_icon_${newIdx}" accept="image/jpeg,image/png,image/webp">
                                <small class="text-muted">JPG, PNG, WEBP</small>
                            </div>
                        </div>
                        <div class="col-md-12 mt-2">
                            <label>Description</label>
                            <textarea class="form-control" name="craft_feature_desc[]" rows="2" placeholder="Feature details..."></textarea>
                        </div>
                    </div>
                </div>
            </div>`;
            container.insertAdjacentHTML('beforeend', html);
            return;
        }

        // Remove Craft Feature button
        const removeFeatureBtn = e.target.closest('.remove-craft-feature');
        if (removeFeatureBtn) {
            e.preventDefault();
            const container = document.getElementById('craftFeaturesContainer');
            const rows = container.querySelectorAll('.craft-feature-row');
            if (rows.length <= 1) {
                alert('At least one feature box is required.');
                return;
            }
            if (confirm('Are you sure you want to remove this feature box?')) {
                const featureRow = removeFeatureBtn.closest('.craft-feature-row');
                if (featureRow) {
                    featureRow.remove();
                    const remaining = container.querySelectorAll('.craft-feature-row');
                    remaining.forEach((row, i) => {
                        const strong = row.querySelector('.card-header strong');
                        const titleInput = row.querySelector('input[name="craft_feature_title[]"]');
                        const titleVal = titleInput ? titleInput.value.trim() : '';
                        if (strong) {
                            strong.textContent = `Feature ${i + 1}: ${titleVal || 'Feature Box'}`;
                        }
                        const fileInput = row.querySelector('input[type="file"]');
                        if (fileInput) {
                            fileInput.name = `craft_feature_icon_${i}`;
                        }
                    });
                }
            }
            return;
        }

        // Add Founder button
        const addFounderBtn = e.target.closest('#addFounder');
        if (addFounderBtn) {
            e.preventDefault();
            const container = document.getElementById('foundersContainer');
            const index = container.children.length;
            const newFounder = `
            <div class="founder-item card mb-3 p-3">
                <div class="row">
                    <div class="col-md-3">
                        <div class="mb-2">
                            <label>Name</label>
                            <input type="text" class="form-control" name="founder_name[]">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-2">
                            <label>Designation</label>
                            <input type="text" class="form-control" name="founder_designation[]">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-2">
                            <label>Message</label>
                            <input type="text" class="form-control" name="founder_message_text[]">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-2">
                            <label>Image</label>
                            <input type="file" class="form-control secure-image-input" name="founder_image_${index}" accept="image/jpeg,image/png,image/webp">
                            <input type="hidden" name="existing_founder_image[]" value="">
                        </div>
                    </div>
                </div>
                <button type="button" class="btn btn-danger btn-sm remove-founder mt-2">Remove Founder</button>
            </div>`;
            container.insertAdjacentHTML('beforeend', newFounder);
            return;
        }

        // Remove Founder button
        const removeFounderBtn = e.target.closest('.remove-founder');
        if (removeFounderBtn) {
            e.preventDefault();
            const founderItem = removeFounderBtn.closest('.founder-item');
            if (founderItem) {
                founderItem.remove();
            }
            return;
        }
    });

    // Client-side secure image check
    document.addEventListener('change', function (e) {
        if (e.target.classList.contains('secure-image-input')) {
            const file = e.target.files[0];
            if (file) {
                const allowedExts = ['jpg', 'jpeg', 'png', 'webp'];
                const ext = file.name.split('.').pop().toLowerCase();
                if (!allowedExts.includes(ext)) {
                    alert('Invalid file format selected! Strictly only JPG, JPEG, PNG, and WEBP formats are allowed.');
                    e.target.value = '';
                    return false;
                }
                if (file.size > 5242880) {
                    alert('Image size exceeds maximum limit of 5MB.');
                    e.target.value = '';
                    return false;
                }
            }
        }
    });
</script>