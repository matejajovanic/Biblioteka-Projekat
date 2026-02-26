<div class="auth-container">
    <div class="auth-card card card-no-hover">
        <div class="auth-icon">
            <i class="bi bi-person-circle"></i>
        </div>
        <h2>Prijava</h2>

        <form method="POST" action="<?= APP_URL ?>/login" id="loginForm" novalidate>
            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">

            <div class="mb-3">
                <label for="email" class="form-label">Email adresa</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" class="form-control" id="email" name="email" required placeholder="vas@email.com">
                </div>
                <div class="invalid-feedback" id="emailError"></div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Lozinka</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" class="form-control" id="password" name="password" required placeholder="Unesite lozinku">
                    <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password')">
                        <i class="bi bi-eye" id="password-icon"></i>
                    </button>
                </div>
                <div class="invalid-feedback" id="passwordError"></div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <a href="<?= APP_URL ?>/forgot-password" class="small">Zaboravili ste lozinku?</a>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2">
                <i class="bi bi-box-arrow-in-right me-2"></i>Prijavi se
            </button>
        </form>

        <hr class="my-4">
        <p class="text-center text-muted mb-0">
            Nemate nalog? <a href="<?= APP_URL ?>/register" class="fw-semibold">Registrujte se</a>
        </p>
    </div>
</div>

<script>
document.getElementById('loginForm').addEventListener('submit', function(e) {
    let valid = true;
    const email = document.getElementById('email');
    const password = document.getElementById('password');

    // Reset
    email.classList.remove('is-invalid');
    password.classList.remove('is-invalid');

    if (!email.value || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) {
        email.classList.add('is-invalid');
        document.getElementById('emailError').textContent = 'Unesite ispravnu email adresu.';
        valid = false;
    }

    if (!password.value) {
        password.classList.add('is-invalid');
        document.getElementById('passwordError').textContent = 'Unesite lozinku.';
        valid = false;
    }

    if (!valid) e.preventDefault();
});
</script>
