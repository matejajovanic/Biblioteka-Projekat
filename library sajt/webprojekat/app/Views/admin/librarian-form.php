<?php $old = $_SESSION['old_input'] ?? []; unset($_SESSION['old_input']); ?>
<div class="container my-5">
    <div class="row">
        <div class="col-lg-3 col-md-4">
            <?php include VIEWS_PATH . '/partials/admin-sidebar.php'; ?>
        </div>
        <div class="col-lg-9 col-md-8">
            <h1 class="mb-4"><i class="bi bi-person-plus me-2"></i>Dodaj bibliotekara</h1>

            <div class="card card-no-hover">
                <div class="card-body p-4">
                    <form method="POST" action="<?= APP_URL ?>/admin/librarians/add" id="librarianForm" novalidate>
                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Ime *</label>
                                <input type="text" class="form-control" name="first_name" required minlength="2" value="<?= htmlspecialchars($old['first_name'] ?? '') ?>">
                                <div class="invalid-feedback">Ime je obavezno.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Prezime *</label>
                                <input type="text" class="form-control" name="last_name" required minlength="2" value="<?= htmlspecialchars($old['last_name'] ?? '') ?>">
                                <div class="invalid-feedback">Prezime je obavezno.</div>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Email *</label>
                                <input type="email" class="form-control" name="email" required value="<?= htmlspecialchars($old['email'] ?? '') ?>">
                                <div class="invalid-feedback">Unesite ispravnu email adresu.</div>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Lozinka *</label>
                                <input type="password" class="form-control" name="password" required minlength="8">
                                <div class="invalid-feedback">Lozinka mora imati najmanje 8 karaktera.</div>
                            </div>
                        </div>

                        <div class="mt-4 d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-2"></i>Dodaj bibliotekara
                            </button>
                            <a href="<?= APP_URL ?>/admin/librarians" class="btn btn-outline-secondary">Otkaži</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('librarianForm').addEventListener('submit', function(e) {
    let valid = true;
    this.querySelectorAll('[required]').forEach(field => {
        field.classList.remove('is-invalid');
        if (!field.value.trim()) { field.classList.add('is-invalid'); valid = false; }
        if (field.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(field.value)) { field.classList.add('is-invalid'); valid = false; }
        if (field.type === 'password' && field.value.length < 8) { field.classList.add('is-invalid'); valid = false; }
    });
    if (!valid) e.preventDefault();
});
</script>
