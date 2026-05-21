<?= view('admin/common/table-header', ['title' => $title]) ?>

<div class="row mb-3">
    <div class="col-md-6">
        <a href="<?= base_url('admin/certificates/form') ?>" class="btn btn-primary">
            <i class="fa fa-plus"></i> Add Certificate
        </a>
    </div>
    <div class="col-md-6 text-right">
        <button id="saveOrderBtn" class="btn btn-warning" style="display:none;">
            <i class="fa fa-save"></i> Save Order
        </button>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-striped table-hover dataTable">
        <thead>
            <tr>
                <th width="50">#</th>
                <th width="100">Image</th>
                <th>Name</th>
                <th width="100">Order</th>
                <th width="100">Status</th>
                <th width="150">Action</th>
            </tr>
        </thead>
        <tbody id="sortableTable">
            <?php $i = 1;
            foreach ($certificates as $c): ?>
                <tr data-id="<?= $c['id'] ?>">
                    <td>
                        <?= $i++ ?>
                    </td>
                    <td>
                        <?php if ($c['image']): ?>
                            <img src="<?= base_url('uploads/certificates/' . $c['image']) ?>" height="50" width="70"
                                style="object-fit: cover;">
                        <?php else: ?>
                            <span class="text-muted">No Image</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?= htmlspecialchars($c['name']) ?>
                        <?php if ($c['name']): ?>
                            <div class="small text-muted">
                                <?= htmlspecialchars($c['name']) ?>
                            </div>
                        <?php endif; ?>
                    </td>
                    <td class="drag-handle" style="cursor: move; text-align: center;">
                        <i class="fa fa-arrows-alt"></i>
                        <input type="text" class="order-input" data-id="<?= $c['id'] ?>" value="<?= $c['order'] ?>"
                            style="width: 60px; text-align: center; display: none;">
                        <span class="order-display">
                            <?= $c['order'] ?>
                        </span>
                    </td>
                    <td>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input status-toggle" id="status_<?= $c['id'] ?>"
                                data-id="<?= $c['id'] ?>" <?= $c['status'] == 1 ? 'checked' : '' ?>>
                            <label class="custom-control-label" for="status_<?= $c['id'] ?>">
                                <span class="badge <?= $c['status'] == 1 ? 'badge-success' : 'badge-danger' ?>">
                                    <?= $c['status'] == 1 ? 'Active' : 'Inactive' ?>
                                </span>
                            </label>
                        </div>
                    </td>
                    <td>
                        <a href="<?= base_url('admin/certificates/form/' . $c['id']) ?>" class="btn btn-info btn-sm">
                            <i class="fa fa-edit"></i> Edit
                        </a>
                        <a href="<?= base_url('admin/certificates/delete/' . $c['id']) ?>"
                            onclick="return confirm('Are you sure you want to delete this certificate?')"
                            class="btn btn-danger btn-sm">
                            <i class="fa fa-trash"></i> Delete
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?= view('admin/common/table-footer') ?>

<!-- Include SortableJS for drag & drop ordering -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script>
    $(document).ready(function () {
        // Status Toggle AJAX
        $('.status-toggle').on('change', function () {
            let id = $(this).data('id');
            let isChecked = $(this).is(':checked');
            let status = isChecked ? 1 : 0;
            let $badge = $(this).closest('td').find('.badge');

            $.ajax({
                url: '<?= base_url("admin/certificates/toggleStatus") ?>',
                type: 'POST',
                data: { id: id, status: status },
                dataType: 'json',
                success: function (response) {
                    if (response.success) {
                        let newStatus = response.new_status;
                        if (newStatus == 1) {
                            $badge.removeClass('badge-danger').addClass('badge-success').text('Active');
                        } else {
                            $badge.removeClass('badge-success').addClass('badge-danger').text('Inactive');
                        }
                        toastr.success('Status updated successfully');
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

                // Update order numbers visually
                $('#sortableTable tr').each(function (index) {
                    let order = index;
                    $(this).find('.order-display').text(order);
                    $(this).find('.order-input').val(order);
                });
            }
        });

        // Save Order
        $('#saveOrderBtn').on('click', function () {
            let orders = {};
            $('#sortableTable tr').each(function (index) {
                let id = $(this).data('id');
                orders[id] = index;
            });

            $.ajax({
                url: '<?= base_url("admin/certificates/updateOrder") ?>',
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