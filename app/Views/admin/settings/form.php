<?= view('admin/common/form-header', ['title' => $title]) ?>

<form method="post" action="<?= base_url('admin/settings/save') ?>" enctype="multipart/form-data" id="settingsForm">
    <input type="hidden" name="old_header_logo" value="<?= $row['header_logo'] ?? '' ?>">
    <input type="hidden" name="old_footer_logo" value="<?= $row['footer_logo'] ?? '' ?>">
    <input type="hidden" name="old_favicon" value="<?= $row['favicon'] ?? '' ?>">
    
    <?php for($i = 1; $i <= 4; $i++): ?>
        <input type="hidden" name="old_usp_icon_<?= $i ?>" value="<?= $row["usp_icon$i"] ?? '' ?>">
    <?php endfor; ?>

    <!-- Logos Section -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Logo & Favicon</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label>Header Logo</label>
                        <input type="file" class="form-control" name="header_logo" accept="image/*">
                        <small class="text-muted">Recommended size: 200x60px (PNG, JPG, SVG)</small>
                        <?php if(!empty($row['header_logo'])): ?>
                            <div class="mt-2">
                                <img src="<?= base_url('uploads/settings/' . $row['header_logo']) ?>" height="50" class="img-thumbnail">
                                <div class="mt-1">
                                    <label class="text-danger">
                                        <input type="checkbox" name="remove_header_logo" value="1"> Remove current logo
                                    </label>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label>Footer Logo</label>
                        <input type="file" class="form-control" name="footer_logo" accept="image/*">
                        <small class="text-muted">Recommended size: 200x60px (PNG, JPG, SVG)</small>
                        <?php if(!empty($row['footer_logo'])): ?>
                            <div class="mt-2">
                                <img src="<?= base_url('uploads/settings/' . $row['footer_logo']) ?>" height="50" class="img-thumbnail">
                                <div class="mt-1">
                                    <label class="text-danger">
                                        <input type="checkbox" name="remove_footer_logo" value="1"> Remove current logo
                                    </label>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label>Favicon</label>
                        <input type="file" class="form-control" name="favicon" accept="image/x-icon,image/png">
                        <small class="text-muted">Recommended: 32x32px or 16x16px (ICO, PNG)</small>
                        <?php if(!empty($row['favicon'])): ?>
                            <div class="mt-2">
                                <img src="<?= base_url('uploads/settings/' . $row['favicon']) ?>" height="32" class="img-thumbnail">
                                <div class="mt-1">
                                    <label class="text-danger">
                                        <input type="checkbox" name="remove_favicon" value="1"> Remove current favicon
                                    </label>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tikkers Section -->
    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">Ticker / Marquee Text</h5>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label>Ticker Items (one per line)</label>
                <textarea class="form-control" name="tikkers" rows="4" 
                          placeholder="Free Shipping on orders over ₹5000&#10;20% off on first purchase&#10;EMI options available"><?= isset($row['tikkers']) && is_array($row['tikkers']) ? implode("\n", $row['tikkers']) : '' ?></textarea>
                <small class="text-muted">Each line will scroll as a ticker item</small>
            </div>
        </div>
    </div>

    <!-- Contact Information Section -->
    <div class="card mb-4">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0">Contact Information</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Contact Numbers (one per line)</label>
                        <textarea class="form-control" name="contact_numbers" rows="3" 
                                  placeholder="+91 9876543210&#10;+91 9876543211"><?= isset($row['contact_numbers']) && is_array($row['contact_numbers']) ? implode("\n", $row['contact_numbers']) : '' ?></textarea>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Contact Emails (one per line)</label>
                        <textarea class="form-control" name="contact_emails" rows="3" 
                                  placeholder="info@atooply.com&#10;sales@atooply.com"><?= isset($row['contact_emails']) && is_array($row['contact_emails']) ? implode("\n", $row['contact_emails']) : '' ?></textarea>
                    </div>
                </div>
            </div>
            
            <div class="mb-3">
                <label>Contact Address</label>
                <textarea class="form-control" name="contact_address" rows="3"><?= htmlspecialchars($row['contact_address'] ?? '') ?></textarea>
            </div>
            
            <div class="mb-3">
                <label>Business Hours</label>
                <input type="text" class="form-control" name="contact_hours" 
                       value="<?= htmlspecialchars($row['contact_hours'] ?? '') ?>"
                       placeholder="Mon-Sat: 10:00 AM - 7:00 PM, Sunday Closed">
            </div>
        </div>
    </div>

    <!-- Social Links Section -->
    <div class="card mb-4">
        <div class="card-header bg-warning">
            <h5 class="mb-0">Social Media Links</h5>
        </div>
        <div class="card-body">
            <div id="socialLinksContainer">
                <?php
                $socialLinks = $row['social_links'] ?? [];
                $availablePlatforms = [
                    'facebook' => 'Facebook',
                    'instagram' => 'Instagram',
                    'twitter' => 'Twitter/X',
                    'youtube' => 'YouTube',
                    'linkedin' => 'LinkedIn',
                    'pinterest' => 'Pinterest',
                    'tiktok' => 'TikTok',
                    'snapchat' => 'Snapchat',
                    'whatsapp' => 'WhatsApp',
                    'telegram' => 'Telegram'
                ];

                if (!empty($socialLinks) && is_array($socialLinks)):
                    foreach ($socialLinks as $platform => $url):
                        if (array_key_exists($platform, $availablePlatforms)):
                ?>
                        <div class="social-link-row input-group mb-2">
                            <select name="social_platform[]" class="form-control" style="max-width: 150px;">
                                <option value="">Select Platform</option>
                                <?php foreach ($availablePlatforms as $key => $label): ?>
                                    <option value="<?= $key ?>" <?= $platform == $key ? 'selected' : '' ?>><?= $label ?></option>
                                <?php endforeach; ?>
                            </select>
                            <input type="url" name="social_url[]" class="form-control" placeholder="https://..."
                                value="<?= htmlspecialchars($url) ?>" required>
                            <button type="button" class="btn btn-danger" onclick="removeSocialRow(this)">
                                <i class="fa fa-trash"></i>
                            </button>
                        </div>
                <?php
                        endif;
                    endforeach;
                else:
                ?>
                    <div class="social-link-row input-group mb-2">
                        <select name="social_platform[]" class="form-control" style="max-width: 150px;">
                            <option value="">Select Platform</option>
                            <?php foreach ($availablePlatforms as $key => $label): ?>
                                <option value="<?= $key ?>"><?= $label ?></option>
                            <?php endforeach; ?>
                        </select>
                        <input type="url" name="social_url[]" class="form-control" placeholder="https://..." required>
                        <button type="button" class="btn btn-danger" onclick="removeSocialRow(this)">
                            <i class="fa fa-trash"></i>
                        </button>
                    </div>
                <?php endif; ?>
            </div>
            <button type="button" class="btn btn-outline-primary btn-sm mt-2" onclick="addSocialRow()">
                <i class="fa fa-plus"></i> Add Social Link
            </button>
            <small class="text-muted d-block mt-1">Add as many social links as needed. Only added links will be saved.</small>
        </div>
    </div>

    <!-- Locations Section -->
    <div class="card mb-4">
        <div class="card-header bg-danger text-white">
            <h5 class="mb-0">Office Locations</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h6>Location A</h6>
                    <div class="mb-3">
                        <label>Location Name</label>
                        <input type="text" class="form-control" name="loc_name_a" 
                               value="<?= htmlspecialchars($row['loc_name_a'] ?? '') ?>"
                               placeholder="Head Office, Corporate Office, etc.">
                    </div>
                    <div class="mb-3">
                        <label>Address</label>
                        <textarea class="form-control" name="loc_address_a" rows="3"><?= htmlspecialchars($row['loc_address_a'] ?? '') ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Google Map Embed Code</label>
                        <textarea class="form-control" name="loc_map_a" rows="4" 
                                  placeholder="<iframe src='https://www.google.com/maps/embed...'></iframe>"><?= htmlspecialchars($row['loc_map_a'] ?? '') ?></textarea>
                        <small class="text-muted">Paste Google Maps iframe embed code</small>
                    </div>
                </div>
                <div class="col-md-6">
                    <h6>Location B</h6>
                    <div class="mb-3">
                        <label>Location Name</label>
                        <input type="text" class="form-control" name="loc_name_b" 
                               value="<?= htmlspecialchars($row['loc_name_b'] ?? '') ?>"
                               placeholder="Branch Office, Factory, etc.">
                    </div>
                    <div class="mb-3">
                        <label>Address</label>
                        <textarea class="form-control" name="loc_address_b" rows="3"><?= htmlspecialchars($row['loc_address_b'] ?? '') ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Google Map Embed Code</label>
                        <textarea class="form-control" name="loc_map_b" rows="4"><?= htmlspecialchars($row['loc_map_b'] ?? '') ?></textarea>
                        <small class="text-muted">Paste Google Maps iframe embed code</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- USP Section (Unique Selling Points with Image Icons) -->
    <div class="card mb-4">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">USP Section (Why Choose Us)</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <?php for($i = 1; $i <= 4; $i++): ?>
                    <div class="col-md-6">
                        <div class="card mb-3">
                            <div class="card-header bg-light">
                                <strong>USP Item <?= $i ?></strong>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label>Icon Image</label>
                                    <input type="file" class="form-control" name="usp_icon_<?= $i ?>" accept="image/*">
                                    <small class="text-muted">Recommended size: 60x60px (PNG, SVG, JPG)</small>
                                    
                                    <?php if(!empty($row["usp_icon$i"])): ?>
                                        <div class="mt-2 text-center">
                                            <img src="<?= base_url('uploads/settings/usp/' . $row["usp_icon$i"]) ?>" 
                                                 height="60" width="60" style="object-fit: contain;" class="img-thumbnail">
                                            <div class="mt-1">
                                                <label class="text-danger">
                                                    <input type="checkbox" name="remove_usp_icon_<?= $i ?>" value="1"> Remove current icon
                                                </label>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="mb-3">
                                    <label>Title</label>
                                    <input type="text" class="form-control" name="usp_name<?= $i ?>" 
                                           value="<?= htmlspecialchars($row['usp_name' . $i] ?? '') ?>"
                                           placeholder="Free Delivery, Premium Quality, etc.">
                                </div>
                                
                                <div class="mb-3">
                                    <label>Subtitle / Description</label>
                                    <input type="text" class="form-control" name="usp_subname<?= $i ?>" 
                                           value="<?= htmlspecialchars($row['usp_subname' . $i] ?? '') ?>"
                                           placeholder="Pan India delivery available">
                                </div>
                                
                                <!-- Live Preview -->
                                <div class="alert alert-secondary mt-2">
                                    <strong>Preview:</strong>
                                    <div class="d-flex align-items-center mt-2">
                                        <?php if(!empty($row["usp_icon$i"])): ?>
                                            <img src="<?= base_url('uploads/settings/usp/' . $row["usp_icon$i"]) ?>" height="40" class="mr-2">
                                        <?php else: ?>
                                            <div class="bg-light text-center p-2 mr-2" style="width:50px;">
                                                <i class="fa fa-image text-muted"></i>
                                            </div>
                                        <?php endif; ?>
                                        <div>
                                            <strong id="preview_name_<?= $i ?>"><?= htmlspecialchars($row['usp_name' . $i] ?? 'Title') ?></strong>
                                            <br>
                                            <small id="preview_subname_<?= $i ?>"><?= htmlspecialchars($row['usp_subname' . $i] ?? 'Description') ?></small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Details Section</h5>
        </div>
       <div class="card-body">
        <div class="mb-3">
                <label>Footer Brief</label>
                <textarea class="form-control" name="footer_text" id="footer_text" rows="3"><?= htmlspecialchars($row['footer_text'] ?? '') ?></textarea>
            </div>
        
        <div class="mb-3">
                <label>Terms & Conditions</label>
                <textarea class="form-control" name="terms_text" id="terms_text" rows="3"><?= htmlspecialchars($row['terms_text'] ?? '') ?></textarea>
            </div>
       
        <div class="mb-3">
                <label>Privacy Policy</label>
                <textarea class="form-control" name="policy_text" id="policy_text" rows="3"><?= htmlspecialchars($row['policy_text'] ?? '') ?></textarea>
            </div>
      
        <div class="mb-3">
                <label>Refund Policy</label>
                <textarea class="form-control" name="return_text" id="return_text" rows="3"><?= htmlspecialchars($row['return_text'] ?? '') ?></textarea>
            </div>
   
        </div>
    </div>

    <div class="text-center mb-4">
        <button type="submit" class="btn btn-success btn-lg">
            <i class="fa fa-save"></i> Save Settings
        </button>
    </div>
