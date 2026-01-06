<!DOCTYPE html>
<?php $this->view('includes/header')?>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log Masuk | Kew. 8 Track</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
            height: 100vh;
            margin: 0;
        }

        .split-container {
            display: flex;
            height: 100vh;
            overflow: hidden;
        }

        /* Left Side: Branding & Image */
        .brand-section {
            flex: 1.2;
            background: linear-gradient(rgba(0, 51, 102, 0.85), rgba(0, 51, 102, 0.85)),
                                url('<?php echo ASSETS; ?>/background.jpg');            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 60px;
            color: white;
        }

        .brand-logo {
            width: 80px;
            margin-bottom: 2rem;
        }

        .system-title {
            font-weight: 700;
            font-size: 2.2rem;
            line-height: 1.2;
            max-width: 500px;
            text-transform: uppercase;
        }

        /* Right Side: Login Form */
        .login-section {
            flex: 0.8;
            background: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
        }

        .login-card {
            width: 100%;
            max-width: 400px;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.9rem;
            color: #495057;
        }

        .form-control {
            padding: 0.75rem 1rem;
            border-radius: 8px;
        }

        .btn-primary {
            background-color: #0056b3;
            border: none;
            padding: 0.75rem;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            background-color: #004494;
            transform: translateY(-1px);
        }

        .secondary-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .btn-outline-secondary {
            flex: 1;
            font-size: 0.85rem;
            border-radius: 8px;
        }

        /* Mobile Adjustments */
        @media (max-width: 992px) {
            .brand-section {
                display: none; /* Hide image side on mobile for better UX */
            }
            .login-section {
                flex: 1;
            }
        }
    </style>
</head>
<body>
    <div class="split-container">
        <div class="brand-section">
            <img src="https://upload.wikimedia.org/wikipedia/commons/2/26/Coat_of_arms_of_Malaysia.svg" alt="Logo" class="brand-logo">
            <h1 class="system-title">
                Kew. 8 Track
            </h1>
            <h2>Sistem Pemantauan Pergerakan Penyata Perubahan Mengenai Pendapatan Seseorang Pegawai (Kew. 8)</h2>
            <p class="mt-4 opacity-75">Jabatan Perkhidmatan Awam</p>
        </div>

        <div class="login-section">
            <div class="login-card">
                <h2 class="fw-bold mb-4">Log Masuk</h2>
                <form method="post">
                  <?php if(!empty($errors)): ?>
                          <div class="alert alert-danger border-0 shadow-sm" style="font-size: 0.85rem;">
                              <i class="bi bi-exclamation-triangle-fill me-2"></i>
                              <?php echo implode('<br>', $errors); ?>
                          </div>
                  <?php endif; ?>
                    <div class="mb-3">
                        <label for="ic" class="form-label">Kad Pengenalan</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-person"></i></span>
                            <input type="text" class="form-control border-start-0 bg-light" id="ic" placeholder="Cth: 880601102890" name="mykad" maxlength="12">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label">Kata Laluan</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock"></i></span>
                            <input type="password" class="form-control border-start-0 border-end-0 bg-light" id="password" placeholder="••••••••" name="password">
                            <span class="input-group-text bg-light border-start-0" style="cursor: pointer;" onclick="togglePassword()">
                                <i class="bi bi-eye" id="toggleIcon"></i>
                            </span>
                        </div>

                    </div>

                    <button type="submit" class="btn btn-primary w-100 mb-3">Log Masuk</button>

                    <div class="secondary-actions">
                        <a href="reset_password" class="btn btn-outline-secondary">Reset Kata Laluan</a>
                        <a href="register" class="btn btn-outline-secondary">Pendaftaran Baru</a>
                    </div>
                </form>

                <div class="text-center mt-5">
                    <small class="text-muted">Bantuan? <a href="#" class="text-decoration-none">Hubungi Pentadbir Sistem</a></small>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordField = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                toggleIcon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                passwordField.type = 'password';
                toggleIcon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        }
    </script>

</body>
<?php $this->view('includes/footer')?>
</html>
