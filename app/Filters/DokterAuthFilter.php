<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Penjaga halaman dokter (/dokter/*): hanya dokter yang sudah login
 * lewat /login-dokter yang boleh masuk. Session admin TIDAK berlaku
 * di sini — admin yang belum login sebagai dokter diarahkan ke
 * halaman login dokter juga.
 */
class DokterAuthFilter implements FilterInterface
{
    /**
     * Sebelum request dijalankan, periksa status login dokter.
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('isDokterLoggedIn')) {
            $path = $request->getUri()->getPath();

            // Jika ini request API atau AJAX, kembalikan JSON HTTP 401 Unauthorized
            if (strpos($path, 'api/') !== false || $request->isAJAX()) {
                $response = service('response');
                return $response->setJSON([
                    'status'   => 401,
                    'error'    => 401,
                    'messages' => [
                        'error' => 'Sesi Anda telah berakhir atau Anda belum login sebagai dokter. Silakan login kembali.'
                    ]
                ])->setStatusCode(401);
            }

            // Jika ini request halaman web biasa, alihkan ke halaman login dokter
            return redirect()->to(base_url('login-dokter'))->with('error', 'Silakan login sebagai dokter terlebih dahulu untuk mengakses halaman ini.');
        }
    }

    /**
     * Setelah request selesai dijalankan.
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak melakukan tindakan apa-apa
    }
}
