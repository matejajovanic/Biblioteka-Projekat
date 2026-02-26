<div class="container my-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <h1 class="mb-4"><i class="bi bi-envelope me-2 text-primary-custom"></i>Kontakt</h1>

            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card card-no-hover h-100">
                        <div class="card-body p-4">
                            <h5><i class="bi bi-info-circle me-2 text-primary-custom"></i>Kontakt informacije</h5>
                            <ul class="list-unstyled mt-3">
                                <li class="mb-3">
                                    <i class="bi bi-geo-alt me-2 text-primary-custom"></i>
                                    <strong>Adresa:</strong><br>
                                    <span class="text-muted ms-4"><?= htmlspecialchars($settings['address']) ?></span>
                                </li>
                                <li class="mb-3">
                                    <i class="bi bi-telephone me-2 text-primary-custom"></i>
                                    <strong>Telefon:</strong><br>
                                    <span class="text-muted ms-4"><?= htmlspecialchars($settings['phone']) ?></span>
                                </li>
                                <li class="mb-3">
                                    <i class="bi bi-envelope me-2 text-primary-custom"></i>
                                    <strong>Email:</strong><br>
                                    <span class="text-muted ms-4"><?= htmlspecialchars($settings['email']) ?></span>
                                </li>
                                <li class="mb-3">
                                    <i class="bi bi-clock me-2 text-primary-custom"></i>
                                    <strong>Radno vreme:</strong><br>
                                    <span class="text-muted ms-4"><?= nl2br(htmlspecialchars($settings['working_hours'])) ?></span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card card-no-hover h-100">
                        <div class="card-body p-4">
                            <h5><i class="bi bi-map me-2 text-primary-custom"></i>Pronađite nas</h5>
                            <div class="ratio ratio-4x3 mt-3">
                                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2830.5!2d20.46!3d44.81!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNDTCsDQ4JzM2LjAiTiAyMMKwMjcnMzYuMCJF!5e0!3m2!1ssr!2srs!4v1" class="rounded" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
