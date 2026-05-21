<?= view('admin/common/table-header', ['title' => $title]) ?>

<div class="row mb-3">
    <div class="col-md-6">
        <a href="<?= base_url('admin/product-faqs/form') ?>" class="btn btn-primary">
            <i class="fa fa-plus"></i> Add FAQ
        </a>
    </div>
    <div class="col-md-6 text-right">
        <button id="saveOrderBtn" class="btn btn-warning" style="display:none;">
            <i class="fa fa-save"></i> Save Order
        </button>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-striped table-hover">
        <thead>
            <tr>
                <th width="30">#</th>
                <th width="50">ID</th>
                <th>Product</th>
                <th>Question</th>
                <th>Answer</th>
                <th width="80">Order</th>
                <th width="80">Status</th>
                <th width="120">Action</th>
            </tr>
        </thead>
        <tbody id="sortableTable">
            <?php $i = 1;
            foreach ($faqs as $f): ?>
                <tr data-id="<?= $f['id'] ?>">
                    <td><?= $i++ ?></td>
                    <td><?= $f['id'] ?></td>
                    <td>
                        <?php if ($f['product_id'] == 0 || empty($f['product_name'])): ?>
                            <span class="badge badge-info">
                                <i class="fa fa-globe"></i> General (All Products)
                            </span>
                        <?php else: ?>
                            <span class="badge badge-primary">
                                <i class="fa fa-tag"></i> <?= htmlspecialchars($f['product_name']) ?>
                            </span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <strong><?= htmlspecialchars($f['questions']) ?></strong>
                        <div class="small text-muted">ID: <?= $f['id'] ?></div>
                    </td>
                    <td>
                        <?= htmlspecialchars(substr($f['answers'], 0, 80)) ?>...
                        <?php if (strlen($f['answers']) > 80): ?>
                            <button class="btn btn-link btn-sm view-full"
                                data-question="<?= htmlspecialchars($f['questions']) ?>"
                                data-answer="<?= htmlspecialchars($f['answers']) ?>">View Full</button>
                        <?php endif; ?>
                    </td>
                    <td class="drag-handle text-center" style="cursor: move;">
                        <i class="fa fa-arrows-alt"></i>
                        <span class="order-display badge badge-secondary"><?= $f['order'] ?></span>
                    </td>
                    <td>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input status-toggle" id="status_<?= $f['id'] ?>"
                                data-id="<?= $f['id'] ?>" <?= $f['status'] == 1 ? 'checked' : '' ?>>
                            <label class="custom-control-label" for="status_<?= $f['id'] ?>">
                                <span class="badge <?= $f['status'] == 1 ? 'badge-success' : 'badge-danger' ?>">
                                    <?= $f['status'] == 1 ? 'Active' : 'Inactive' ?>
                                </span>
                            </label>
                        </div>
                    </td>
                    <td>
                        <a href="<?= base_url('admin/product-faqs/form/' . $f['id']) ?>" class="btn btn-info btn-sm">
                            <i class="fa fa-edit"></i> Edit
                        </a>
                        <a href="<?= base_url('admin/product-faqs/delete/' . $f['id']) ?>"
                            onclick="return confirm('Delete this FAQ?')" class="btn btn-danger btn-sm">
                            <i class="fa fa-trash"></i> Delete
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>

            <?php if (empty($faqs)): ?>
                <tr>
                    <td colspan="8" class="text-center text-muted">No FAQs found. <a
                            href="<?= base_url('admin/product-faqs/form') ?>">Add one</a></td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Modal for viewing full answer -->
<div class="modal fade" id="faqModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="faqModalTitle"></h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body" id="faqModalAnswer"></div>
        </div>
    </div>
</div>

<?= view('admin/common/table-footer') ?>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script>
    $(document).ready(function () {
        // View full answer modal
        $('.view-full').on('click', function () {
            $('#faqModalTitle').text($(this).data('question'));
            $('#faqModalAnswer').text($(this).data('answer'));
            $('#faqModal').modal('show');
        });

        // Status Toggle
        $('.status-toggle').on('change', function () {
            let id = $(this).data('id');
            let $badge = $(this).closest('td').find('.badge');
            let isChecked = $(this).is(':checked');

            $.ajax({
                url: '<?= base_url("admin/product-faqs/toggleStatus") ?>',
                type: 'POST',
                data: { id: id },
                dataType: 'json',
                success: function (response) {
                    if (response.success) {
                        if (response.status == 1) {
                            $badge.removeClass('badge-danger').addClass('badge-success').text('Active');
                            toastr.success('FAQ activated');
                        } else {
                            $badge.removeClass('badge-success').addClass('badge-danger').text('Inactive');
                            toastr.success('FAQ deactivated');
                        }
                    }
                },
                error: function () {
                    toastr.error('Error updating status');
                    $(this).prop('checked', !isChecked);
                }
            });
        });

        // Drag & Drop Ordering
        let sortable = new Sortable(document.getElementById('sortableTable'), {
            handle: '.drag-handle',
            animation: 150,
            onEnd: function () {
                $('#saveOrderBtn').show();
                $('#sortableTable tr').each(function (index) {
                    $(this).find('.order-display').text(index);
                });
            }
        });

        // Save Order
        $('#saveOrderBtn').on('click', function () {
            let orders = {};
            $('#sortableTable tr').each(function (index) {
                let id = $(this).data('id');
                if (id) orders[id] = index;
            });

            $.ajax({
                url: '<?= base_url("admin/product-faqs/updateOrder") ?>',
                type: 'POST',
                data: { orders: orders },
                dataType: 'json',
                success: function (response) {
                    if (response.success) {
                        toastr.success('Order updated successfully');
                        $('#saveOrderBtn').hide();
                    } else {
                        toastr.error('Error updating order');
                    }
                },
                error: function () {
                    toastr.error('Error updating order');
                }
            });
        });
    });
</script>

<style>
    .drag-handle:hover {
        background-color: #e8e8e8;
        cursor: move;
    }

    .sortable-chosen {
        background-color: #fff3cd !important;
    }
</style>