<?php $this->view('includes/header')?>
<?php $this->view('includes/nav')?>

<style>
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

<div class="container reset-container" style="margin-top:80px;">
    <div class="card password-card p-4">
        <h4 class="text-center mb-1 fw-bold">Tukar Kata Laluan</h4>
        <p class="text-muted text-center mb-4 small">Sila masukkan kata laluan baru anda di bawah.</p>

				<?php if(!empty($messages)): ?>
    					<?php foreach($messages as $msg): ?>
        						<div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
            							<i class="bi bi-check-circle-fill me-2"></i>
            							<div>
                								<?= $msg ?>
            							</div>
            							<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        						</div>
    					<?php endforeach; ?>
				<?php endif; ?>

				<?php if(!empty($errors)): ?>
    					<?php foreach($errors as $err): ?>
        						<div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
            							<i class="bi bi-exclamation-triangle-fill me-2"></i>
            							<div>
                								<?= $err ?>
            							</div>
            							<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        						</div>
    					<?php endforeach; ?>
			 <?php endif; ?>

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
    </div>
</div>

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

<?php $this->view('includes/footer')?>
