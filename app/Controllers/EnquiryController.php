<?php
namespace App\Controllers;

use App\Models\ContactEnqModel;
use App\Models\ProductEnquiryModel;
use App\Models\CareerApplicationModel;

class EnquiryController extends BaseController
{
    public function ContactEnquiry()
    {
        helper(['form', 'email']);

        // Validation rules
        $rules = [
            'full_name' => 'required|min_length[3]|max_length[100]',
            'email' => 'required|valid_email',
            'phone_code' => 'required',
            'phone' => 'required|numeric|min_length[8]|max_length[15]',
            'company' => 'permit_empty|max_length[255]',
            'message' => 'required|min_length[10]|max_length[5000]'
        ];

        // Custom error messages
        $messages = [
            'full_name' => [
                'required' => 'Full name is required',
                'min_length' => 'Name must be at least 3 characters',
                'max_length' => 'Name cannot exceed 100 characters'
            ],
            'email' => [
                'required' => 'Email address is required',
                'valid_email' => 'Please enter a valid email address'
            ],
            'phone_code' => [
                'required' => 'Please select country code'
            ],
            'phone' => [
                'required' => 'Phone number is required',
                'numeric' => 'Phone number must contain only digits',
                'min_length' => 'Phone number must be at least 8 digits',
                'max_length' => 'Phone number cannot exceed 15 digits'
            ],
            'message' => [
                'required' => 'Message is required',
                'min_length' => 'Message must be at least 10 characters',
                'max_length' => 'Message cannot exceed 5000 characters'
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Please fix the following errors:')
                ->with('errors', $this->validator->getErrors());
        }

        // Get form data
        $phoneCode = $this->request->getPost('phone_code');
        $phone = $this->request->getPost('phone');
        $fullPhone = $phoneCode . ' ' . $phone;

        // Get IP address
        $ipAddress = $this->request->getIPAddress();

        // Prepare data for database
        $data = [
            'full_name' => strip_tags(trim($this->request->getPost('full_name'))),
            'email' => strip_tags(trim($this->request->getPost('email'))),
            'phone_code' => strip_tags($phoneCode),
            'phone' => strip_tags($phone),
            'company' => strip_tags(trim($this->request->getPost('company'))),
            'message' => strip_tags(trim($this->request->getPost('message'))),
            'status' => 0,
            'ip_address' => $ipAddress
        ];

        $model = new ContactEnqModel();

        if ($model->insert($data)) {
            $fullName = $data['full_name'];

            // User email message
            $userMessage = "
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Thank You for Contacting Atoot Ply</title>
                    <style>
                        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                        .header { background: #FDD17C; padding: 20px; text-align: center; }
                        .content { padding: 20px; background: #f9f9f9; }
                        .footer { background: #333; color: #fff; padding: 15px; text-align: center; font-size: 12px; }
                        .btn { display: inline-block; background: #FDD17C; color: #000; padding: 10px 20px; text-decoration: none; border-radius: 5px; }
                    </style>
                </head>
                <body>
                    <div class='container'>
                        <div class='header'>
                            <h2>Atoot Ply</h2>
                        </div>
                        <div class='content'>
                            <h3>Dear {$fullName},</h3>
                            <p>Thank you for reaching out to Atoot Ply. We have received your message and our team will get back to you within 24 hours.</p>
                            <p><strong>Your Enquiry Details:</strong></p>
                            <p><strong>Name:</strong> " . esc($data['full_name']) . "</p>
                            <p><strong>Email:</strong> " . esc($data['email']) . "</p>
                            <p><strong>Phone:</strong> " . esc($fullPhone) . "</p>
                            " . (!empty($data['company']) ? "<p><strong>Company:</strong> " . esc($data['company']) . "</p>" : "") . "
                            <p><strong>Message:</strong><br>" . nl2br(esc($data['message'])) . "</p>
                            <p>We value your trust and assure you of the best service.</p>
                            <p>Best Regards,<br><strong>Team Atoot Ply</strong></p>
                        </div>
                        <div class='footer'>
                            <p>&copy; " . date('Y') . " Atoot Ply. All rights reserved.</p>
                        </div>
                    </div>
                </body>
                </html>
            ";

            // Admin email message
            $adminMessage = "
                <!DOCTYPE html>
                <html>
                <head>
                    <title>New Contact Enquiry - Atoot Ply</title>
                    <style>
                        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                        .header { background: #FDD17C; padding: 20px; text-align: center; }
                        .content { padding: 20px; background: #f9f9f9; }
                        .info-box { background: #fff; padding: 15px; border-left: 4px solid #FDD17C; margin: 10px 0; }
                    </style>
                </head>
                <body>
                    <div class='container'>
                        <div class='header'>
                            <h2>New Contact Enquiry Received</h2>
                        </div>
                        <div class='content'>
                            <div class='info-box'>
                                <p><strong>Name:</strong> " . esc($data['full_name']) . "</p>
                                <p><strong>Email:</strong> " . esc($data['email']) . "</p>
                                <p><strong>Phone:</strong> " . esc($fullPhone) . "</p>
                                " . (!empty($data['company']) ? "<p><strong>Company:</strong> " . esc($data['company']) . "</p>" : "") . "
                                <p><strong>Date:</strong> " . date('Y-m-d H:i:s') . "</p>
                                <p><strong>Message:</strong><br>" . nl2br(esc($data['message'])) . "</p>
                            </div>
                            <p><a href='" . base_url('admin/enquiries/' . $model->getInsertID()) . "' class='btn'>View Enquiry</a></p>
                        </div>
                    </div>
                </body>
                </html>
            ";

            // Send emails (make sure email helper is configured)
            $adminEmail = getenv('ADMIN_EMAIL') ?: 'development@signtific.co.in';
            $userEmailSent = send_email($data['email'], 'Thank You for Contacting Atoot Ply', $userMessage);
            $adminEmailSent = send_email($adminEmail, 'New Contact Enquiry - ' . $data['full_name'], $adminMessage);

            if ($userEmailSent && $adminEmailSent) {
                return redirect()->to(base_url('thankyou'))->with('success', 'Your message has been sent successfully! We will get back to you soon.');
            } else {
                return redirect()->to(base_url('thankyou'))->with('success', 'Your enquiry has been submitted successfully! We will contact you soon.');
            }
        } else {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Something went wrong. Please try again later.');
        }
    }
    // Footer Quick Enquiry
    public function quickEnquiry()
    {
        helper(['form', 'email']);

        // Validation rules
        $rules = [
            'first_name' => 'required|min_length[2]|max_length[100]',
            'last_name' => 'permit_empty|max_length[100]',
            'email' => 'required|valid_email',
            'phone' => 'required|numeric|min_length[8]|max_length[15]'
        ];

        $messages = [
            'first_name' => [
                'required' => 'First name is required',
                'min_length' => 'Name must be at least 2 characters'
            ],
            'email' => [
                'required' => 'Email address is required',
                'valid_email' => 'Please enter a valid email address'
            ],
            'phone' => [
                'required' => 'Phone number is required',
                'numeric' => 'Phone number must contain only digits',
                'min_length' => 'Phone number must be at least 8 digits',
                'max_length' => 'Phone number cannot exceed 15 digits'
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()
                ->withInput()
                ->with('footer_error', 'Please fill all required fields correctly.')
                ->with('footer_errors', $this->validator->getErrors());
        }

        $fullName = trim($this->request->getPost('first_name') . ' ' . trim($this->request->getPost('last_name')));

        // Get IP address
        $ipAddress = $this->request->getIPAddress();

        // Prepare data for database
        $data = [
            'full_name' => strip_tags($fullName),
            'email' => strip_tags(trim($this->request->getPost('email'))),
            'phone_code' => '+91',
            'phone' => strip_tags(trim($this->request->getPost('phone'))),
            'company' => null,
            'message' => 'Quick enquiry from footer form. Customer requested a callback.',
            'status' => 0,
            'ip_address' => $ipAddress,
            'source' => 'footer_quick_enquiry'
        ];

        $model = new ContactEnqModel();

        if ($model->insert($data)) {
            // Admin email message
            $adminMessage = "
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Quick Enquiry - Atoot Ply</title>
                    <style>
                        body { font-family: Arial, sans-serif; line-height: 1.6; }
                        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                        .header { background: #FDD17C; padding: 20px; text-align: center; }
                        .content { padding: 20px; background: #f9f9f9; }
                        .info-box { background: #fff; padding: 15px; border-left: 4px solid #FDD17C; margin: 10px 0; }
                    </style>
                </head>
                <body>
                    <div class='container'>
                        <div class='header'>
                            <h2>New Quick Enquiry Received</h2>
                        </div>
                        <div class='content'>
                            <div class='info-box'>
                                <p><strong>Name:</strong> " . esc($fullName) . "</p>
                                <p><strong>Email:</strong> " . esc($data['email']) . "</p>
                                <p><strong>Phone:</strong> +91 " . esc($data['phone']) . "</p>
                                <p><strong>Source:</strong> Footer Quick Enquiry Form</p>
                                <p><strong>IP Address:</strong> " . esc($ipAddress) . "</p>
                                <p><strong>Date:</strong> " . date('Y-m-d H:i:s') . "</p>
                            </div>
                            <p>This customer requested a callback. Please contact them as soon as possible.</p>
                        </div>
                    </div>
                </body>
                </html>
            ";

            $adminEmail = getenv('ADMIN_EMAIL') ?: 'development@signtific.co.in';
            send_email($adminEmail, 'Quick Enquiry - ' . $fullName, $adminMessage);

            return redirect()->back()
                ->with('footer_success', 'Thank you! We will contact you shortly.');
        } else {
            return redirect()->back()
                ->withInput()
                ->with('footer_error', 'Something went wrong. Please try again.');
        }
    }

    // Product Enquiry Form Submission
    public function productEnquiry()
    {
        helper(['form', 'email']);

        // Validation rules
        $rules = [
            'product_id' => 'required|numeric',
            'product_name' => 'required',
            'product_slug' => 'required',
            'full_name' => 'required|min_length[2]|max_length[100]',
            'email' => 'required|valid_email',
            'phone' => 'required|numeric|min_length[8]|max_length[15]',
            'message' => 'permit_empty|max_length[1000]'
        ];

        $messages = [
            'full_name' => [
                'required' => 'Full name is required',
                'min_length' => 'Name must be at least 2 characters'
            ],
            'email' => [
                'required' => 'Email address is required',
                'valid_email' => 'Please enter a valid email address'
            ],
            'phone' => [
                'required' => 'Phone number is required',
                'numeric' => 'Phone number must contain only digits',
                'min_length' => 'Phone number must be at least 8 digits',
                'max_length' => 'Phone number cannot exceed 15 digits'
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()
                ->withInput()
                ->with('enquiry_error', 'Please fill all required fields correctly.')
                ->with('enquiry_errors', $this->validator->getErrors());
        }

        // Get form data
        $productId = $this->request->getPost('product_id');
        $productName = $this->request->getPost('product_name');
        $productSlug = $this->request->getPost('product_slug');
        $fullName = $this->request->getPost('full_name');
        $email = $this->request->getPost('email');
        $phone = $this->request->getPost('phone');
        $message = $this->request->getPost('message');

        // Get IP address
        $ipAddress = $this->request->getIPAddress();

        // Prepare data for database
        $data = [
            'product_id' => $productId,
            'product_name' => strip_tags($productName),
            'product_slug' => strip_tags($productSlug),
            'full_name' => strip_tags(trim($fullName)),
            'email' => strip_tags(trim($email)),
            'phone' => strip_tags(trim($phone)),
            'message' => strip_tags(trim($message)),
            'status' => 0,
            'ip_address' => $ipAddress
        ];

        $model = new ProductEnquiryModel();

        if ($model->insert($data)) {
            // Admin email message
            $adminMessage = "
                <!DOCTYPE html>
                <html>
                <head>
                    <title>New Product Enquiry - " . esc($productName) . "</title>
                    <style>
                        body { font-family: Arial, sans-serif; line-height: 1.6; }
                        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                        .header { background: #FDD17C; padding: 20px; text-align: center; }
                        .content { padding: 20px; background: #f9f9f9; }
                        .info-box { background: #fff; padding: 15px; border-left: 4px solid #FDD17C; margin: 10px 0; }
                        .product-detail { background: #fff3e0; padding: 10px; border-radius: 8px; }
                    </style>
                </head>
                <body>
                    <div class='container'>
                        <div class='header'>
                            <h2>New Product Enquiry Received</h2>
                        </div>
                        <div class='content'>
                            <div class='product-detail'>
                                <h3>Product Details:</h3>
                                <p><strong>Product Name:</strong> " . esc($productName) . "</p>
                                <p><strong>Product URL:</strong> <a href='" . base_url('product/' . $productSlug) . "'>View Product</a></p>
                            </div>
                            
                            <div class='info-box'>
                                <h3>Customer Details:</h3>
                                <p><strong>Name:</strong> " . esc($fullName) . "</p>
                                <p><strong>Email:</strong> " . esc($email) . "</p>
                                <p><strong>Phone:</strong> " . esc($phone) . "</p>
                                " . (!empty($message) ? "<p><strong>Message:</strong><br>" . nl2br(esc($message)) . "</p>" : "") . "
                                <p><strong>IP Address:</strong> " . esc($ipAddress) . "</p>
                                <p><strong>Date:</strong> " . date('Y-m-d H:i:s') . "</p>
                            </div>
                            
                            <p><a href='" . base_url('admin/product-enquiries/' . $model->getInsertID()) . "' style='background:#FDD17C; padding:10px 20px; text-decoration:none; color:#000; border-radius:5px;'>View Enquiry</a></p>
                        </div>
                    </div>
                </body>
                </html>
            ";

            // User confirmation email
            $userMessage = "
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Enquiry Received - Atoot Ply</title>
                    <style>
                        body { font-family: Arial, sans-serif; line-height: 1.6; }
                        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                        .header { background: #FDD17C; padding: 20px; text-align: center; }
                        .content { padding: 20px; background: #f9f9f9; }
                    </style>
                </head>
                <body>
                    <div class='container'>
                        <div class='header'>
                            <h2>Thank You for Your Interest!</h2>
                        </div>
                        <div class='content'>
                            <h3>Dear " . esc($fullName) . ",</h3>
                            <p>Thank you for your enquiry about <strong>" . esc($productName) . "</strong>.</p>
                            <p>Our team has received your request and will get back to you within 24 hours with the best quote and product details.</p>
                            <p>If you have any urgent requirements, please feel free to call us at +91-9044144999.</p>
                            <p>Best Regards,<br><strong>Team Atoot Ply</strong></p>
                        </div>
                    </div>
                </body>
                </html>
            ";

            $adminEmail = getenv('ADMIN_EMAIL') ?: 'development@signtific.co.in';
            send_email($adminEmail, 'Product Enquiry - ' . $productName . ' - ' . $fullName, $adminMessage);
            send_email($email, 'Thank You for Your Enquiry - Atoot Ply', $userMessage);

            return redirect()->to(base_url('thankyou'))
                ->with('enquiry_success', 'Thank you! Your enquiry has been sent successfully. We will contact you shortly.');
        } else {
            return redirect()->back()
                ->withInput()
                ->with('enquiry_error', 'Something went wrong. Please try again later.');
        }
    }
    public function ThankYou()
    {
        $uri = service('uri');
        $slug = $uri->getTotalSegments() > 0 ? $uri->getSegment($uri->getTotalSegments()) : '';

        // Fetch meta datas
        $metaModel = new \App\Models\Head_model();
        $meta = $metaModel->getMetaBySlug($slug);

        // Set meta data
        $data['meta_title'] = $meta && !empty($meta['meta_title']) ? $meta['meta_title'] : 'Default Title';
        $data['meta_desc'] = $meta && !empty($meta['meta_desc']) ? $meta['meta_desc'] : 'Default Description';
        $data['google_analytics'] = $meta['google_analytics'] ?? '';
        $data['fb_pixel'] = $meta['fb_pixel'] ?? '';
        $data['additional_script'] = $meta['additional_script'] ?? '';

        return view('templates/front_common/main_head', $data)
            . view('public/pages/thankyou', $data)
            . view('templates/front_common/main_footer');
    }
}
