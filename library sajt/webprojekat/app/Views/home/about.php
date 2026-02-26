<div class="container my-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <h1 class="mb-4"><i class="bi bi-building me-2 text-primary-custom"></i>O biblioteci</h1>

            <div class="card card-no-hover mb-4">
                <div class="card-body p-4">
                    <h4 class="mb-3"><?= htmlspecialchars($settings['library_name']) ?></h4>
                    <p>Naša biblioteka je mesto gde se znanje, kultura i zajednica susreću. Sa bogatim fondom knjiga iz raznih oblasti, posvećeni smo tome da svakom članu pružimo pristup kvalitetnoj literaturi.</p>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <div class="card info-card card-no-hover h-100">
                        <div class="card-body">
                            <div class="icon-wrapper"><i class="bi bi-clock"></i></div>
                            <h5>Radno vreme</h5>
                            <p class="text-muted"><?= nl2br(htmlspecialchars($settings['working_hours'])) ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card info-card card-no-hover h-100">
                        <div class="card-body">
                            <div class="icon-wrapper"><i class="bi bi-geo-alt"></i></div>
                            <h5>Adresa</h5>
                            <p class="text-muted"><?= htmlspecialchars($settings['address']) ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card info-card card-no-hover h-100">
                        <div class="card-body">
                            <div class="icon-wrapper"><i class="bi bi-telephone"></i></div>
                            <h5>Telefon</h5>
                            <p class="text-muted"><?= htmlspecialchars($settings['phone']) ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card info-card card-no-hover h-100">
                        <div class="card-body">
                            <div class="icon-wrapper"><i class="bi bi-envelope"></i></div>
                            <h5>Email</h5>
                            <p class="text-muted"><?= htmlspecialchars($settings['email']) ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card card-no-hover">
                <div class="card-body p-4">
                    <h4 class="mb-3"><i class="bi bi-card-checklist me-2"></i>Pravila za učlanjenje</h4>
                    <p><?= nl2br(htmlspecialchars($settings['membership_rules'])) ?></p>
                </div>
            </div>
        </div>
    </div>
</div>
