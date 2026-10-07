<?= view('admin/common/form-header', ['title' => $title]) ?>

<form method="post" action="<?= base_url('admin/homepage/save') ?>" enctype="multipart/form-data" id="homeForm">
    <input type="hidden" name="old_about_image" value="<?= $row['about_image'] ?? '' ?>">
    <input type="hidden" name="old_cta_banner_1" value="<?= $row['cta_banner_1'] ?? '' ?>">
    <input type="hidden" name="old_cta_banner_2" value="<?= $row['cta_banner_2'] ?? '' ?>">

    <!-- About Section -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">About Section</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>About Title</label>
                        <input type="text" class="form-control" name="about_title"
                            value="<?= htmlspecialchars($row['about_title'] ?? '') ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>About Button Text</label>
                        <input type="text" class="form-control" name="about_btn_txt"
                            value="<?= htmlspecialchars($row['about_btn_txt'] ?? '') ?>">
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label>About Brief</label>
                <textarea class="form-control" name="about_brief" id="about_brief"
                    rows="4"><?= htmlspecialchars($row['about_brief'] ?? '') ?></textarea>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>About Image</label>
                        <input type="file" class="form-control secure-image-input" name="about_image" accept="image/jpeg,image/png,image/webp">
                        <small class="text-muted">Strictly Allowed: JPG, JPEG, PNG, WEBP (Max: 5MB)</small>
                        <?php if (!empty($row['about_image'])): ?>
                            <div class="mt-2">
                                <img src="<?= base_url('uploads/home/' . $row['about_image']) ?>" height="100" class="img-thumbnail">
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>About Button Link</label>
                        <input type="text" class="form-control" name="about_btn_link"
                            value="<?= htmlspecialchars($row['about_btn_link'] ?? '') ?>">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Section -->
    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">Statistics Section</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <div class="mb-3">
                        <label>Excellence Title</label>
                        <input type="text" class="form-control" name="excellence_title"
                            value="<?= htmlspecialchars($row['excellence_title'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label>Excellence Number</label>
                        <input type="text" class="form-control" name="excellence_number"
                            value="<?= htmlspecialchars($row['excellence_number'] ?? '') ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label>Skilled Title</label>
                        <input type="text" class="form-control" name="skilled_title"
                            value="<?= htmlspecialchars($row['skilled_title'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label>Skilled Number</label>
                        <input type="text" class="form-control" name="skilled_number"
                            value="<?= htmlspecialchars($row['skilled_number'] ?? '') ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label>Dealer Title</label>
                        <input type="text" class="form-control" name="dealer_title"
                            value="<?= htmlspecialchars($row['dealer_title'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label>Dealer Number</label>
                        <input type="text" class="form-control" name="dealer_number"
                            value="<?= htmlspecialchars($row['dealer_number'] ?? '') ?>">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Your Smart Choice for Quality Interiors Section -->
    <div class="card mb-4 border-info">
        <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Your Smart Choice for Quality Interiors (Dynamic Solution Cards)</h5>
            <button type="button" class="btn btn-sm btn-light" id="addQualityCardBtn">
                <i class="fa fa-plus"></i> Add New Card
            </button>
        </div>
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Section Title</label>
                        <input type="text" class="form-control" name="quality_title"
                            value="<?= htmlspecialchars($row['quality_title'] ?? 'Your Smart Choice for Quality Interiors') ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Section Brief / Subtitle</label>
                        <textarea class="form-control" name="quality_brief"
                            rows="2"><?= htmlspecialchars($row['quality_brief'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>

            <h6 class="text-primary font-weight-bold mb-3">Cards / Solutions (Add or Edit multiple cards):</h6>
            <div id="qualityCardsContainer">
                <?php
                $qualityCards = $row['quality_cards'] ?? [];
                if (empty($qualityCards)) {
                    // Seed initial card structure if empty
                    $qualityCards = [
                        [
                            'title' => 'End-to-End Solutions',
                            'subtitle' => 'One brand, full range, from panels to doors',
                            'description' => 'We cover everything your interior project needs.',
                            'points' => "Single source for all structural wood products\nConsistent quality across every panel",
                            'image' => 'Banner.jpg'
                        ]
                    ];
                }
                foreach ($qualityCards as $idx => $card):
                ?>
                    <div class="card mb-3 quality-card-row border">
                        <div class="card-header bg-light d-flex justify-content-between align-items-center py-2">
                            <strong class="card-number-label">Card <?= $idx + 1 ?>: <?= htmlspecialchars($card['title'] ?? 'Solution Card') ?></strong>
                            <button type="button" class="btn btn-sm btn-danger remove-card-btn" title="Remove this card">
                                <i class="fa fa-trash"></i> Remove
                            </button>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label>Card Title <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control card-title-input" name="quality_card_title[]"
                                            value="<?= htmlspecialchars($card['title'] ?? '') ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label>Card Subtitle</label>
                                        <input type="text" class="form-control" name="quality_card_subtitle[]"
                                            value="<?= htmlspecialchars($card['subtitle'] ?? '') ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label>Card Description</label>
                                        <textarea class="form-control" name="quality_card_desc[]"
                                            rows="3"><?= htmlspecialchars($card['description'] ?? '') ?></textarea>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label>Bullet Points / Features (One per line)</label>
                                        <textarea class="form-control" name="quality_card_points[]"
                                            rows="4" placeholder="Point 1&#10;Point 2&#10;Point 3"><?php
                                                if (isset($card['points'])) {
                                                    echo htmlspecialchars(is_array($card['points']) ? implode("\n", $card['points']) : $card['points']);
                                                }
                                            ?></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label>Card Image</label>
                                        <input type="hidden" name="existing_quality_card_image[]" value="<?= htmlspecialchars($card['image'] ?? 'Banner.jpg') ?>">
                                        <input type="file" class="form-control secure-image-input" name="quality_card_image_<?= $idx ?>" accept="image/jpeg,image/png,image/webp">
                                        <small class="text-muted">Strictly Allowed: JPG, JPEG, PNG, WEBP (Max: 5MB)</small>
                                        <?php if (!empty($card['image'])): ?>
                                            <div class="mt-2">
                                                <?php
                                                $cImg = $card['image'];
                                                $imgUrl = file_exists(FCPATH . 'uploads/home/' . $cImg)
                                                    ? base_url('uploads/home/' . $cImg)
                                                    : base_url('assets/front/img/pages/' . $cImg);
                                                ?>
                                                <img src="<?= $imgUrl ?>" height="60" class="img-thumbnail">
                                                <small class="text-muted d-block"><?= htmlspecialchars($cImg) ?></small>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Products Category Section -->
    <div class="card mb-4">
        <div class="card-header bg-warning">
            <h5 class="mb-0">Product Category Section</h5>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label>Product Category Title</label>
                <input type="text" class="form-control" name="product_category_title"
                    value="<?= htmlspecialchars($row['product_category_title'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label>Product Category Brief</label>
                <textarea class="form-control" name="product_category_brief"
                    rows="3"><?= htmlspecialchars($row['product_category_brief'] ?? '') ?></textarea>
            </div>
        </div>
    </div>

    <!-- CTA Section 1 -->
    <div class="card mb-4">
        <div class="card-header bg-danger text-white">
            <h5 class="mb-0">CTA Section 1</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>CTA Banner Image 1</label>
                        <input type="file" class="form-control secure-image-input" name="cta_banner_1" accept="image/jpeg,image/png,image/webp">
                        <small class="text-muted">Strictly Allowed: JPG, JPEG, PNG, WEBP (Max: 5MB)</small>
                        <?php if (!empty($row['cta_banner_1'])): ?>
                            <img src="<?= base_url('uploads/home/' . $row['cta_banner_1']) ?>" height="80" class="mt-2 img-thumbnail">
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>CTA Title 1</label>
                        <input type="text" class="form-control" name="cta_title_1"
                            value="<?= htmlspecialchars($row['cta_title_1'] ?? '') ?>">
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <label>CTA Brief 1</label>
                <textarea class="form-control" name="cta_brief_1"
                    rows="2"><?= htmlspecialchars($row['cta_brief_1'] ?? '') ?></textarea>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>CTA Link 1</label>
                        <input type="text" class="form-control" name="cta_link_1"
                            value="<?= htmlspecialchars($row['cta_link_1'] ?? '') ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Video File (Youtube / Vimeo URL)</label>
                        <input type="text" class="form-control" name="video_file"
                            value="<?= htmlspecialchars($row['video_file'] ?? '') ?>">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Section 2 -->
    <div class="card mb-4">
        <div class="card-header bg-secondary text-white">
            <h5 class="mb-0">CTA Section 2</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>CTA Banner Image 2</label>
                        <input type="file" class="form-control secure-image-input" name="cta_banner_2" accept="image/jpeg,image/png,image/webp">
                        <small class="text-muted">Strictly Allowed: JPG, JPEG, PNG, WEBP (Max: 5MB)</small>
                        <?php if (!empty($row['cta_banner_2'])): ?>
                            <img src="<?= base_url('uploads/home/' . $row['cta_banner_2']) ?>" height="80" class="mt-2 img-thumbnail">
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>CTA Title 2</label>
                        <input type="text" class="form-control" name="cta_title_2"
                            value="<?= htmlspecialchars($row['cta_title_2'] ?? '') ?>">
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <label>CTA Brief 2</label>
                <textarea class="form-control" name="cta_brief_2"
                    rows="2"><?= htmlspecialchars($row['cta_brief_2'] ?? '') ?></textarea>
            </div>
            <div class="mb-3">
                <label>CTA Link 2</label>
                <input type="text" class="form-control" name="cta_link_2"
                    value="<?= htmlspecialchars($row['cta_link_2'] ?? '') ?>">
            </div>
        </div>
    </div>

    <div class="text-center mb-5">
        <button type="submit" class="btn btn-success btn-lg">
            <i class="fa fa-save"></i> Update Home Page
        </button>
    </div>
</form>

<?= view('admin/common/form-footer') ?>

<script>
    document.addEventListener('click', function (e) {
        // Add card button
        const addBtn = e.target.closest('#addQualityCardBtn');
        if (addBtn) {
            e.preventDefault();
            const container = document.getElementById('qualityCardsContainer');
            const currentRows = container.querySelectorAll('.quality-card-row');
            const newIdx = currentRows.length;
            const cardHtml = `
            <div class="card mb-3 quality-card-row border">
                <div class="card-header bg-light d-flex justify-content-between align-items-center py-2">
                    <strong class="card-number-label">Card ${newIdx + 1}: New Solution</strong>
                    <button type="button" class="btn btn-sm btn-danger remove-card-btn" title="Remove this card">
                        <i class="fa fa-trash"></i> Remove
                    </button>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label>Card Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control card-title-input" name="quality_card_title[]" value="" placeholder="e.g. End-to-End Solutions" required>
                            </div>
                            <div class="mb-3">
                                <label>Card Subtitle</label>
                                <input type="text" class="form-control" name="quality_card_subtitle[]" value="" placeholder="Short summary">
                            </div>
                            <div class="mb-3">
                                <label>Card Description</label>
                                <textarea class="form-control" name="quality_card_desc[]" rows="3" placeholder="Detailed description"></textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label>Bullet Points / Features (One per line)</label>
                                <textarea class="form-control" name="quality_card_points[]" rows="4" placeholder="Point 1&#10;Point 2&#10;Point 3"></textarea>
                            </div>
                            <div class="mb-3">
                                <label>Card Image</label>
                                <input type="hidden" name="existing_quality_card_image[]" value="Banner.jpg">
                                <input type="file" class="form-control secure-image-input" name="quality_card_image_${newIdx}" accept="image/jpeg,image/png,image/webp">
                                <small class="text-muted">Strictly Allowed: JPG, JPEG, PNG, WEBP (Max: 5MB)</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>`;
            container.insertAdjacentHTML('beforeend', cardHtml);
            return;
        }

        // Remove card button
        const removeBtn = e.target.closest('.remove-card-btn');
        if (removeBtn) {
            e.preventDefault();
            const container = document.getElementById('qualityCardsContainer');
            const rows = container.querySelectorAll('.quality-card-row');
            if (rows.length <= 1) {
                alert('At least one solution card is required.');
                return;
            }
            if (confirm('Are you sure you want to remove this card?')) {
                const cardRow = removeBtn.closest('.quality-card-row');
                if (cardRow) {
                    cardRow.remove();
                    // Re-index remaining cards
                    const remaining = container.querySelectorAll('.quality-card-row');
                    remaining.forEach((row, i) => {
                        const titleInput = row.querySelector('.card-title-input');
                        const titleVal = titleInput ? titleInput.value.trim() : '';
                        const label = row.querySelector('.card-number-label');
                        if (label) {
                            label.textContent = `Card ${i + 1}: ${titleVal || 'Solution Card'}`;
                        }
                        const fileInput = row.querySelector('input[type="file"]');
                        if (fileInput) {
                            fileInput.name = `quality_card_image_${i}`;
                        }
                    });
                }
            }
            return;
        }
    });

    // Update Card title in header on typing
    document.addEventListener('input', function (e) {
        if (e.target.classList.contains('card-title-input')) {
            const cardRow = e.target.closest('.quality-card-row');
            if (cardRow) {
                const container = document.getElementById('qualityCardsContainer');
                const allRows = Array.from(container.querySelectorAll('.quality-card-row'));
                const idx = allRows.indexOf(cardRow) + 1;
                const label = cardRow.querySelector('.card-number-label');
                if (label) {
                    label.textContent = `Card ${idx}: ${e.target.value || 'Solution Card'}`;
                }
            }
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