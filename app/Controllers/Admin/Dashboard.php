<?php
namespace App\Controllers\Admin;
use App\Models\ContactEnqModel;
use App\Models\EmailModel;
use App\Models\RatingModel;
use App\Models\CareerApplicationModel;
use App\Controllers\Admin\AdminBaseController;

class Dashboard extends AdminBaseController
{
    public function index()
    {
        helper('text');

        // Check if user is logged in
        $session = session();
        if (!$session->has('is_logged_in') || !$session->get('is_logged_in')) {
            return redirect()->to('/admin/login')->with('error', 'You must be logged in to access the dashboard.');
        }

        $username = $session->get('username');

        // // Contact Enquiries
        // $ContactEnqModel = new ContactEnqModel();
        // $contactEnquiries = $ContactEnqModel->orderBy('id', 'DESC')->findAll();

        // // Career Applications
        // $CareerApplicationModel = new CareerApplicationModel();
        // $careerApplications = $CareerApplicationModel->orderBy('id', 'DESC')->findAll();

        // // Ratings
        // $RatingModel = new RatingModel();
        // $ratings = $RatingModel->orderBy('id', 'DESC')->findAll();

        // // Newsletter Subscriptions
        // $EmailModel = new EmailModel();
        // $newsletterSubscriptions = $EmailModel->orderBy('id', 'DESC')->findAll();


        $data = [
            'title' => 'Dashboard',
            'username' => $username,
            // 'contactEnquiries' => $contactEnquiries,
            // 'careerApplications' => $careerApplications,
            // 'ratings' => $ratings,
            // 'newsletterSubscriptions' => $newsletterSubscriptions,
        ];

        return view('templates/back_common/header', $data)
            . view('admin/dashboard/index', $data)
            . view('templates/back_common/footer');
    }
    public function contact()
    {
        helper('text');
        $contactEnqModel = new ContactEnqModel();
        $contactEnquiries = $contactEnqModel->orderBy('id', 'DESC')->findAll();

        $data = [
            'title' => 'Contact Enquiries',
            'contactEnquiries' => $contactEnquiries,
        ];

        return view('templates/back_common/header', $data)
            . view('admin/enquiry/contact', $data)
            . view('templates/back_common/footer');
    }
    public function career()
    {
        helper('text');
        $careerApplicationModel = new CareerApplicationModel();
        $careerApplications = $careerApplicationModel
            ->select('tbl_career_applications.*, tbl_careers.name as career_name')
            ->join('tbl_careers', 'tbl_careers.id = tbl_career_applications.career_id', 'left')
            ->orderBy('tbl_career_applications.id', 'DESC')
            ->findAll();

        $data = [
            'title' => 'Career Applications',
            'careerApplications' => $careerApplications,
        ];

        return view('templates/back_common/header', $data)
            . view('admin/enquiry/career', $data)
            . view('templates/back_common/footer');
    }
    public function ratings()
    {
        helper('text');
        $ratingModel = new RatingModel();
        $ratings = $ratingModel
            ->select('tbl_rating.*, tbl_products.name as product_name')
            ->join('tbl_products', 'tbl_products.id = tbl_rating.product_id', 'left')
            ->orderBy('tbl_rating.id', 'DESC')
            ->findAll();

        $data = [
            'title' => 'Customer Ratings & Reviews',
            'ratings' => $ratings,
        ];

        return view('templates/back_common/header', $data)
            . view('admin/enquiry/ratings', $data)
            . view('templates/back_common/footer');
    }
    public function newsletter()
    {
        helper('text');
        $emailModel = new EmailModel();
        $newsletterSubscriptions = $emailModel->orderBy('id', 'DESC')->findAll();

        $data = [
            'title' => 'Newsletter Subscriptions',
            'newsletterSubscriptions' => $newsletterSubscriptions,
        ];

        return view('templates/back_common/header', $data)
            . view('admin/enquiry/newsletter', $data)
            . view('templates/back_common/footer');
    }
    // Update status for rating
    public function updateRatingStatus($id, $status)
    {
        $ratingModel = new RatingModel();
        $ratingModel->update($id, ['status' => $status]);
        return redirect()->back()->with('success', 'Rating status updated successfully!');
    }
    // Update status for career application
    public function updateCareerStatus($id, $status)
    {
        $careerModel = new CareerApplicationModel();
        $careerModel->update($id, ['status' => $status]);
        return redirect()->back()->with('success', 'Application status updated successfully!');
    }
    // Delete record
    public function delete($type, $id)
    {
        switch ($type) {
            case 'contact':
                $model = new ContactEnqModel();
                break;
            case 'career':
                $model = new CareerApplicationModel();
                break;
            case 'rating':
                $model = new RatingModel();
                break;
            case 'newsletter':
                $model = new EmailModel();
                break;
            default:
                return redirect()->back()->with('error', 'Invalid request!');
        }

        if ($model->delete($id)) {
            return redirect()->back()->with('success', 'Record deleted successfully!');
        } else {
            return redirect()->back()->with('error', 'Failed to delete record!');
        }
    }
}
