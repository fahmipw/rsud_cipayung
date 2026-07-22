<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class PasienAuthFilter implements FilterInterface
{
    /**
     * Sebelum request dijalankan, periksa status login session pasien.
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        if (!session()->get('isPatientLoggedIn')) {
            $path = $request->getUri()->getPath();
            
            // Jika ini request API atau AJAX, kembalikan JSON HTTP 401 Unauthorized
            if (strpos($path, 'api/') !== false || $request->isAJAX()) {
                $response = service('response');
                return $response->setJSON([
                    'status'   => 401,
                    'error'    => 401,
                    'messages' => [
                        'error' => 'Sesi Anda telah berakhir atau Anda belum login sebagai pasien. Silakan login kembali.'
                    ]
                ])->setStatusCode(401);
            }

            // Jika ini request halaman web biasa, alihkan ke halaman login pasien
            return redirect()->to(base_url('pasien/login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses portal pasien.');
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
