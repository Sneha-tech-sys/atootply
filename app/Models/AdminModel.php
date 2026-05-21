<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminModel extends Model
{
    protected $table = 'tbl_admin_users';

    protected $primaryKey = 'id';

    protected $allowedFields = ['id', 'name', 'email', 'password', 'status', 'date_added', 'date_modify'];

    public function selectdata($uid = false)
    {
        if ($uid === false) {
            return $this->where('status !=', 'delete')->findAll();
        }

        return $this->where(['id' => $uid])
            ->where('status !=', 'delete')
            ->first();
    }


    public function updatedata($uid, $data)
    {
        return $this->update($uid, $data);
    }

    public function userslist()
    {
        $builder = $this->db->table('users us');
        $builder->select('us.*, r.role_name');
        $builder->join('roles r', 'r.id = us.role_id', 'left'); // Left join to include all users
        return $builder->get()->getResultArray(); // Fetch the result as an array
    }

    public function logdata($username, $password)
    {
        // Retrieve the user by email (username)
        $user = $this->where('email', $username)->first();

        if (!$user) {
            // Optionally log this attempt for auditing
            log_message('error', 'User not found: ' . $username);

            // Return false to indicate login failure without revealing details
            return false;
        }

        // Check if the password matches
        if (isset($user['password']) && password_verify($password, $user['password'])) {
            // Password is correct, return the user data (not just true)
            return $user;
        } else {
            // Optionally log invalid login attempt
            log_message('error', 'Invalid password attempt for user: ' . $username);

            // Return false to indicate login failure
            return false;
        }
    }


}
