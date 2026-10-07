<?php
namespace App\Controllers\Admin;

use App\Controllers\Admin\AdminBaseController;
use App\Models\ProductFaqModel;
use App\Models\ProductModel;

class ProductFaqs extends AdminBaseController
{

    public function index()
    {
        $model = new ProductFaqModel();
        $data['faqs'] = $model->getFaqsWithProduct();
        $data['title'] = 'Manage Product FAQs';
        return view('admin/product_faqs/index', $data);
    }

    public function form($id = null)
    {
        $model = new ProductFaqModel();
        $productModel = new ProductModel();

        $data['row'] = $id ? $model->find($id) : null;
        $data['products'] = $productModel->where('status', 1)->orderBy('name', 'ASC')->findAll();
        $data['title'] = $id ? 'Edit FAQ' : 'Add FAQ';

        // Add "Other" option for general FAQs
        $data['other_option'] = true;

        return view('admin/product_faqs/form', $data);
    }

    public function save()
    {
        $model = new ProductFaqModel();
        $id = $this->request->getPost('id');

        $product_id = $this->request->getPost('product_id');
        // If "other" is selected, set product_id = 0 or NULL for general FAQs
        if ($product_id == 'other') {
            $product_id = 0;
        }

        $data = [
            'product_id' => $product_id,
            'questions' => $this->request->getPost('questions'),
            'answers' => $this->request->getPost('answers'),
            'status' => $this->request->getPost('status'),
            'order' => $this->request->getPost('order')
        ];

        if ($id) {
            $model->update($id, $data);
            $message = 'FAQ updated successfully';
        } else {
            $model->insert($data);
            $message = 'FAQ added successfully';
        }

        return redirect()->to('/admin/product-faqs')->with('message', $message);
    }

    public function delete($id)
    {
        $model = new ProductFaqModel();
        $model->delete($id);
        return redirect()->to('/admin/product-faqs')->with('message', 'FAQ deleted successfully');
    }

    public function toggleStatus()
    {
        $id = $this->request->getPost('id');
        $model = new ProductFaqModel();
        $faq = $model->find($id);

        if ($faq) {
            $newStatus = $faq['status'] == 1 ? 0 : 1;
            $model->update($id, ['status' => $newStatus]);
            return $this->response->setJSON(['success' => true, 'status' => $newStatus]);
        }

        return $this->response->setJSON(['success' => false]);
    }

    public function updateOrder()
    {
        $orders = $this->request->getPost('orders');

        if (is_array($orders)) {
            $model = new ProductFaqModel();
            foreach ($orders as $id => $order) {
                $model->update($id, ['order' => $order]);
            }
            return $this->response->setJSON(['success' => true]);
        }

        return $this->response->setJSON(['success' => false]);
    }

    // Get FAQs for a specific product (AJAX for frontend)
    public function getProductFaqs()
    {
        $product_id = $this->request->getPost('product_id');
        $model = new ProductFaqModel();
        $faqs = $model->where('product_id', $product_id)
            ->orWhere('product_id', 0) // General FAQs
            ->where('status', 1)
            ->orderBy('order', 'ASC')
            ->findAll();

        return $this->response->setJSON(['faqs' => $faqs]);
    }
}