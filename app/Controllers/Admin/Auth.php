<?php
namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use App\Models\AdminModel;

class Auth extends BaseController
{
    public function index()
    {
        $session = session();
        if ($session->has('is_logged_in') && $session->get('is_logged_in') && $session->has('user_id')) {
            return redirect()->to('/admin/dashboard');
        }

        // Load the login form view
        return view('admin/auth/login');
    }

    public function validate_credentials()
    {
        // Load the user model
        $model = model(AdminModel::class);

        // Retrieve user credentials from the POST request
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // Validate user credentials
        $user = $model->logdata($username, $password); // Assumes logdata returns user details or false if invalid

        if (is_array($user) && isset($user['id'])) {
            // Fetch user permissions based on role
            $roleId = $user['id']; // Ensure this is available in the user model response

            // Store user data in the session
            $session = session();
            $session->set([
                'username' => $username,
                'is_logged_in' => true,
                'user_id' => $user['id'], // Store user ID for reference
            ]);

            // Redirect to the dashboard after successful login
            return redirect()->to('/admin/dashboard');
        } else {
            // Invalid credentials, redirect back to login with an error message
            return redirect()->to('/admin/login')->with('error', 'Invalid credentials. Please try again.');
        }
    }



    public function logout()
    {
        // Destroy the session data
        $session = session();
        $session->destroy();

        // Redirect to the login page or any other page after logout
        return redirect()->to('/admin/login')->with('success', 'Logged out successfully.');
    }
}
