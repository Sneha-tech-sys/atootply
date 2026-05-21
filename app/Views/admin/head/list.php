<?= view('admin/common/table-header', ['title' => $title]) ?>
<a href="head/add"><button style="background: #e31e24;" class="btn btn-raised btn-primary waves-effect btn-round">Add
        New</button></a>
<table class="table table-bordered table-striped table-hover dataTable js-exportable">
    <thead>
        <tr>
            <th>No.</th>
            <th>Name</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>

        <?php
        if (!empty($head) && is_array($head)):
            $i = 1;
            foreach ($head as $head_item):
                ?>
                <tr>
                    <td><?= $i; ?></td>
                    <td><?= esc($head_item['name']) ?></td>

                    <td>
                        <a href="head/<?= esc($head_item['id']); ?>">
                            <button class="btn btn-raised btn-primary waves-effect btn-round">Edit</button>
                        </a>
                    </td>
                </tr>

                <?php
                $i++;
            endforeach;
        else:
            ?>

            <h3>No team</h3>

            <p>Unable to find any news for you.</p>

        <?php endif ?>
    </tbody>
</table>

<?= view('admin/common/table-footer') ?>