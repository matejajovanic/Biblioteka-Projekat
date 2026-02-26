<!-- Hero Section -->
<section class="hero-section animateUp">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <h1>Dobrodošli u <br><?= htmlspecialchars($settings['library_name']) ?></h1>
                <p class="lead mb-4">Otkrijte svet znanja i kulture. Pretražite naš bogat katalog knjiga, rezervišite
                    omiljene naslove i pratite svoja zaduženja - sve na jednom mestu.</p>
                <form class="hero-search d-flex mb-3" action="<?= APP_URL ?>/books/search" method="GET">
                    <input type="text" class="form-control" name="q"
                        placeholder="Pretražite po naslovu, autoru ili ključnoj reči...">
                    <button class="btn" type="submit"><i class="bi bi-search me-2"></i>Traži</button>
                </form>
                <div class="hero-stats">
                    <div class="hero-stat">
                        <span
                            class="number"><?= number_format(count($popularBooks) > 0 ? \App\Models\Book::count() : 0) ?></span>
                        <span class="label">Knjiga</span>
                    </div>
                    <div class="hero-stat">
                        <span class="number"><?= number_format(\App\Models\User::countByRole('user')) ?></span>
                        <span class="label">Članova</span>
                    </div>
                    <div class="hero-stat">
                        <span class="number">15</span>
                        <span class="label">Kategorija</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block text-center">
                <i class="bi bi-book-half" style="font-size: 12rem; opacity: 0.15;"></i>
            </div>
        </div>
    </div>
</section>

<!-- Popular Books -->
<section class="container my-5 animateUp stagger-1">
    <div class="section-header">
        <h2><i class="bi bi-fire me-2 text-danger"></i>Najpopularnije knjige</h2>
        <a href="<?= APP_URL ?>/books/popular" class="view-all">Pogledaj sve <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row g-4">
        <?php if (empty($popularBooks)): ?>
            <div class="col-12">
                <div class="text-center text-muted py-5">
                    <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                    <p>Još uvek nema knjiga u katalogu.</p>
                </div>
            </div>
        <?php else: ?>
            <?php foreach (array_slice($popularBooks, 0, 4) as $book): ?>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <?php include VIEWS_PATH . '/partials/book-card.php'; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<!-- Features -->
<section class="container my-5 animateUp stagger-2">
    <div class="text-center mb-4">
        <h2>Zašto izabrati našu biblioteku?</h2>
        <p class="text-muted">Jednostavno upravljanje vašim čitalačkim iskustvom</p>
    </div>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card info-card card-no-hover h-100">
                <div class="card-body">
                    <div class="icon-wrapper">
                        <i class="bi bi-search"></i>
                    </div>
                    <h5>Pretraga kataloga</h5>
                    <p class="text-muted">Pretražite hiljade knjiga po naslovu, autoru, kategoriji ili ključnim rečima.
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card info-card card-no-hover h-100">
                <div class="card-body">
                    <div class="icon-wrapper">
                        <i class="bi bi-bookmark-star"></i>
                    </div>
                    <h5>Online rezervacije</h5>
                    <p class="text-muted">Rezervišite knjige online i dobijte obaveštenje kada su spremne za
                        preuzimanje.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card info-card card-no-hover h-100">
                <div class="card-body">
                    <div class="icon-wrapper">
                        <i class="bi bi-bell"></i>
                    </div>
                    <h5>Obaveštenja</h5>
                    <p class="text-muted">Primajte podsetnike o rokovima za vraćanje i novostima u biblioteci.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Newest Books -->
<section class="container my-5 animateUp stagger-3">
    <div class="section-header">
        <h2><i class="bi bi-stars me-2" style="color: var(--accent);"></i>Najnovije knjige</h2>
        <a href="<?= APP_URL ?>/books/newest" class="view-all">Pogledaj sve <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row g-4">
        <?php foreach (array_slice($newestBooks, 0, 4) as $book): ?>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <?php include VIEWS_PATH . '/partials/book-card.php'; ?>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- CTA Section -->
<?php if (!\App\Core\Auth::check()): ?>
    <section class="bg-library text-white py-5 mt-5">
        <div class="container text-center">
            <h2 class="text-white mb-3">Postanite član naše biblioteke</h2>
            <p class="mb-4 opacity-75">Registrujte se besplatno i uživajte u svim pogodnostima članstva.</p>
            <a href="<?= APP_URL ?>/register" class="btn btn-accent btn-lg px-5">
                <i class="bi bi-person-plus me-2"></i>Registruj se
            </a>
        </div>
    </section>
<?php endif; ?>