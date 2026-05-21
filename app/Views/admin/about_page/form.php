<?= view('admin/common/form-header', ['title' => $title]) ?>

<form method="post" action="<?= base_url('admin/aboutpage/save') ?>" enctype="multipart/form-data" id="aboutForm">
    <input type="hidden" name="old_image1" value="<?= $row['image1'] ?? '' ?>">
    <input type="hidden" name="old_image2" value="<?= $row['image2'] ?? '' ?>">

    <!-- Hero Section -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Hero Section</h5>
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
                            rows="6"><?= htmlspecialchars($row['description1'] ?? '') ?></textarea>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Image 1</label>
                        <input type="file" class="form-control" name="image1" accept="image/*">
                        <?php if (!empty($row['image1'])): ?>
                            <img src="<?= base_url('uploads/about/' . $row['image1']) ?>" height="100" class="mt-2">
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Description 2</label>
                        <textarea class="form-control" name="description2"
                            rows="6"><?= htmlspecialchars($row['description2'] ?? '') ?></textarea>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Image 2</label>
                        <input type="file" class="form-control" name="image2" accept="image/*">
                        <?php if (!empty($row['image2'])): ?>
                            <img src="<?= base_url('uploads/about/' . $row['image2']) ?>" height="100" class="mt-2">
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
                <label>Excellence Content</label>
                <textarea class="form-control" name="excellence"
                    rows="4"><?= htmlspecialchars($row['excellence'] ?? '') ?></textarea>
                <small class="text-muted">HTML tags allowed (e.g., &lt;span
                    class="highlight"&gt;text&lt;/span&gt;)</small>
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

            <hr>
            <h6>Founders List</h6>
            <div id="foundersContainer">
                <?php
                $founders = $row['founders'] ?? [];
                if (is_array($founders) && count($founders) > 0):
                    foreach ($founders as $index => $founder):
                        ?>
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
                                <div class="col-md-4">
                                    <div class="mb-2">
                                        <label>Message</label>
                                        <input type="text" class="form-control" name="founder_message_text[]"
                                            value="<?= htmlspecialchars($founder['message'] ?? '') ?>">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="mb-2">
                                        <label>Image</label>
                                        <input type="file" class="form-control" name="founder_image_<?= $index ?>">
                                        <input type="hidden" name="existing_founder_image[]"
                                            value="<?= $founder['image'] ?? '' ?>">
                                        <?php if (!empty($founder['image'])): ?>
                                            <img src="<?= base_url('uploads/about/founders/' . $founder['image']) ?>" height="50"
                                                class="mt-1">
                                            <button type="button" class="btn btn-danger btn-sm remove-founder-img mt-1"
                                                data-image="<?= $founder['image'] ?>">Remove</button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="btn btn-danger btn-sm remove-founder">Remove Founder</button>
                        </div>
                    <?php endforeach; endif; ?>
            </div>
            <button type="button" id="addFounder" class="btn btn-secondary">+ Add Another Founder</button>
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

            <h6 class="mt-3">Feature Cards (4 Cards)</h6>
            <?php for ($i = 1; $i <= 4; $i++): ?>
                <div class="card mb-3">
                    <div class="card-header bg-light">
                        <strong>Card <?= $i ?></strong>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label>Card <?= $i ?> Title</label>
                            <input type="text" class="form-control" name="cards_title_<?= $i ?>"
                                value="<?= htmlspecialchars($row['cards_title_' . $i] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label>Card <?= $i ?> Brief</label>
                            <textarea class="form-control" name="cards_brief_<?= $i ?>"
                                rows="2"><?= htmlspecialchars($row['cards_brief_' . $i] ?? '') ?></textarea>
                        </div>
                    </div>
                </div>
            <?php endfor; ?>
        </div>
    </div>

    <div class="text-center mb-4">
        <button type="submit" class="btn btn-success btn-lg">
            <i class="fa fa-save"></i> Update About Page
        </button>
    </div>
</form>

<script>
    // Dynamic Founder Addition
    document.getElementById('addFounder').addEventListener('click', function () {
        let container = document.getElementById('foundersContainer');
        let index = container.children.length;
        let newFounder = `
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
                <div class="col-md-4">
                    <div class="mb-2">
                        <label>Message</label>
                        <input type="text" class="form-control" name="founder_message_text[]">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="mb-2">
                        <label>Image</label>
                        <input type="file" class="form-control" name="founder_image_${index}">
                        <input type="hidden" name="existing_founder_image[]" value="">
                    </div>
                </div>
            </div>
            <button type="button" class="btn btn-danger btn-sm remove-founder">Remove Founder</button>
        </div>
    `;
        container.insertAdjacentHTML('beforeend', newFounder);
    });

    // Remove Founder
    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-founder')) {
            e.target.closest('.founder-item').remove();
        }

        if (e.target.classList.contains('remove-founder-img')) {
            if (confirm('Remove this image?')) {
                let imgElement = e.target.previousElementSibling;
                let imageName = e.target.getAttribute('data-image');

                // AJAX call to delete image
                fetch('<?= base_url("admin/aboutpage/removeFounderImage") ?>', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ image: imageName })
                });

                imgElement.remove();
                e.target.remove();
            }
        }
    });
</script>

<?= view('admin/common/form-footer') ?>