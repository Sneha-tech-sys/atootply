<?= view('admin/common/table-header', ['title' => $title]) ?>

<!-- Section Heading Form -->
<!-- <div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Section Heading</h5>
    </div>
    <div class="card-body">
        <form action="<?= base_url('admin/precision/update-section') ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= $section['id'] ?>">
            <div class="row">
                <div class="col-md-10">
                    <input type="text" class="form-control" name="heading"
                        value="<?= htmlspecialchars($section['heading']) ?>" required>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Update Heading</button>
                </div>
            </div>
        </form>
    </div>
</div> -->

<!-- Add New Tab Button -->
<div class="mb-3">
    <a href="<?= base_url('admin/precision/add-tab') ?>" class="btn btn-success">
        <i class="fa fa-plus"></i> Add New Tab
    </a>
    <button id="saveOrderBtn" class="btn btn-warning" style="display:none;">Save Order</button>
</div>

<!-- Tabs List -->
<div class="card">
    <div class="card-header bg-info text-white">
        <h5 class="mb-0">Precision Tabs</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th width="30">#</th>
                        <th>Tab Name</th>
                        <th>Image</th>
                        <th>Description</th>
                        <th>Order</th>
                        <th>Status</th>
                        <th>Points</th>
                        <th width="150">Action</th>
                    </tr>
                </thead>
                <tbody id="sortableTable">
                    <?php $i = 1;
                    foreach ($tabs as $tab): ?>
                        <tr data-id="<?= $tab['id'] ?>">
                            <td><?= $i++ ?></td>
                            <td><strong><?= htmlspecialchars($tab['tab_name']) ?></strong></td>
                            <td>
                                <?php if (!empty($tab['image']) && file_exists('uploads/precision/' . $tab['image'])): ?>
                                    <img src="<?= base_url('uploads/precision/' . $tab['image']) ?>" height="50" width="70"
                                        style="object-fit: cover;">
                                <?php else: ?>
                                    <span class="text-muted">No Image</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars(substr($tab['description'], 0, 80)) ?>...</td>
                            <td class="drag-handle text-center" style="cursor: move;">
                                <i class="fa fa-arrows-alt"></i> <span class="order-display"><?= $tab['order'] ?></span>
                            </td>
                            <td>
                                <span class="badge <?= $tab['status'] == 1 ? 'bg-success' : 'bg-danger' ?>">
                                    <?= $tab['status'] == 1 ? 'Active' : 'Inactive' ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?= base_url('admin/precision/edit-tab/' . $tab['id']) ?>"
                                    class="btn btn-sm btn-info">
                                    <i class="fa fa-list"></i> Manage Points (<?= count($tab['points']) ?>)
                                </a>
                            </td>
                            <td>
                                <a href="<?= base_url('admin/precision/edit-tab/' . $tab['id']) ?>"
                                    class="btn btn-sm btn-warning">
                                    <i class="fa fa-edit"></i> Edit
                                </a>
                                <a href="<?= base_url('admin/precision/delete-tab/' . $tab['id']) ?>"
                                    onclick="return confirm('Delete this tab? All points will be deleted!')"
                                    class="btn btn-sm btn-danger">
                                    <i class="fa fa-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= view('admin/common/table-footer') ?>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script>
    $(document).ready(function () {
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
                url: '<?= base_url("admin/precision/update-order") ?>',
                type: 'POST',
                data: { orders: orders },
                dataType: 'json',
                success: function (response) {
                    if (response.success) {
                        toastr.success('Order updated successfully');
                        $('#saveOrderBtn').hide();
                    }
                }
            });
        });
    });
</script>