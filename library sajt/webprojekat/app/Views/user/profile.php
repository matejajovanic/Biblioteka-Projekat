<div class="container my-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <h1 class="mb-4"><i class="bi bi-person-circle me-2 text-primary-custom"></i>Moj profil</h1>

            <div class="card card-no-hover">
                <div class="card-body p-4">
                    <form method="POST" action="<?= APP_URL ?>/profile/update" id="profileForm" novalidate>
                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Ime *</label>
                                <input type="text" class="form-control" name="first_name" value="<?= htmlspecialchars($user->first_name) ?>" required minlength="2">
                                <div class="invalid-feedback">Ime mora imati najmanje 2 karaktera.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Prezime *</label>
                                <input type="text" class="form-control" name="last_name" value="<?= htmlspecialchars($user->last_name) ?>" required minlength="2">
                                <div class="invalid-feedback">Prezime mora imati najmanje 2 karaktera.</div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" value="<?= htmlspecialchars($user->email) ?>" disabled>
                            <div class="form-text">Email adresa se ne može promeniti.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Telefon</label>
                            <input type="tel" class="form-control" name="phone" value="<?= htmlspecialchars($user->phone ?? '') ?>">
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Adresa</label>
                            <input type="text" class="form-control" name="address" value="<?= htmlspecialchars($user->address ?? '') ?>">
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-2"></i>Sačuvaj izmene
                        </button>
                    </form>
                </div>
            </div>

            <!-- Promena lozinke - odvojena sekcija sa email verifikacijom -->
            <div class="card card-no-hover mt-4">
                <div class="card-body p-4">
                    <h5 class="mb-3"><i class="bi bi-shield-lock me-2"></i>Promena lozinke</h5>
                    <p class="text-muted small mb-3">Promena lozinke zahteva verifikaciju putem email-a.</p>

                    <div id="passwordStep1">
                        <div class="mb-3">
                            <label class="form-label">Trenutna lozinka</label>
                            <input type="password" class="form-control" id="currentPassword" required>
                        </div>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Nova lozinka</label>
                                <input type="password" class="form-control" id="newPassword" minlength="8" required>
                                <div class="form-text">Najmanje 8 karaktera.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Potvrdite novu lozinku</label>
                                <input type="password" class="form-control" id="newPasswordConfirm" required>
                            </div>
                        </div>

                        <div id="passwordError" class="alert alert-danger d-none"></div>

                        <button type="button" class="btn btn-warning" id="btnSendCode" onclick="sendPasswordCode()">
                            <i class="bi bi-envelope me-2"></i>Pošalji verifikacioni kod
                        </button>
                    </div>

                    <!-- Korak 2: Unos verifikacionog koda -->
                    <div id="passwordStep2" class="d-none">
                        <div class="alert alert-info">
                            <i class="bi bi-envelope-check me-2"></i>
                            Verifikacioni kod je poslat na <strong><?= htmlspecialchars($user->email) ?></strong>.
                            Unesite 6-cifreni kod da biste potvrdili promenu lozinke.
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Verifikacioni kod</label>
                            <input type="text" class="form-control form-control-lg text-center" id="verifyCode"
                                   maxlength="6" pattern="[0-9]{6}" placeholder="000000"
                                   style="letter-spacing: 10px; font-size: 24px; font-weight: bold; max-width: 250px;">
                        </div>

                        <div id="codeError" class="alert alert-danger d-none"></div>

                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-success" id="btnVerifyCode" onclick="verifyCode()">
                                <i class="bi bi-check-circle me-2"></i>Potvrdi i promeni lozinku
                            </button>
                            <button type="button" class="btn btn-outline-secondary" onclick="resetPasswordForm()">
                                <i class="bi bi-arrow-left me-2"></i>Nazad
                            </button>
                        </div>

                        <div class="mt-3">
                            <small class="text-muted">Kod je važeći 10 minuta. </small>
                            <small><a href="#" onclick="sendPasswordCode(); return false;">Pošalji ponovo</a></small>
                        </div>
                    </div>

                    <!-- Korak 3: Uspešna promena -->
                    <div id="passwordStep3" class="d-none">
                        <div class="alert alert-success mb-0">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            <strong>Lozinka je uspešno promenjena!</strong>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card card-no-hover mt-4">
                <div class="card-body p-4">
                    <h5><i class="bi bi-info-circle me-2"></i>Informacije o nalogu</h5>
                    <div class="row mt-3">
                        <div class="col-sm-6 mb-2">
                            <small class="text-muted">Datum registracije</small><br>
                            <strong><?= date('d.m.Y', strtotime($user->created_at)) ?></strong>
                        </div>
                        <div class="col-sm-6 mb-2">
                            <small class="text-muted">Status</small><br>
                            <span class="badge bg-success">Aktivan</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const csrfToken = '<?= $csrf_token ?>';

