<?= view('admin/common/table-header', ['title' => $title]) ?>

<div class="row mb-3">
    <div class="col-md-6">
        <a href="<?= base_url('admin/testimonials/form') ?>" class="btn btn-primary">
            <i class="fa fa-plus"></i> Add Testimonial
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
                <th>Name & Designation</th>
                <th>Message</th>
                <th width="80">Rating</th>
                <th width="80">Order</th>
                <th width="80">Status</th>
                <th width="120">Action</th>
            </tr>
        </thead>
        <tbody id="sortableTable">
            <?php $i = 1;
            foreach ($testimonials as $t): ?>
                <tr data-id="<?= $t['id'] ?>">
                    <td>
                        <?= $i++ ?>
                    </td>
                    <td>
                        <?php if ($t['image'] && file_exists('uploads/testimonials/' . $t['image'])): ?>
                            <img src="<?= base_url('uploads/testimonials/' . $t['image']) ?>" height="50" width="50"
                                style="object-fit: cover; border-radius: 50%;">
                        <?php else: ?>
                            <div class="bg-secondary text-white text-center rounded-circle"
                                style="width:50px;height:50px;line-height:50px;">
                                <i class="fa fa-user"></i>
                            </div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <strong>
                            <?= htmlspecialchars($t['name']) ?>
                        </strong>
                        <?php if ($t['designation']): ?>
                            <div class="small text-muted">
                                <?= htmlspecialchars($t['designation']) ?>
                            </div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?= htmlspecialchars(substr($t['message'], 0, 100)) ?>
                        <?php if (strlen($t['message']) > 100): ?>
                            <a href="#" class="view-message" data-message="<?= htmlspecialchars($t['message']) ?>">...read
                                more</a>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="rating-stars">
                            <?php
                            // You can add rating field or generate random stars for demo
                            $rating = rand(4, 5);
                            for ($s = 1; $s <= 5; $s++):
                                ?>
                                <i class="fa fa-star <?= $s <= $rating ? 'text-warning' : 'text-muted' ?>"></i>
                            <?php endfor; ?>
                        </div>
                    </td>
                    <td class="drag-handle text-center" style="cursor: move;">
                        <i class="fa fa-arrows-alt"></i>
                        <span class="order-display badge badge-secondary">
                            <?= $t['order'] ?>
                        </span>
                    </td>
                    <td>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input status-toggle" id="status_<?= $t['id'] ?>"
                                data-id="<?= $t['id'] ?>" <?= $t['status'] == 1 ? 'checked' : '' ?>>
                            <label class="custom-control-label" for="status_<?= $t['id'] ?>">
                                <span class="badge <?= $t['status'] == 1 ? 'badge-success' : 'badge-danger' ?>">
                                    <?= $t['status'] == 1 ? 'Active' : 'Inactive' ?>
                                </span>
                            </label>
                        </div>
                    </td>
                    <td>
                        <a href="<?= base_url('admin/testimonials/form/' . $t['id']) ?>" class="btn btn-info btn-sm">
                            <i class="fa fa-edit"></i> Edit
                        </a>
                        <a href="<?= base_url('admin/testimonials/delete/' . $t['id']) ?>"
                            onclick="return confirm('Are you sure you want to delete this testimonial?')"
                            class="btn btn-danger btn-sm">
                            <i class="fa fa-trash"></i> Delete
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>

            <?php if (empty($testimonials)): ?>
                <tr>
                    <td colspan="8" class="text-center text-muted">
                        No testimonials found. <a href="<?= base_url('admin/testimonials/form') ?>">Add your first
                            testimonial</a>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Modal for viewing full message -->
<div class="modal fade" id="messageModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Testimonial Message</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body" id="fullMessage"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<?= view('admin/common/table-footer') ?>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script>
    $(document).ready(function () {
        // View full message
        $('.view-message').on('click', function (e) {
            e.preventDefault();
            $('#fullMessage').text($(this).data('message'));
            $('#messageModal').modal('show');
        });

        // Status Toggle AJAX
        $('.status-toggle').on('change', function () {
            let id = $(this).data('id');
            let $badge = $(this).closest('td').find('.badge');
            let isChecked = $(this).is(':checked');

            $.ajax({
                url: '<?= base_url("admin/testimonials/toggleStatus") ?>',
                type: 'POST',
                data: { id: id },
                dataType: 'json',
                success: function (response) {
                    if (response.success) {
                        if (response.status == 1) {
                            $badge.removeClass('badge-danger').addClass('badge-success').text('Active');
                            toastr.success('Testimonial activated');
                        } else {
                            $badge.removeClass('badge-success').addClass('badge-danger').text('Inactive');
                            toastr.success('Testimonial deactivated');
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
                url: '<?= base_url("admin/testimonials/updateOrder") ?>',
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

    .rating-stars {
        font-size: 12px;
        white-space: nowrap;
    }

    .view-message {
        cursor: pointer;
        color: #007bff;
    }

    .view-message:hover {
        text-decoration: underline;
    }
</style>