<?= view('admin/common/table-header', ['title' => $title]) ?>
<a href="<?= base_url('admin/banners/form') ?>" class="btn btn-primary mb-3">Add Banner</a>

<table class="table table-bordered table-striped table-hover dataTable">
    <tr>
        <th>#</th>
        <th>Banner Image</th>
        <th>Title</th>
        <th>Tag</th>
        <th>Status</th>
        <th>Order</th>
        <th>Action</th>
    </tr>

    <?php $i = 1;
    foreach ($banners as $b): ?>
        <tr>
            <td>
                <?= $i++ ?>
            </td>
            <td>
                <?php if ($b['banner']): ?>
                    <img src="<?= base_url('uploads/banners/' . $b['banner']) ?>" height="50">
                <?php endif; ?>
            </td>
            <td>
                <?= $b['title'] ?>
            </td>
            <td>
                <?= $b['tag'] ?>
            </td>
            <td>
                <?= $b['status'] == 1 ? '<span class="badge badge-success">Active</span>' : '<span class="badge badge-danger">Inactive</span>' ?>
            </td>
            <td>
                <?= $b['order'] ?>
            </td>
            <td>
                <a href="<?= base_url('admin/banners/form/' . $b['id']) ?>" class="btn btn-info btn-sm">Edit</a>
                <a href="<?= base_url('admin/banners/delete/' . $b['id']) ?>" onclick="return confirm('Delete?')"
                    class="btn btn-danger btn-sm">Delete</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
<?= view('admin/common/table-footer') ?>