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

                        <hr>
                        <h5 class="mb-3"><i class="bi bi-lock me-2"></i>Promena lozinke</h5>
                        <p class="text-muted small mb-3">Ostavite prazno ako ne želite da menjate lozinku.</p>

                        <div class="mb-3">
                            <label class="form-label">Trenutna lozinka</label>
                            <input type="password" class="form-control" name="current_password">
                        </div>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Nova lozinka</label>
                                <input type="password" class="form-control" name="new_password" minlength="8">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Potvrdite novu lozinku</label>
                                <input type="password" class="form-control" name="new_password_confirm">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-2"></i>Sačuvaj izmene
                        </button>
                    </form>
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
