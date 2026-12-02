<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Akun Pasien | Fahmi-Klinik</title>

    <!-- Google Fonts - Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --primary-color: #0d9488;
            --primary-hover: #0f766e;
            --secondary-color: #6366f1;
            --bg-dark: #0f172a;
            --card-glass: rgba(255, 255, 255, 0.08);
            --card-border: rgba(255, 255, 255, 0.12);
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: radial-gradient(circle at 10% 20%, rgb(15, 23, 42) 0%, rgb(30, 41, 59) 90.1%);
            color: #f8fafc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-x: hidden;
            position: relative;
            padding: 40px 0;
        }

        /* Abstract Glowing Orbs in Background */
        .glow-orb-1 {
            position: absolute;
            width: 350px;
            height: 350px;
            border-radius: 50%;
            background: rgba(13, 148, 136, 0.15);
            filter: blur(80px);
            top: -5%;
            right: 5%;
            z-index: 0;
            pointer-events: none;
        }

        .glow-orb-2 {
            position: absolute;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: rgba(99, 102, 241, 0.12);
            filter: blur(100px);
            bottom: -10%;
            left: 5%;
            z-index: 0;
            pointer-events: none;
        }

        /* Glassmorphism Card */
        .register-card {
            background: var(--card-glass);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--card-border);
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            z-index: 10;
            width: 100%;
            max-width: 520px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .register-card:hover {
            box-shadow: 0 30px 60px -10px rgba(13, 148, 136, 0.1);
        }

        .register-logo {
            background-color: var(--primary-color);
            color: white;
            width: 54px;
            height: 54px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px auto;
            font-size: 1.6rem;
            box-shadow: 0 10px 20px -5px rgba(13, 148, 136, 0.4);
        }

        .register-title {
            font-weight: 700;
            font-size: 1.5rem;
            letter-spacing: -0.5px;
            color: #ffffff;
            text-align: center;
            margin-bottom: 6px;
        }

        .register-subtitle {
            font-size: 0.9rem;
            color: #94a3b8;
            text-align: center;
            margin-bottom: 30px;
        }

        /* Form Custom Controls */
        .form-label {
            font-weight: 500;
            font-size: 0.85rem;
            color: #cbd5e1;
            margin-bottom: 6px;
        }

        .input-group-custom {
            position: relative;
            margin-bottom: 20px;
        }

        .input-group-custom i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            font-size: 1.1rem;
            z-index: 10;
            transition: color 0.2s ease;
        }

        .form-control-custom {
            background: rgba(15, 23, 42, 0.6);
            border: 1.5px solid rgba(255, 255, 255, 0.08);
            border-radius: 12px;
            padding: 12px 16px 12px 46px;
            color: #ffffff;
            font-size: 0.95rem;
            transition: all 0.2s ease;
            width: 100%;
        }

        .form-control-custom:focus {
            background: rgba(15, 23, 42, 0.8);
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(13, 148, 136, 0.2);
            color: #ffffff;
        }

        .form-control-custom:focus+i {
            color: var(--primary-color);
        }

        .form-control-custom::placeholder {
            color: #475569;
        }

        /* Password Visibility Toggle */
        .toggle-password {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            cursor: pointer;
            z-index: 10;
            transition: color 0.2s ease;
        }

        .toggle-password:hover {
            color: #ffffff;
        }

        /* Buttons */
        .btn-teal {
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 12px 20px;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.2s ease;
            width: 100%;
            margin-top: 10px;
            box-shadow: 0 4px 12px rgba(13, 148, 136, 0.2);
        }

        .btn-teal:hover {
            background-color: var(--primary-hover);
            color: white;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(13, 148, 136, 0.3);
        }

        .btn-teal:active {
            transform: translateY(0);
        }

        /* Link Custom */
        .link-custom {
            color: #38bdf8;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.85rem;
            transition: color 0.2s ease;
        }

        .link-custom:hover {
            color: #7dd3fc;
            text-decoration: underline;
        }

        .register-footer {
            margin-top: 30px;
            font-size: 0.8rem;
            color: #475569;
            text-align: center;
        }

        .required-star {
            color: #ef4444;
        }
    </style>
</head>

