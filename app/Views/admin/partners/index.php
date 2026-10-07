<?= view('admin/common/table-header', ['title' => $title]) ?>

<div class="row mb-3">
    <div class="col-md-6">
        <a href="<?= base_url('admin/partners/form') ?>" class="btn btn-primary">
            <i class="fa fa-plus"></i> Add Partner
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
                <th width="120">Logo</th>
                <th>Name</th>
                <th>Link</th>
                <th width="100">Order</th>
                <th width="100">Status</th>
                <th width="150">Action</th>
            </tr>
        </thead>
        <tbody id="sortableTable">
            <?php $i = 1;
            foreach ($partners as $p): ?>
                <tr data-id="<?= $p['id'] ?>">
                    <td><?= $i++ ?></td>
                    <td class="text-center bg-light">
                        <?php if (!empty($p['image'])): ?>
                            <img src="<?= base_url('uploads/partners/' . $p['image']) ?>" height="45" style="max-width: 100px; object-fit: contain;">
                        <?php else: ?>
                            <span class="text-muted">No Logo</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <strong><?= htmlspecialchars($p['name'] ?? 'Partner') ?></strong>
                    </td>
                    <td>
                        <?php if (!empty($p['link'])): ?>
                            <a href="<?= htmlspecialchars($p['link']) ?>" target="_blank" rel="noopener"><?= htmlspecialchars($p['link']) ?></a>
                        <?php else: ?>
                            <span class="text-muted">-</span>
                        <?php endif; ?>
                    </td>
                    <td class="drag-handle" style="cursor: move; text-align: center;">
                        <i class="fa fa-arrows-alt"></i>
                        <input type="text" class="order-input" data-id="<?= $p['id'] ?>" value="<?= $p['order'] ?>"
                            style="width: 60px; text-align: center; display: none;">
                        <span class="order-display"><?= $p['order'] ?></span>
                    </td>
                    <td>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input status-toggle" id="status_<?= $p['id'] ?>"
                                data-id="<?= $p['id'] ?>" <?= $p['status'] == 1 ? 'checked' : '' ?>>
                            <label class="custom-control-label" for="status_<?= $p['id'] ?>">
                                <?= $p['status'] == 1 ? 'Active' : 'Inactive' ?>
                            </label>
                        </div>
                    </td>
                    <td>
                        <a href="<?= base_url('admin/partners/form/' . $p['id']) ?>" class="btn btn-sm btn-info" title="Edit">
                            <i class="fa fa-edit"></i>
                        </a>
                        <a href="<?= base_url('admin/partners/delete/' . $p['id']) ?>" class="btn btn-sm btn-danger"
                            onclick="return confirm('Are you sure you want to delete this partner?');" title="Delete">
                            <i class="fa fa-trash"></i>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?= view('admin/common/table-footer') ?>

<script>
    $(document).ready(function() {
        $('.status-toggle').on('change', function () {
            let id = $(this).data('id');
            let label = $(this).next('label');

            $.ajax({
                url: '<?= base_url("admin/partners/toggleStatus") ?>',
                type: 'POST',
                data: { id: id },
                dataType: 'json',
                success: function (response) {
                    if (response.success) {
                        label.text(response.status == 1 ? 'Active' : 'Inactive');
                    } else {
                        alert('Failed to update status');
                    }
                },
                error: function () {
                    alert('An error occurred');
                }
            });
        });

        if ($.fn.sortable) {
            $('#sortableTable').sortable({
                handle: '.drag-handle',
                update: function () {
                    $('#saveOrderBtn').show();
                    $('#sortableTable tr').each(function (index) {
                        $(this).find('.order-display').text(index + 1);
                        $(this).find('.order-input').val(index + 1);
                    });
                }
            });
        }

        $('#saveOrderBtn').on('click', function () {
            let orders = {};
            $('.order-input').each(function () {
                orders[$(this).data('id')] = $(this).val();
            });

            $.ajax({
                url: '<?= base_url("admin/partners/updateOrder") ?>',
                type: 'POST',
                data: { orders: orders },
                dataType: 'json',
                success: function (response) {
                    if (response.success) {
                        alert('Order updated successfully!');
                        $('#saveOrderBtn').hide();
                    } else {
                        alert('Failed to update order');
                    }
                }
            });
        });
    });
</script>
