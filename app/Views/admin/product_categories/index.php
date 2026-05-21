<?= view('admin/common/table-header', ['title' => $title]) ?>

<div class="row mb-3">
    <div class="col-md-6">
        <a href="<?= base_url('admin/product-categories/form') ?>" class="btn btn-primary">
            <i class="fa fa-plus"></i> Add Category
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
                <th width="50">#</th>
                <th width="50">ID</th>
                <th>Category Name</th>
                <th>Slug</th>
                <th width="100">Order</th>
                <th width="100">Status</th>
                <th width="150">Action</th>
            </tr>
        </thead>
        <tbody id="sortableTable">
            <?php $i = 1;
            foreach ($categories as $cat): ?>
                <tr data-id="<?= $cat['id'] ?>">
                    <td>
                        <?= $i++ ?>
                    </td>
                    <td>
                        <?= $cat['id'] ?>
                    </td>
                    <td>
                        <strong>
                            <?= htmlspecialchars($cat['name']) ?>
                        </strong>
                        <div class="small text-muted">ID:
                            <?= $cat['id'] ?>
                        </div>
                    </td>
                    <td>
                        <code><?= $cat['slug'] ?></code>
                        <button class="btn btn-sm btn-outline-info copy-slug" data-slug="<?= $cat['slug'] ?>"
                            title="Copy Slug">
                            <i class="fa fa-copy"></i>
                        </button>
                    </td>
                    <td class="drag-handle" style="cursor: move; text-align: center;">
                        <i class="fa fa-arrows-alt"></i>
                        <span class="order-display badge badge-secondary">
                            <?= $cat['order'] ?>
                        </span>
                    </td>
                    <td>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input status-toggle" id="status_<?= $cat['id'] ?>"
                                data-id="<?= $cat['id'] ?>" <?= $cat['status'] == 1 ? 'checked' : '' ?>>
                            <label class="custom-control-label" for="status_<?= $cat['id'] ?>">
                                <span class="badge <?= $cat['status'] == 1 ? 'badge-success' : 'badge-danger' ?>">
                                    <?= $cat['status'] == 1 ? 'Active' : 'Inactive' ?>
                                </span>
                            </label>
                        </div>
                    </td>
                    <td>
                        <a href="<?= base_url('admin/product-categories/form/' . $cat['id']) ?>"
                            class="btn btn-info btn-sm">
                            <i class="fa fa-edit"></i> Edit
                        </a>
                        <a href="<?= base_url('admin/product-categories/delete/' . $cat['id']) ?>"
                            onclick="return confirm('Are you sure? This will delete all products under this category!')"
                            class="btn btn-danger btn-sm">
                            <i class="fa fa-trash"></i> Delete
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>

            <?php if (empty($categories)): ?>
                <tr>
                    <td colspan="7" class="text-center text-muted">
                        No categories found. <a href="<?= base_url('admin/product-categories/form') ?>">Create one</a>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?= view('admin/common/table-footer') ?>

<!-- Include SortableJS -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function () {
        // Copy slug to clipboard
        $('.copy-slug').on('click', function () {
            let slug = $(this).data('slug');
            navigator.clipboard.writeText(slug).then(function () {
                toastr.success('Slug copied: ' + slug);
            });
        });

        // Status Toggle AJAX
        $('.status-toggle').on('change', function () {
            let id = $(this).data('id');
            let $badge = $(this).closest('td').find('.badge');
            let isChecked = $(this).is(':checked');

            $.ajax({
                url: '<?= base_url("admin/product-categories/toggleStatus") ?>',
                type: 'POST',
                data: { id: id },
                dataType: 'json',
                success: function (response) {
                    if (response.success) {
                        if (response.status == 1) {
                            $badge.removeClass('badge-danger').addClass('badge-success').text('Active');
                            toastr.success('Category activated');
                        } else {
                            $badge.removeClass('badge-success').addClass('badge-danger').text('Inactive');
                            toastr.success('Category deactivated');
                        }
                    } else {
                        toastr.error('Error updating status');
                        $(this).prop('checked', !isChecked);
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
                url: '<?= base_url("admin/product-categories/updateOrder") ?>',
                type: 'POST',
                data: { orders: orders },
                dataType: 'json',
                success: function (response) {
                    if (response.success) {
                        toastr.success('Order updated successfully');
                        $('#saveOrderBtn').hide();

                        // Update order badges
                        $('#sortableTable tr').each(function (index) {
                            $(this).find('.order-display').text(index);
                        });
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

    .sortable-drag {
        opacity: 0.5;
    }
</style>