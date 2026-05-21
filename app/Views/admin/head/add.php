<?= view('admin/common/form-header') ?>
<form action="../head" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="row clearfix">
        <div class="col-sm-12">
            <div class="form-group">
                <input type="input" name="name" class="form-control" value="<?= set_value('name') ?>"
                    placeholder="Name" />
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group">
                <input type="input" name="slug" class="form-control" value="<?= set_value('slug') ?>"
                    placeholder="Slug" />
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group">
                <input type="input" name="meta_title" class="form-control" value="<?= set_value('meta_title') ?>"
                    placeholder="Meta Title" />
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group">
                <div class="form-line">
                    <small id="fileHelp" class="form-text text-muted">Meta Descriptions</small>
                    <textarea rows="4" name="meta_desc" class="form-control no-resize" id="meta_desc"
                        placeholder="Please type hospital overview..."><?= set_value('meta_desc') ?></textarea>
                </div>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group">
                <div class="form-line">
                    <small id="fileHelp" class="form-text text-muted">Google Analytics</small>
                    <textarea rows="4" name="google_analytics" class="form-control no-resize" id="google_analytics"
                        placeholder="Please type hospital overview..."><?= set_value('google_analytics') ?></textarea>
                </div>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group">
                <div class="form-line">
                    <small id="fileHelp" class="form-text text-muted">FB Pixel Code</small>
                    <textarea rows="4" name="fb_pixel" class="form-control no-resize" id="fb_pixel"
                        placeholder="Please type hospital overview..."><?= set_value('fb_pixel') ?></textarea>
                </div>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="form-group">
                <div class="form-line">
                    <small id="fileHelp" class="form-text text-muted">Additional Script</small>
                    <textarea rows="4" name="additional_script" class="form-control no-resize" id="additional_script"
                        placeholder="Please type hospital overview..."><?= set_value('additional_script') ?></textarea>
                </div>
            </div>
        </div>
    </div><br>



    <div class="row clearfix">
        <div class="col-sm-12">
            <div class="form-group">
                <button type="submit" name="submit"
                    class="btn btn-raised btn-default waves-effect btn-round">Submit</button>
            </div>
        </div>
    </div>
</form>
<?= view('admin/common/form-footer') ?>