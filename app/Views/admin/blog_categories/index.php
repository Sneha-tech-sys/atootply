<?= view('admin/common/table-header', ['title' => $title]) ?>

<div class="row mb-3">
    <div class="col-md-6">
        <a href="<?= base_url('admin/blog-categories/form') ?>" class="btn btn-primary">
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
                <th width="30">#</th>
                <th>Category Name</th>
                <th>Slug</th>
                <th width="100">Blogs</th>
                <th width="80">Order</th>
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
                        <strong>
                            <?= htmlspecialchars($cat['name']) ?>
                        </strong>
                        <div class="small text-muted">ID:
                            <?= $cat['id'] ?>
                        </div>
                    </td>
                    <td>
                        <code><?= $cat['slug'] ?></code>
                        <button class="btn btn-sm btn-outline-info copy-slug" data-slug="<?= $cat['slug'] ?>">
                            <i class="fa fa-copy"></i>
                        </button>
                    </td>
                    <td>
                        <span class="badge badge-info">
                            <?= $cat['blog_count'] ?? 0 ?> Blogs
                        </span>
                    </td>
                    <td class="drag-handle text-center" style="cursor: move;">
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
                        <a href="<?= base_url('admin/blog-categories/form/' . $cat['id']) ?>" class="btn btn-info btn-sm">
                            <i class="fa fa-edit"></i> Edit
                        </a>
                        <a href="<?= base_url('admin/blog-categories/delete/' . $cat['id']) ?>"
                            onclick="return confirm('Delete this category? This will delete all blogs under it!')"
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

<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script>
    $(document).ready(function () {
        // Copy slug
        $('.copy-slug').on('click', function () {
            let slug = $(this).data('slug');
            navigator.clipboard.writeText(slug);
            toastr.success('Slug copied: ' + slug);
        });

        // Status Toggle
        $('.status-toggle').on('change', function () {
            let id = $(this).data('id');
            let $badge = $(this).closest('td').find('.badge');

            $.ajax({
                url: '<?= base_url("admin/blog-categories/toggleStatus") ?>',
                type: 'POST',
                data: { id: id },
                dataType: 'json',
                success: function (response) {
                    if (response.success) {
                        if (response.status == 1) {
                            $badge.removeClass('badge-danger').addClass('badge-success').text('Active');
                        } else {
                            $badge.removeClass('badge-success').addClass('badge-danger').text('Inactive');
                        }
                        toastr.success('Status updated');
                    }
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
                url: '<?= base_url("admin/blog-categories/updateOrder") ?>',
                type: 'POST',
                data: { orders: orders },
                dataType: 'json',
                success: function (response) {
                    if (response.success) {
                        toastr.success('Order updated');
                        $('#saveOrderBtn').hide();
                    }
                }
            });
        });
    });
</script>