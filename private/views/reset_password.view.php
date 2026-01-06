<!DOCTYPE html>
<?php $this->view('includes/header')?>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Kata Laluan | Kew. 8 Track</title>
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
                        url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?q=80&w=2070&auto=format&fit=crop'); /* Replace with actual building image */
            background-size: cover;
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

        .login-section {
            flex: 0.8;
            background: white;
            display: flex;
            flex-direction: column;
            justify-content: flex-start; /* Tukar dari center ke flex-start supaya scroll bermula dari atas */
            align-items: center;
            padding: 60px 40px; /* Tambah padding atas/bawah */
            overflow-y: auto;   /* Ini akan membolehkan scroll jika borang panjang */
            height: 100vh;      /* Pastikan ia mengikut ketinggian penuh skrin */
       }

       .login-card {
           width: 100%;
           max-width: 400px;
           margin-bottom: 50px;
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

        /* Styling specifically for the password reset container */
        .reset-container {
            min-height: 80vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .password-card {
            max-width: 450px;
            width: 100%;
            border: none;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }
        .requirement-list { font-size: 0.85rem; list-style: none; padding-left: 0; }
        .requirement-list li { color: #8a8d91; display: flex; align-items: center; margin-bottom: 6px; }
        .requirement-list li.met { color: #198754; }
        .requirement-list i { margin-right: 10px; font-size: 1rem; }
        .strength-meter { height: 6px; border-radius: 10px; background-color: #e9ecef; margin: 10px 0 5px 0; overflow: hidden; }
        .strength-bar { height: 100%; width: 0%; transition: all 0.4s ease; }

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
                <h2 class="fw-bold mb-4">Reset Kata Laluan</h2>

                <form  method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kata Laluan Baru</label>
                        <div class="position-relative">
                            <input type="password" name="password" id="newPassword"
                                   class="form-control text-dark"
                                   placeholder="Kata laluan baru"
                                   style="padding-right: 45px !important; color: #000 !important; background: #fff !important;">

                            <button type="button" id="toggleNew"
                                    style="position: absolute; right: 5px; top: 50%; transform: translateY(-50%);
                                           border: none; background: transparent; z-index: 10; cursor: pointer;">
                                <i class="fa fa-eye text-secondary"></i>
                            </button>
                        </div>
                        <div class="strength-meter">
                            <div id="strengthBar" class="strength-bar"></div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <small id="strengthText" class="text-muted" style="font-size: 0.75rem;">Kekuatan: Tiada</small>
                            <small id="capsWarning" class="text-danger d-none" style="font-size: 0.75rem;"><i class="bi bi-exclamation-triangle"></i> Caps Lock Aktif</small>
                        </div>
                    </div>

                    <ul class="requirement-list mb-4 bg-light p-3 rounded shadow-sm border">
                        <li id="charMin"><i class="bi bi-circle"></i> Min. 8 Aksara</li>
                        <li id="hasNum"><i class="bi bi-circle"></i> Mengandungi Nombor</li>
                        <li id="hasUpper"><i class="bi bi-circle"></i> Mengandungi Huruf Besar</li>
                        <li id="hasSpecial"><i class="bi bi-circle"></i> Mengandungi Aksara Khas</li>
                    </ul>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Sahkan Kata Laluan Baru</label>
                        <div class="position-relative">
                            <input type="password" name="retype_password" id="confirmPassword"
                                   class="form-control text-dark"
                                   placeholder="Ulang kata laluan baru"
                                   style="padding-right: 45px !important; color: #000 !important; background: #fff !important;">

                            <button type="button" id="toggleConfirm"
                                    style="position: absolute; right: 5px; top: 50%; transform: translateY(-50%);
                                           border: none; background: transparent; z-index: 10; cursor: pointer;">
                                <i class="fa fa-eye text-secondary"></i>
                            </button>
                        </div>
                        <div id="matchText" class="mt-2 small d-none"></div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 fw-bold shadow-sm" id="submitBtn" disabled>
                        Simpan
                    </button>
                </form>

                <div class="text-center mt-5">
                    <small class="text-muted">Bantuan? <a href="#" class="text-decoration-none">Hubungi Pentadbir Sistem</a></small>
                </div>
            </div>
        </div>
    </div>

</body>
<?php $this->view('includes/footer')?>
</html>

<script>
    // Note: Assuming Bootstrap 5 JS and Icons are loaded in your header.php
    const newPass = document.getElementById('newPassword');
    const confPass = document.getElementById('confirmPassword');
    const strengthBar = document.getElementById('strengthBar');
    const strengthText = document.getElementById('strengthText');
    const submitBtn = document.getElementById('submitBtn');
    const capsWarning = document.getElementById('capsWarning');

    const requirements = {
        charMin: { regex: /.{8,}/, el: document.getElementById('charMin') },
        hasNum: { regex: /[0-9]/, el: document.getElementById('hasNum') },
        hasUpper: { regex: /[A-Z]/, el: document.getElementById('hasUpper') },
        hasSpecial: { regex: /[!@#$%^&*(),.?":{}|<>]/, el: document.getElementById('hasSpecial') }
    };

    function setupToggle(btnId, inputId) {
        document.getElementById(btnId).addEventListener('click', function() {
            const input = document.getElementById(inputId);
            const icon = this.querySelector('i');
            input.type = input.type === 'password' ? 'text' : 'password';
            icon.classList.toggle('bi-eye');
            icon.classList.toggle('bi-eye-slash');
        });
    }
    setupToggle('toggleNew', 'newPassword');
    setupToggle('toggleConfirm', 'confirmPassword');

    newPass.addEventListener('keyup', (e) => {
        if (e.getModifierState('CapsLock')) capsWarning.classList.remove('d-none');
        else capsWarning.classList.add('d-none');
    });

    newPass.addEventListener('input', () => {
        const val = newPass.value;
        let metCount = 0;

        Object.keys(requirements).forEach(key => {
            const met = requirements[key].regex.test(val);
            const el = requirements[key].el;
            const icon = el.querySelector('i');
            if (met) {
                el.classList.add('met');
                icon.className = 'bi bi-check-circle-fill';
                metCount++;
            } else {
                el.classList.remove('met');
                icon.className = 'bi bi-circle';
            }
        });

        const colors = ['#e9ecef', '#dc3545', '#ffc107', '#0dcaf0', '#198754'];
        const texts = ['Tiada', 'Sangat Lemah', 'Sederhana', 'Kuat', 'Sangat Kuat'];
        strengthBar.style.width = (metCount * 25) + '%';
        strengthBar.style.backgroundColor = colors[metCount];
        strengthText.innerText = 'Kekuatan: ' + texts[metCount];

        validateMatch();
    });

    function validateMatch() {
        const matchText = document.getElementById('matchText');
        const isMatch = newPass.value === confPass.value && confPass.value !== '';
        const allMet = Object.keys(requirements).every(key => requirements[key].regex.test(newPass.value));

        if (confPass.value === '') {
            matchText.classList.add('d-none');
        } else if (isMatch) {
            matchText.innerText = '✓ Kata laluan sepadan';
            matchText.className = 'mt-2 small text-success';
            matchText.classList.remove('d-none');
        } else {
            matchText.innerText = '✗ Kata laluan tidak sepadan';
            matchText.className = 'mt-2 small text-danger';
            matchText.classList.remove('d-none');
        }

        submitBtn.disabled = !(isMatch && allMet);
    }

    confPass.addEventListener('input', validateMatch);
</script>
