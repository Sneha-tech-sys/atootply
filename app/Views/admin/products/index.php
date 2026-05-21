<?= view('admin/common/table-header', ['title' => $title]) ?>

<div class="row mb-3">
    <div class="col-md-6">
        <a href="<?= base_url('admin/products/form') ?>" class="btn btn-primary">
            <i class="fa fa-plus"></i> Add Product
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
                <th width="60">Image</th>
                <th>Product Name</th>
                <th>Category</th>
                <th>Tags</th>
                <th width="80">Order</th>
                <th width="80">Status</th>
                <th width="150">Action</th>
            </tr>
        </thead>
        <tbody id="sortableTable">
            <?php $i = 1;
            foreach ($products as $p): ?>
                <tr data-id="<?= $p['id'] ?>">
                    <td>
                        <?= $i++ ?>
                    </td>
                    <td>
                        <?php
                        $images = json_decode($p['images'], true);
                        $firstImage = is_array($images) && !empty($images) ? $images[0] : null;
                        ?>
                        <?php if ($firstImage): ?>
                            <img src="<?= base_url('uploads/products/' . $firstImage) ?>" height="50" width="50"
                                style="object-fit: cover;">
                        <?php else: ?>
                            <div class="bg-secondary text-white text-center" style="width:50px;height:50px;line-height:50px;">
                                <i class="fa fa-image"></i>
                            </div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <strong>
                            <?= htmlspecialchars($p['name']) ?>
                        </strong>
                        <div class="small text-muted">Slug:
                            <?= $p['slug'] ?>
                        </div>
                    </td>
                    <td>
                        <?= htmlspecialchars($p['category_name'] ?? 'Uncategorized') ?>
                    </td>
                    <td>
                        <?php
                        $tags = json_decode($p['tags'], true);
                        if (is_array($tags) && !empty($tags)):
                            foreach ($tags as $tag):
                                ?>
                                <span class="badge badge-info">
                                    <?= htmlspecialchars($tag) ?>
                                </span>
                            <?php
                            endforeach;
                        else:
                            ?>
                            <span class="text-muted">-</span>
                        <?php endif; ?>
                    </td>
                    <td class="drag-handle text-center" style="cursor: move;">
                        <i class="fa fa-arrows-alt"></i>
                        <span class="order-display badge badge-secondary">
                            <?= $p['order'] ?>
                        </span>
                    </td>
                    <td>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input status-toggle" id="status_<?= $p['id'] ?>"
                                data-id="<?= $p['id'] ?>" <?= $p['status'] == 1 ? 'checked' : '' ?>>
                            <label class="custom-control-label" for="status_<?= $p['id'] ?>">
                                <span class="badge <?= $p['status'] == 1 ? 'badge-success' : 'badge-danger' ?>">
                                    <?= $p['status'] == 1 ? 'Active' : 'Inactive' ?>
                                </span>
                            </label>
                        </div>
                    </td>
                    <td>
                        <a href="<?= base_url('admin/products/form/' . $p['id']) ?>" class="btn btn-info btn-sm">
                            <i class="fa fa-edit"></i> Edit
                        </a>
                        <a href="<?= base_url('admin/products/delete/' . $p['id']) ?>"
                            onclick="return confirm('Delete this product?')" class="btn btn-danger btn-sm">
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
        // Status Toggle
        $('.status-toggle').on('change', function () {
            let id = $(this).data('id');
            let $badge = $(this).closest('td').find('.badge');

            $.ajax({
                url: '<?= base_url("admin/products/toggleStatus") ?>',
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

        $('#saveOrderBtn').on('click', function () {
            let orders = {};
            $('#sortableTable tr').each(function (index) {
                let id = $(this).data('id');
                if (id) orders[id] = index;
            });

            $.ajax({
                url: '<?= base_url("admin/products/updateOrder") ?>',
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