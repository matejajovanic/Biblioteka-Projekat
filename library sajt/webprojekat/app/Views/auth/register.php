<?php $old = $_SESSION['old_input'] ?? []; unset($_SESSION['old_input']); ?>
<div class="auth-container">
    <div class="auth-card card card-no-hover">
        <div class="auth-icon">
            <i class="bi bi-person-plus"></i>
        </div>
        <h2>Registracija</h2>

        <form method="POST" action="<?= APP_URL ?>/register" id="registerForm" novalidate>
            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="first_name" class="form-label">Ime *</label>
                    <input type="text" class="form-control" id="first_name" name="first_name" required minlength="2" value="<?= htmlspecialchars($old['first_name'] ?? '') ?>">
                    <div class="invalid-feedback">Ime mora imati najmanje 2 karaktera.</div>
                </div>
                <div class="col-md-6">
                    <label for="last_name" class="form-label">Prezime *</label>
                    <input type="text" class="form-control" id="last_name" name="last_name" required minlength="2" value="<?= htmlspecialchars($old['last_name'] ?? '') ?>">
                    <div class="invalid-feedback">Prezime mora imati najmanje 2 karaktera.</div>
                </div>
            </div>

            <div class="mb-3 mt-3">
                <label for="email" class="form-label">Email adresa *</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" class="form-control" id="email" name="email" required value="<?= htmlspecialchars($old['email'] ?? '') ?>" placeholder="vas@email.com">
                </div>
                <div class="invalid-feedback" id="emailError">Unesite ispravnu email adresu.</div>
            </div>

            <div class="mb-3">
                <label for="phone" class="form-label">Telefon</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                    <input type="tel" class="form-control" id="phone" name="phone" value="<?= htmlspecialchars($old['phone'] ?? '') ?>" placeholder="+381 60 123 4567">
                </div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Lozinka *</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" class="form-control" id="password" name="password" required minlength="8" placeholder="Minimum 8 karaktera">
                    <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password')">
                        <i class="bi bi-eye" id="password-icon"></i>
                    </button>
                </div>
                <div class="invalid-feedback" id="passwordError">Lozinka mora imati najmanje 8 karaktera.</div>
                <div class="form-text" id="passwordStrength"></div>
            </div>

            <div class="mb-4">
                <label for="password_confirm" class="form-label">Potvrdite lozinku *</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                    <input type="password" class="form-control" id="password_confirm" name="password_confirm" required placeholder="Ponovite lozinku">
                </div>
                <div class="invalid-feedback" id="confirmError">Lozinke se ne podudaraju.</div>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2">
                <i class="bi bi-person-plus me-2"></i>Registruj se
            </button>
        </form>

        <hr class="my-4">
        <p class="text-center text-muted mb-0">
            Već imate nalog? <a href="<?= APP_URL ?>/login" class="fw-semibold">Prijavite se</a>
        </p>
    </div>
</div>

<script>
document.getElementById('registerForm').addEventListener('submit', function(e) {
    let valid = true;
    const fields = {
        first_name: document.getElementById('first_name'),
        last_name: document.getElementById('last_name'),
        email: document.getElementById('email'),
        password: document.getElementById('password'),
        password_confirm: document.getElementById('password_confirm')
    };

    // Reset
    Object.values(fields).forEach(f => f.classList.remove('is-invalid'));

    if (fields.first_name.value.trim().length < 2) {
        fields.first_name.classList.add('is-invalid');
        valid = false;
    }
    if (fields.last_name.value.trim().length < 2) {
        fields.last_name.classList.add('is-invalid');
        valid = false;
    }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(fields.email.value)) {
        fields.email.classList.add('is-invalid');
        valid = false;
    }
    if (fields.password.value.length < 8) {
        fields.password.classList.add('is-invalid');
        valid = false;
    }
    if (fields.password.value !== fields.password_confirm.value) {
        fields.password_confirm.classList.add('is-invalid');
        valid = false;
    }

    if (!valid) e.preventDefault();
});

// Password strength indicator
document.getElementById('password').addEventListener('input', function() {
    const val = this.value;
    const el = document.getElementById('passwordStrength');
    if (val.length === 0) { el.textContent = ''; return; }
    let strength = 0;
    if (val.length >= 8) strength++;
    if (/[a-z]/.test(val) && /[A-Z]/.test(val)) strength++;
    if (/\d/.test(val)) strength++;
    if (/[^a-zA-Z\d]/.test(val)) strength++;

    const labels = ['Slaba', 'Slaba', 'Srednja', 'Jaka', 'Veoma jaka'];
    const colors = ['danger', 'danger', 'warning', 'success', 'success'];
    el.innerHTML = '<span class="text-' + colors[strength] + '">Jačina lozinke: ' + labels[strength] + '</span>';
});
</script>
