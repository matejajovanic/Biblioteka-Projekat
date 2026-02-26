<div class="auth-container">
    <div class="auth-card card card-no-hover">
        <div class="auth-icon">
            <i class="bi bi-key"></i>
        </div>
        <h2>Zaboravljena lozinka</h2>
        <p class="text-center text-muted mb-4">Unesite vašu email adresu i poslaćemo vam link za promenu lozinke.</p>

        <form method="POST" action="<?= APP_URL ?>/forgot-password" id="forgotForm" novalidate>
            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">

            <div class="mb-4">
                <label for="email" class="form-label">Email adresa</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" class="form-control" id="email" name="email" required placeholder="vas@email.com">
                </div>
                <div class="invalid-feedback">Unesite ispravnu email adresu.</div>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2">
                <i class="bi bi-send me-2"></i>Pošalji link
            </button>
        </form>

        <hr class="my-4">
        <p class="text-center text-muted mb-0">
            <a href="<?= APP_URL ?>/login"><i class="bi bi-arrow-left me-1"></i>Nazad na prijavu</a>
        </p>
    </div>
</div>

<script>
document.getElementById('forgotForm').addEventListener('submit', function(e) {
    const email = document.getElementById('email');
    email.classList.remove('is-invalid');
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) {
        email.classList.add('is-invalid');
        e.preventDefault();
    }
});
</script>
