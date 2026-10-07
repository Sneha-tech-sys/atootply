<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AdminAuthFilter implements FilterInterface
{
    /**
     * Check if user is authenticated before allowing access to admin routes.
     *
     * @param RequestInterface $request
     * @param array|null $arguments
     * @return \CodeIgniter\HTTP\ResponseInterface|void
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        $isLoggedIn = $session->has('is_logged_in') 
            && $session->get('is_logged_in') === true 
            && $session->has('user_id');

        if (!$isLoggedIn) {
            // Check if this is an AJAX or JSON request
            $isAjax = $request->isAJAX() 
                || strpos($request->getHeaderLine('Accept'), 'application/json') !== false
                || strpos($request->getHeaderLine('X-Requested-With'), 'XMLHttpRequest') !== false;

            if ($isAjax) {
                return service('response')
                    ->setStatusCode(401)
                    ->setJSON([
                        'success' => false,
                        'status'  => 'error',
                        'message' => 'Unauthorized access. Please log in to proceed.'
                    ]);
            }

            // Redirect unauthenticated web user to login page
            return redirect()->to('/admin/login')->with('error', 'Access restricted. Please login with admin credentials.');
        }
    }

    /**
     * Enforce cache control headers on protected admin pages to prevent caching.
     *
     * @param RequestInterface $request
     * @param ResponseInterface $response
     * @param array|null $arguments
     * @return void
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        $response->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0, post-check=0, pre-check=0');
        $response->setHeader('Pragma', 'no-cache');
        $response->setHeader('Expires', 'Sat, 26 Jul 1997 05:00:00 GMT');
        $response->setHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->setHeader('X-Content-Type-Options', 'nosniff');
    }
}
