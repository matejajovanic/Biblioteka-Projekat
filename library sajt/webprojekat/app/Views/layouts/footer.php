</main>

<!-- Footer -->
<footer class="bg-dark text-light mt-5 pt-5 pb-3">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <h5 class="text-white mb-3"><i class="bi bi-book-half me-2"></i>Biblioteka</h5>
                <p class="text-light opacity-75">Vaša gradska biblioteka - mesto gde se znanje i kultura susreću. Pridružite nam se i otkrijte svet knjiga.</p>
                <div class="d-flex gap-3 mt-3">
                    <a href="#" class="text-light opacity-75 fs-5"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-light opacity-75 fs-5"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="text-light opacity-75 fs-5"><i class="bi bi-twitter-x"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-md-6">
                <h6 class="text-white mb-3">Brzi linkovi</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="<?= APP_URL ?>/books" class="text-light opacity-75 text-decoration-none">Katalog knjiga</a></li>
                    <li class="mb-2"><a href="<?= APP_URL ?>/books/popular" class="text-light opacity-75 text-decoration-none">Popularne knjige</a></li>
                    <li class="mb-2"><a href="<?= APP_URL ?>/books/newest" class="text-light opacity-75 text-decoration-none">Nove knjige</a></li>
                    <li class="mb-2"><a href="<?= APP_URL ?>/about" class="text-light opacity-75 text-decoration-none">O nama</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6">
                <h6 class="text-white mb-3">Radno vreme</h6>
                <ul class="list-unstyled text-light opacity-75">
                    <li class="mb-2"><i class="bi bi-clock me-2"></i>Pon - Pet: 08:00 - 20:00</li>
                    <li class="mb-2"><i class="bi bi-clock me-2"></i>Subota: 09:00 - 14:00</li>
                    <li class="mb-2"><i class="bi bi-x-circle me-2"></i>Nedelja: Zatvoreno</li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6">
                <h6 class="text-white mb-3">Kontakt</h6>
                <ul class="list-unstyled text-light opacity-75">
                    <li class="mb-2"><i class="bi bi-geo-alt me-2"></i>Trg slobode 1, Beograd</li>
                    <li class="mb-2"><i class="bi bi-telephone me-2"></i>+381 11 123 4567</li>
                    <li class="mb-2"><i class="bi bi-envelope me-2"></i>info@biblioteka.rs</li>
                </ul>
            </div>
        </div>
        <hr class="my-4 border-secondary">
        <div class="text-center text-light opacity-50">
            <small>&copy; <?= date('Y') ?> Biblioteka. Sva prava zadržana.</small>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= APP_URL ?>/js/app.js"></script>
</body>
</html>