<body>

    <div class="glow-orb-1"></div>
    <div class="glow-orb-2"></div>

    <div class="container d-flex justify-content-center align-items-center">
        <div class="register-card shadow-lg">

            <div class="register-logo">
                <i class="bi bi-person-plus-fill"></i>
            </div>

            <h4 class="register-title">Registrasi Portal Pasien</h4>
            <p class="register-subtitle">Lengkapi formulir untuk membuat akun pasien</p>

            <form id="register-form" method="post" novalidate>
                <div class="row">
                    <!-- Column 1: Akun Kredensial -->
                    <div class="col-md-12">
                        <h6 class="mb-3 text-teal border-bottom pb-2"
                            style="font-size: 0.9rem; letter-spacing: 0.5px; text-transform: uppercase; color: var(--primary-color);">
                            Data Akun Baru</h6>
                    </div>

                    <div class="col-md-6 mb-1">
                        <label for="username" class="form-label">Username <span class="required-star">*</span></label>
                        <div class="input-group-custom">
                            <input type="text" class="form-control-custom" id="username" name="username"
                                placeholder="Contoh: budisatria" required>
                            <i class="bi bi-person"></i>
                        </div>
                    </div>

                    <div class="col-md-6 mb-1">
                        <label for="email" class="form-label">Email <span class="required-star">*</span></label>
                        <div class="input-group-custom">
                            <input type="email" class="form-control-custom" id="email" name="email"
                                placeholder="Contoh: budi@gmail.com" required>
                            <i class="bi bi-envelope"></i>
                        </div>
                    </div>

                    <div class="col-md-12 mb-1">
                        <label for="password" class="form-label">Password <span class="required-star">*</span></label>
                        <div class="input-group-custom">
                            <input type="password" class="form-control-custom" id="password" name="password"
                                placeholder="Minimal 6 karakter" required>
                            <i class="bi bi-lock"></i>
                            <span class="toggle-password" id="toggle-pwd-btn">
                                <i class="bi bi-eye" id="eye-icon"></i>
                            </span>
                        </div>
                    </div>

                    <!-- Column 2: Data Medis / Personal -->
                    <div class="col-md-12 mt-2">
                        <h6 class="mb-3 text-teal border-bottom pb-2"
                            style="font-size: 0.9rem; letter-spacing: 0.5px; text-transform: uppercase; color: var(--primary-color);">
                            Data Identitas Medis</h6>
                    </div>

                    <div class="col-md-12 mb-1">
                        <label for="nama_pasien" class="form-label">Nama Lengkap Pasien <span
                                class="required-star">*</span></label>
                        <div class="input-group-custom">
                            <input type="text" class="form-control-custom" id="nama_pasien" name="nama_pasien"
                                placeholder="Masukkan nama lengkap sesuai KTP" required>
                            <i class="bi bi-person-badge"></i>
                        </div>
                    </div>

                    <div class="col-md-6 mb-1">
                        <label for="nik" class="form-label">NIK (No. KTP) <span class="required-star">*</span></label>
                        <div class="input-group-custom">
                            <input type="text" class="form-control-custom" id="nik" name="nik" maxlength="16"
                                placeholder="16 digit NIK" required>
                            <i class="bi bi-card-list"></i>
                        </div>
                    </div>

                    <div class="col-md-6 mb-1">
                        <label for="no_rm" class="form-label">No. Rekam Medis <span
                                class="text-white-50">(Opsional)</span></label>
                        <div class="input-group-custom">
                            <input type="text" class="form-control-custom" id="no_rm" name="no_rm"
                                placeholder="Contoh: RM-00129">
                            <i class="bi bi-heart-pulse"></i>
                        </div>
                    </div>
                </div>

                <!-- Info Box -->
                <div class="p-3 mb-4 rounded-3 border d-flex gap-2 text-start"
                    style="background: rgba(13, 148, 136, 0.08); border-color: rgba(13, 148, 136, 0.2) !important;">
                    <i class="bi bi-info-circle fs-5 mt-1" style="color: var(--primary-color);"></i>
                    <small class="text-muted" style="font-size: 0.8rem; color: #cbd5e1 !important; line-height: 1.4;">
                        Jika Anda sudah pernah berobat, silakan masukkan <strong>NIK</strong> Anda. Sistem akan
                        mendeteksi rekam medis Anda secara otomatis. Jika Anda adalah pasien baru, sistem akan
                        membuatkan nomor Rekam Medis (RM) baru untuk Anda.
                    </small>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-teal" id="btn-register-submit">
                    Daftar Akun <i class="bi bi-person-plus ms-1"></i>
                </button>
            </form>

            <div class="mt-4 text-center">
                <a href="<?= base_url('pasien/login') ?>" class="link-custom">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Halaman Login
                </a>
            </div>

            <div class="register-footer">
                &copy; 2026 Fahmi-Klinik. Keamanan Terproteksi.
            </div>

        </div>
    </div>

    <!-- AJAX Registration Logic -->
    <script>
        const REGISTER_API_URL = '<?= base_url("pasien/register") ?>';
        const CSRF_TOKEN = '<?= csrf_hash() ?>';
        const LOGIN_PAGE_URL = '<?= base_url("pasien/login") ?>';

        const registerForm = document.getElementById('register-form');
        const usernameInput = document.getElementById('username');
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        const namaInput = document.getElementById('nama_pasien');
        const nikInput = document.getElementById('nik');
        const noRmInput = document.getElementById('no_rm');
        const btnSubmit = document.getElementById('btn-register-submit');
        const togglePwdBtn = document.getElementById('toggle-pwd-btn');
        const eyeIcon = document.getElementById('eye-icon');

        // Fallback jika CDN SweetAlert2 gagal dimuat: jangan sampai seluruh
        // script mati dan form jatuh ke submit biasa (password bisa bocor
        // ke URL lewat GET). Notifikasi jadi alert() biasa sampai CDN pulih.
        if (typeof Swal === 'undefined') {
            window.Swal = {
                mixin: () => ({ fire: (o) => { if (o && o.title) alert(o.title); } }),
                fire: (o) => { const t = (typeof o === 'object' && o) ? (o.title || o.text || '') : o; if (t) alert(t); return Promise.resolve({ isConfirmed: true }); },
                stopTimer: () => {},
                resumeTimer: () => {}
            };
        }

        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
        });

        // Toggle Password visibility
        togglePwdBtn.addEventListener('click', () => {
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('bi-eye');
                eyeIcon.classList.add('bi-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('bi-eye-slash');
                eyeIcon.classList.add('bi-eye');
            }
        });

        // Filter NIK input to numbers only
        nikInput.addEventListener('input', (e) => {
            e.target.value = e.target.value.replace(/[^0-9]/g, '');
        });

        // Submit form handler
        registerForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            const username = usernameInput.value.trim();
            const email = emailInput.value.trim();
            const password = passwordInput.value.trim();
            const nama_pasien = namaInput.value.trim();
            const nik = nikInput.value.trim();
            const no_rm = noRmInput.value.trim();

            if (!username || !email || !password || !nama_pasien || !nik) {
                Toast.fire({
                    icon: 'warning',
                    title: 'Harap isi semua field bertanda bintang (*)'
                });
                return;
            }

            if (nik.length !== 16) {
                Toast.fire({
                    icon: 'warning',
                    title: 'NIK harus tepat 16 digit angka'
                });
                return;
            }

            if (password.length < 6) {
                Toast.fire({
                    icon: 'warning',
                    title: 'Password minimal 6 karakter'
                });
                return;
            }

            btnSubmit.disabled = true;
            const originalContent = btnSubmit.innerHTML;
            btnSubmit.innerHTML = `
                <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
                Memproses Pendaftaran...
            `;

            try {
                const response = await fetch(REGISTER_API_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    body: JSON.stringify({
                        username, email, password, nama_pasien, nik, no_rm
                    })
                });

                const result = await response.json();

                if (response.ok || response.status === 201) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Pendaftaran Berhasil!',
                        text: result.message,
                        confirmButtonColor: '#0d9488'
                    }).then(() => {
                        window.location.href = LOGIN_PAGE_URL;
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Registrasi Gagal',
                        text: result.message || 'Silakan cek kembali inputan Anda.',
                        confirmButtonColor: '#dc2626'
                    });
                }
            } catch (error) {
                console.error('Registration error:', error);
                Toast.fire({
                    icon: 'error',
                    title: 'Gagal terhubung dengan server.'
                });
            } finally {
                btnSubmit.disabled = false;
                btnSubmit.innerHTML = originalContent;
            }
        });
    </script>
</body>

</html>