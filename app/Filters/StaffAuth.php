<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class StaffAuth implements FilterInterface
{
    /**
     * Do whatever processing this filter needs to do.
     * By default it should not return anything during
     * normal execution. However, when an abnormal state
     * is found, it should return an instance of
     * CodeIgniter\HTTP\Response. If it does, script
     * execution will end and that Response will be
     * sent back to the client, allowing for error pages,
     * redirects, etc.
     *
     * @param RequestInterface $request
     * @param array|null       $arguments
     *
     * @return mixed
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/auth/login');
        }

        // Check role if arguments are provided
        if ($arguments) {
            $userRole = strtolower(trim(session()->get('role') ?? ''));
            $hasAccess = false;
            foreach ($arguments as $role) {
                if ($userRole === strtolower(trim($role))) {
                    $hasAccess = true;
                    break;
                }
            }

            if (!$hasAccess) {
                // If they don't have access, redirect to their own dashboard or login
                if ($userRole === 'admin') {
                    return redirect()->to('/admin')->with('error', 'You do not have access to that page.');
                } elseif ($userRole === 'kurir') {
                    return redirect()->to('/kurir')->with('error', 'You do not have access to that page.');
                }
                return redirect()->to('/auth/login');
            }
        }
    }

    /**
     * Allows After filters to inspect and modify the response
     * object as needed. This method does not allow any way
     * to stop execution of other after filters, short of
     * throwing an Exception or Error.
     *
     * @param RequestInterface  $request
     * @param ResponseInterface $response
     * @param array|null        $arguments
     *
     * @return mixed
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        //
    }
}