function sendPasswordCode() {
    const current = document.getElementById('currentPassword').value;
    const newPass = document.getElementById('newPassword').value;
    const confirm = document.getElementById('newPasswordConfirm').value;
    const errorDiv = document.getElementById('passwordError');
    const btn = document.getElementById('btnSendCode');

    errorDiv.classList.add('d-none');

    if (!current || !newPass || !confirm) {
        errorDiv.textContent = 'Sva polja su obavezna.';
        errorDiv.classList.remove('d-none');
        return;
    }
    if (newPass.length < 8) {
        errorDiv.textContent = 'Nova lozinka mora imati najmanje 8 karaktera.';
        errorDiv.classList.remove('d-none');
        return;
    }
    if (newPass !== confirm) {
        errorDiv.textContent = 'Nove lozinke se ne podudaraju.';
        errorDiv.classList.remove('d-none');
        return;
    }

    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Slanje...';

    const formData = new FormData();
    formData.append('csrf_token', csrfToken);
    formData.append('current_password', current);
    formData.append('new_password', newPass);
    formData.append('new_password_confirm', confirm);

    fetch('<?= APP_URL ?>/profile/send-password-code', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-envelope me-2"></i>Pošalji verifikacioni kod';

        if (data.success) {
            document.getElementById('passwordStep1').classList.add('d-none');
            document.getElementById('passwordStep2').classList.remove('d-none');
        } else {
            errorDiv.textContent = data.message;
            errorDiv.classList.remove('d-none');
        }
    })
    .catch(() => {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-envelope me-2"></i>Pošalji verifikacioni kod';
        errorDiv.textContent = 'Greška u komunikaciji sa serverom.';
        errorDiv.classList.remove('d-none');
    });
}

function verifyCode() {
    const code = document.getElementById('verifyCode').value.trim();
    const errorDiv = document.getElementById('codeError');
    const btn = document.getElementById('btnVerifyCode');

    errorDiv.classList.add('d-none');

    if (!/^\d{6}$/.test(code)) {
        errorDiv.textContent = 'Unesite 6-cifreni kod.';
        errorDiv.classList.remove('d-none');
        return;
    }

    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Provera...';

    const formData = new FormData();
    formData.append('csrf_token', csrfToken);
    formData.append('code', code);

    fetch('<?= APP_URL ?>/profile/verify-password-code', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-check-circle me-2"></i>Potvrdi i promeni lozinku';

        if (data.success) {
            document.getElementById('passwordStep2').classList.add('d-none');
            document.getElementById('passwordStep3').classList.remove('d-none');
        } else {
            errorDiv.textContent = data.message;
            errorDiv.classList.remove('d-none');
        }
    })
    .catch(() => {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-check-circle me-2"></i>Potvrdi i promeni lozinku';
        errorDiv.textContent = 'Greška u komunikaciji sa serverom.';
        errorDiv.classList.remove('d-none');
    });
}

function resetPasswordForm() {
    document.getElementById('passwordStep2').classList.add('d-none');
    document.getElementById('passwordStep1').classList.remove('d-none');
    document.getElementById('verifyCode').value = '';
    document.getElementById('codeError').classList.add('d-none');
}
</script>
