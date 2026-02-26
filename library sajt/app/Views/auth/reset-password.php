<div class="auth-container">
    <div class="auth-card card card-no-hover">
        <div class="auth-icon">
            <i class="bi bi-shield-lock"></i>
        </div>
        <h2>Nova lozinka</h2>

        <form method="POST" action="<?= APP_URL ?>/reset-password" id="resetForm" novalidate>
            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
            <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">

            <div class="mb-3">
                <label for="password" class="form-label">Nova lozinka</label>
                <input type="password" class="form-control" id="password" name="password" required minlength="8" placeholder="Minimum 8 karaktera">
                <div class="invalid-feedback">Lozinka mora imati najmanje 8 karaktera.</div>
            </div>

            <div class="mb-4">
                <label for="password_confirm" class="form-label">Potvrdite lozinku</label>
                <input type="password" class="form-control" id="password_confirm" name="password_confirm" required placeholder="Ponovite lozinku">
                <div class="invalid-feedback">Lozinke se ne podudaraju.</div>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2">
                <i class="bi bi-check-lg me-2"></i>Promeni lozinku
            </button>
        </form>
    </div>
</div>

<script>
document.getElementById('resetForm').addEventListener('submit', function(e) {
    let valid = true;
    const pw = document.getElementById('password');
    const pw2 = document.getElementById('password_confirm');
    pw.classList.remove('is-invalid');
    pw2.classList.remove('is-invalid');

    if (pw.value.length < 8) { pw.classList.add('is-invalid'); valid = false; }
    if (pw.value !== pw2.value) { pw2.classList.add('is-invalid'); valid = false; }
    if (!valid) e.preventDefault();
});
</script>
