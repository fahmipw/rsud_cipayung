<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Pasien | Fahmi-Klinik</title>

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
        }

        /* Abstract Glowing Orbs in Background */
        .glow-orb-1 {
            position: absolute;
            width: 350px;
            height: 350px;
            border-radius: 50%;
            background: rgba(13, 148, 136, 0.15);
            filter: blur(80px);
            top: -10%;
            right: 10%;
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
            bottom: -15%;
            left: 10%;
            z-index: 0;
            pointer-events: none;
        }

        /* Glassmorphism Card */
        .login-card {
            background: var(--card-glass);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--card-border);
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            z-index: 10;
            width: 100%;
            max-width: 440px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .login-card:hover {
            box-shadow: 0 30px 60px -10px rgba(13, 148, 136, 0.1);
        }

        .login-logo {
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

        .login-title {
            font-weight: 700;
            font-size: 1.5rem;
            letter-spacing: -0.5px;
            color: #ffffff;
            text-align: center;
            margin-bottom: 6px;
        }

        .login-subtitle {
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

        .login-footer {
            margin-top: 30px;
            font-size: 0.8rem;
            color: #475569;
            text-align: center;
        }
    </style>
</head>

<body>

    <div class="glow-orb-1"></div>
    <div class="glow-orb-2"></div>

    <div class="container d-flex justify-content-center align-items-center">
        <div class="login-card shadow-lg">

            <div class="login-logo">
                <i class="bi bi-person-check-fill"></i>
            </div>

            <h4 class="login-title">Portal Pasien</h4>
            <p class="login-subtitle">Fahmi-Klinik</p>

            <form id="login-form" method="post" novalidate>
                <!-- Username / Email Input -->
                <div class="mb-3">
                    <label for="identifier" class="form-label">Username atau Email</label>
                    <div class="input-group-custom">
                        <input type="text" class="form-control-custom" id="identifier" name="identifier"
                            placeholder="Masukkan username atau email" required>
                        <i class="bi bi-envelope-at"></i>
                    </div>
                </div>

                <!-- Password Input -->
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group-custom">
                        <input type="password" class="form-control-custom" id="password" name="password"
                            placeholder="Masukkan password" autocomplete="current-password" required>
                        <i class="bi bi-lock"></i>
                        <span class="toggle-password" id="toggle-pwd-btn">
                            <i class="bi bi-eye" id="eye-icon"></i>
                        </span>
                    </div>
                </div>

                <!-- Action Links -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <span class="text-muted" style="font-size: 0.85rem;">Belum memiliki akun?</span>
                    <a href="<?= base_url('pasien/register') ?>" class="link-custom">Daftar Akun <i
                            class="bi bi-arrow-right-short"></i></a>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-teal" id="btn-login-submit">
                    Masuk Portal <i class="bi bi-box-arrow-in-right ms-1"></i>
                </button>
            </form>

            <div class="mt-4 text-center">
                <a href="<?= base_url('login') ?>" class="text-white-50 text-decoration-none"
                    style="font-size: 0.8rem;">
                    <i class="bi bi-shield-lock-fill me-1"></i> Masuk sebagai Admin
                </a>
            </div>

            <div class="login-footer">
                &copy; 2026 Fahmi-Klinik. Keamanan Terproteksi.
            </div>

        </div>
    </div>

    <!-- AJAX Login Logic & Notifications -->
    <script>
        const LOGIN_API_URL = '<?= base_url("pasien/login") ?>';
        const CSRF_TOKEN = '<?= csrf_hash() ?>';
        const DASHBOARD_URL = '<?= base_url("pasien/dashboard") ?>';

        const loginForm = document.getElementById('login-form');
        const identifierInput = document.getElementById('identifier');
        const passwordInput = document.getElementById('password');
        const btnSubmit = document.getElementById('btn-login-submit');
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

        // SweetAlert2 Toast configuration
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
        });

        // Trigger SweetAlert2 if flash data has errors/successes
        <?php if (session()->getFlashdata('error')): ?>
            document.addEventListener('DOMContentLoaded', () => {
                Swal.fire({
                    icon: 'warning',
                    title: 'Akses Ditolak!',
                    text: '<?= session()->getFlashdata("error") ?>',
                    confirmButtonColor: '#0d9488'
                });
            });
        <?php endif; ?>

        <?php if (session()->getFlashdata('success')): ?>
            document.addEventListener('DOMContentLoaded', () => {
                Toast.fire({
                    icon: 'success',
                    title: '<?= session()->getFlashdata("success") ?>'
                });
            });
        <?php endif; ?>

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

        // Submit form handler
        loginForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            const identifier = identifierInput.value.trim();
            const password = passwordInput.value.trim();

            if (!identifier || !password) {
                Toast.fire({
                    icon: 'warning',
                    title: 'Username/Email dan password wajib diisi!'
                });
                return;
            }

            btnSubmit.disabled = true;
            const originalContent = btnSubmit.innerHTML;
            btnSubmit.innerHTML = `
                <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
                Memverifikasi...
            `;

            try {
                const response = await fetch(LOGIN_API_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    body: JSON.stringify({ identifier, password })
                });

                const result = await response.json();

                if (response.ok) {
                    Toast.fire({
                        icon: 'success',
                        title: result.message
                    });

                    setTimeout(() => {
                        window.location.href = DASHBOARD_URL;
                    }, 1200);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Login Gagal',
                        text: result.message || 'Kredensial tidak valid.',
                        confirmButtonColor: '#dc2626'
                    });
                }
            } catch (error) {
                console.error('Login error:', error);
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