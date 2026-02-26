<div class="container my-5">
    <div class="row">
        <div class="col-lg-3 col-md-4">
            <?php include VIEWS_PATH . '/partials/admin-sidebar.php'; ?>
        </div>
        <div class="col-lg-9 col-md-8">
            <h1 class="mb-4"><i class="bi bi-gear me-2"></i>Podešavanja sistema</h1>

            <div class="card card-no-hover">
                <div class="card-body p-4">
                    <form method="POST" action="<?= APP_URL ?>/admin/settings">
                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">

                        <h5 class="mb-3"><i class="bi bi-building me-2"></i>Informacije o biblioteci</h5>

                        <?php
                        $settingsMap = [];
                        foreach ($settings as $s) {
                            $settingsMap[$s->setting_key] = $s->setting_value;
                        }
                        ?>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Naziv biblioteke</label>
                                <input type="text" class="form-control" name="library_name" value="<?= htmlspecialchars($settingsMap['library_name'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Radno vreme</label>
                                <input type="text" class="form-control" name="working_hours" value="<?= htmlspecialchars($settingsMap['working_hours'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Adresa</label>
                                <input type="text" class="form-control" name="address" value="<?= htmlspecialchars($settingsMap['address'] ?? '') ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Telefon</label>
                                <input type="text" class="form-control" name="phone" value="<?= htmlspecialchars($settingsMap['phone'] ?? '') ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($settingsMap['email'] ?? '') ?>">
                            </div>
                        </div>

                        <hr>
                        <h5 class="mb-3"><i class="bi bi-sliders me-2"></i>Pravila zaduživanja</h5>

                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <label class="form-label">Maks. knjiga po korisniku</label>
                                <input type="number" class="form-control" name="max_loans_per_user" min="1" max="50" value="<?= htmlspecialchars($settingsMap['max_loans_per_user'] ?? '5') ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Period zaduživanja (dana)</label>
                                <input type="number" class="form-control" name="loan_period_days" min="1" max="365" value="<?= htmlspecialchars($settingsMap['loan_period_days'] ?? '14') ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Rok rezervacije (dana)</label>
                                <input type="number" class="form-control" name="reservation_expiry_days" min="1" max="30" value="<?= htmlspecialchars($settingsMap['reservation_expiry_days'] ?? '3') ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Kazna po danu (RSD)</label>
                                <input type="number" class="form-control" name="penalty_per_day" min="0" value="<?= htmlspecialchars($settingsMap['penalty_per_day'] ?? '50') ?>">
                            </div>
                        </div>

                        <hr>
                        <h5 class="mb-3"><i class="bi bi-card-text me-2"></i>Pravila za učlanjenje</h5>
                        <div class="mb-4">
                            <textarea class="form-control" name="membership_rules" rows="4"><?= htmlspecialchars($settingsMap['membership_rules'] ?? '') ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-2"></i>Sačuvaj podešavanja
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