</form>
<script src="https://cdn.ckeditor.com/ckeditor5/38.0.1/classic/ckeditor.js"></script>
<script>
    const secureSettingsEditorConfig = {
        toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', 'insertTable', 'undo', 'redo']
    };
    ClassicEditor.create(document.querySelector('#footer_text'), secureSettingsEditorConfig).catch(error => console.error(error));
    ClassicEditor.create(document.querySelector('#terms_text'), secureSettingsEditorConfig).catch(error => console.error(error));
    ClassicEditor.create(document.querySelector('#policy_text'), secureSettingsEditorConfig).catch(error => console.error(error));
    ClassicEditor.create(document.querySelector('#return_text'), secureSettingsEditorConfig).catch(error => console.error(error));
// Social Links Management
function addSocialRow() {
    const container = document.getElementById('socialLinksContainer');
    const template = `
        <div class="social-link-row input-group mb-2">
            <select name="social_platform[]" class="form-control" style="max-width: 150px;">
                <option value="">Select Platform</option>
                <?php foreach ($availablePlatforms as $key => $label): ?>
                    <option value="<?= $key ?>"><?= $label ?></option>
                <?php endforeach; ?>
            </select>
            <input type="url" name="social_url[]" class="form-control" placeholder="https://..." required>
            <button type="button" class="btn btn-danger" onclick="removeSocialRow(this)">
                <i class="fa fa-trash"></i>
            </button>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', template);
}

function removeSocialRow(button) {
    const container = document.getElementById('socialLinksContainer');
    if (container.children.length > 1) {
        button.closest('.social-link-row').remove();
    } else {
        alert('At least one social link row is required. You can leave fields empty if not needed.');
    }
}

// Live preview for USP items
<?php for($i = 1; $i <= 4; $i++): ?>
    $('input[name="usp_name<?= $i ?>"]').on('keyup', function() {
        $('#preview_name_<?= $i ?>').text($(this).val() || 'Title');
    });
    $('input[name="usp_subname<?= $i ?>"]').on('keyup', function() {
        $('#preview_subname_<?= $i ?>').text($(this).val() || 'Description');
    });
    $('input[name="usp_icon_<?= $i ?>"]').on('change', function(e) {
        if(e.target.files && e.target.files[0]) {
            const reader = new FileReader();
            reader.onload = function(ev) {
                $(this).closest('.card-body').find('.alert-secondary img').attr('src', ev.target.result);
            }.bind(this);
            reader.readAsDataURL(e.target.files[0]);
        }
    });
<?php endfor; ?>

// Image preview for logos
$('input[name="header_logo"]').on('change', function(e) {
    if(e.target.files && e.target.files[0]) {
        const reader = new FileReader();
        reader.onload = function(ev) {
            const preview = $('img[src*="header_logo"]');
            if(preview.length) preview.attr('src', ev.target.result);
        };
        reader.readAsDataURL(e.target.files[0]);
    }
});

$('input[name="footer_logo"]').on('change', function(e) {
    if(e.target.files && e.target.files[0]) {
        const reader = new FileReader();
        reader.onload = function(ev) {
            const preview = $('img[src*="footer_logo"]');
            if(preview.length) preview.attr('src', ev.target.result);
        };
        reader.readAsDataURL(e.target.files[0]);
    }
});


</script>

<style>
.social-link-row .form-control {
    margin-right: 5px;
}
.social-link-row .btn-danger {
    border-radius: 0 4px 4px 0;
}
.alert-secondary img {
    object-fit: contain;
}
.alert {
    color: #333;
}
</style>

<?= view('admin/common/form-footer') ?>