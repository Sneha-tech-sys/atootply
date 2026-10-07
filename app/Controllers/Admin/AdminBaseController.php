<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * Class AdminBaseController
 *
 * Provides defense-in-depth security verification for all Admin controllers.
 */
class AdminBaseController extends BaseController
{
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        $session = session();
        $isLoggedIn = $session->has('is_logged_in') 
            && $session->get('is_logged_in') === true 
            && $session->has('user_id');

        if (!$isLoggedIn) {
            $isAjax = $this->request->isAJAX() 
                || strpos($this->request->getHeaderLine('Accept'), 'application/json') !== false
                || strpos($this->request->getHeaderLine('X-Requested-With'), 'XMLHttpRequest') !== false;

            if ($isAjax) {
                $this->response->setStatusCode(401)->setJSON([
                    'success' => false,
                    'status'  => 'error',
                    'message' => 'Unauthorized. Please login to proceed.'
                ])->send();
                exit;
            }

            header('Location: ' . base_url('admin/login'));
            exit;
        }
    }
}
