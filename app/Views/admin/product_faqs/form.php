<?= view('admin/common/form-header', ['title' => $title]) ?>

<form method="post" action="<?= base_url('admin/product-faqs/save') ?>" id="faqForm">
    <input type="hidden" name="id" value="<?= $row['id'] ?? '' ?>">

    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label>Select Product <span class="text-danger">*</span></label>
                <select name="product_id" class="form-control" id="productSelect" required>
                    <option value="">-- Select Product --</option>
                    <?php foreach ($products as $product): ?>
                        <option value="<?= $product['id'] ?>" <?= isset($row['product_id']) && $row['product_id'] == $product['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($product['name']) ?>
                        </option>
                    <?php endforeach; ?>
                    <option value="other" <?= isset($row['product_id']) && $row['product_id'] == 0 ? 'selected' : '' ?>>
                        -- Other / General FAQs (All Products) --
                    </option>
                </select>
                <small class="text-muted">Select "Other" for FAQs that apply to all products</small>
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
        <label>Question <span class="text-danger">*</span></label>
        <input type="text" class="form-control" name="questions"
            value="<?= htmlspecialchars($row['questions'] ?? '') ?>" required>
    </div>

    <div class="mb-3">
        <label>Answer <span class="text-danger">*</span></label>
        <textarea class="form-control" name="answers" rows="5"
            required><?= htmlspecialchars($row['answers'] ?? '') ?></textarea>
        <small class="text-muted">HTML tags allowed for formatting</small>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="1" <?= isset($row['status']) && $row['status'] == 1 ? 'selected' : '' ?>>Active</option>
                    <option value="0" <?= isset($row['status']) && $row['status'] == 0 ? 'selected' : '' ?>>Inactive
                    </option>
                </select>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label>Preview</label>
                <div class="border rounded p-2 bg-light" id="preview">
                    <strong
                        id="previewQuestion"><?= htmlspecialchars($row['questions'] ?? 'Question will appear here') ?></strong>
                    <p id="previewAnswer" class="mb-0 text-muted">
                        <?= htmlspecialchars($row['answers'] ?? 'Answer will appear here') ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center">
        <button type="submit" class="btn btn-success btn-lg">
            <i class="fa fa-save"></i> <?= isset($row['id']) ? 'Update FAQ' : 'Save FAQ' ?>
        </button>
        <a href="<?= base_url('admin/product-faqs') ?>" class="btn btn-secondary btn-lg">Cancel</a>
    </div>
</form>

<script>
    $(document).ready(function () {
        // Live Preview
        $('input[name="questions"]').on('keyup', function () {
            $('#previewQuestion').text($(this).val() || 'Question will appear here');
        });

        $('textarea[name="answers"]').on('keyup', function () {
            $('#previewAnswer').text($(this).val() || 'Answer will appear here');
        });

        // Show selected product info
        $('#productSelect').on('change', function () {
            let selected = $(this).find('option:selected').text();
            if ($(this).val() == 'other') {
                toastr.info('This FAQ will be shown on all product pages');
            } else if ($(this).val()) {
                toastr.info('FAQ for: ' + selected);
            }
        });
    });
</script>

<?= view('admin/common/form-footer') ?>