<!-- Main Content -->
<section class="content home">
    <div class="container-fluid">
        <div class="block-header">
            <div class="row clearfix">
                <div class="col-lg-5 col-md-5 col-sm-12">
                    <h2>Dashboard</h2>
                    <ul class="breadcrumb padding-0">
                        <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>"><i
                                    class="zmdi zmdi-home"></i></a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ul>
                </div>
                <div class="col-lg-7 col-md-7 col-sm-12">
                    <div class="input-group m-b-0">
                        <input type="text" class="form-control" placeholder="Search...">
                        <span class="input-group-addon">
                            <i class="zmdi zmdi-search"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row clearfix">
            <!-- Contact Enquiries Table -->
        </div>
    </div>
</section>

<!-- Contact Enquiry Modal -->
<div class="modal fade" id="contactEnquiryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Contact Enquiry Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered">
                    <tr>
                        <th>Full Name:</th>
                        <td id="contact_name"></td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td id="contact_email"></td>
                    </tr>
                    <tr>
                        <th>Phone:</th>
                        <td id="contact_phone"></td>
                    </tr>
                    <tr>
                        <th>Message:</th>
                        <td id="contact_message" style="white-space: pre-wrap;"></td>
                    </tr>
                    <tr>
                        <th>Received At:</th>
                        <td id="contact_date"></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    // Contact Enquiry View
    function viewContactEnquiry(enquiry) {
        document.getElementById('contact_name').innerHTML = enquiry.full_name;
        document.getElementById('contact_email').innerHTML = enquiry.email;
        document.getElementById('contact_phone').innerHTML = enquiry.phone_code + ' ' + enquiry.phone;
        document.getElementById('contact_message').innerHTML = enquiry.message;
        document.getElementById('contact_date').innerHTML = enquiry.date_added;

        var myModal = new bootstrap.Modal(document.getElementById('contactEnquiryModal'));
        myModal.show();
    }
</script>