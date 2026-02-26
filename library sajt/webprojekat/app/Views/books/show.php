<div class="container my-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= APP_URL ?>/books">Katalog</a></li>
            <li class="breadcrumb-item active"><?= htmlspecialchars($book->title) ?></li>
        </ol>
    </nav>

    <div class="row g-4">
        <!-- Book Cover -->
        <div class="col-md-4">
            <?php if ($book->cover_image): ?>
                <img src="<?= htmlspecialchars($book->cover_image) ?>" class="img-fluid book-detail-cover w-100"
                    alt="<?= htmlspecialchars($book->title) ?>">
            <?php else: ?>
                <div class="book-detail-placeholder">
                    <i class="bi bi-book"></i>
                </div>
            <?php endif; ?>

            <!-- QR Code Section -->
            <?php if (isset($book->qr_code) && $book->qr_code): ?>
                <div class="card card-no-hover mt-3">
                    <div class="card-body text-center py-3">
                        <h6 class="mb-2"><i class="bi bi-qr-code me-1"></i>QR Kod knjige</h6>
                        <div id="bookQrCode" class="mb-2 d-flex justify-content-center"></div>
                        <div>
                            <small class="text-muted">Kod: <code
                                    class="bg-light px-2 py-1 rounded"><?= htmlspecialchars($book->qr_code) ?></code></small>
                        </div>
                        <small class="text-muted d-block mt-1">Skenirajte QR kod za brz pristup ovoj knjizi</small>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Book Info -->
        <div class="col-md-8">
            <h1 class="mb-2"><?= htmlspecialchars($book->title) ?></h1>
            <h5 class="text-muted mb-3"><?= htmlspecialchars($book->author) ?></h5>

            <!-- Rating -->
            <?php if ($avgRating > 0): ?>
                <div class="mb-3">
                    <span class="stars fs-5">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="bi bi-star<?= $i <= round($avgRating) ? '-fill' : '' ?>"></i>
                        <?php endfor; ?>
                    </span>
                    <span class="ms-2 text-muted"><?= $avgRating ?> / 5 (<?= count($reviews) ?> recenzija)</span>
                </div>
            <?php endif; ?>

            <!-- Meta Info -->
            <div class="book-meta">
                <?php if ($book->category_name): ?>
                    <div class="book-meta-item">
                        <i class="bi bi-tag"></i><?= htmlspecialchars($book->category_name) ?>
                    </div>
                <?php endif; ?>
                <?php if ($book->publisher): ?>
                    <div class="book-meta-item">
                        <i class="bi bi-building"></i><?= htmlspecialchars($book->publisher) ?>
                    </div>
                <?php endif; ?>
                <?php if ($book->publish_year): ?>
                    <div class="book-meta-item">
                        <i class="bi bi-calendar"></i><?= $book->publish_year ?>
                    </div>
                <?php endif; ?>
                <?php if ($book->page_count): ?>
                    <div class="book-meta-item">
                        <i class="bi bi-file-text"></i><?= $book->page_count ?> strana
                    </div>
                <?php endif; ?>
                <?php if ($book->isbn): ?>
                    <div class="book-meta-item">
                        <i class="bi bi-upc"></i>ISBN: <?= htmlspecialchars($book->isbn) ?>
                    </div>
                <?php endif; ?>
                <?php if ($book->language): ?>
                    <div class="book-meta-item">
                        <i class="bi bi-translate"></i><?= htmlspecialchars($book->language) ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Location on map -->
            <?php
            $bookLocation = \App\Models\Location::getForBook($book->id);
            if ($bookLocation):
                ?>
                <div class="card card-no-hover mb-3 border-start border-4 border-success">
                    <div class="card-body py-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-success bg-opacity-10 rounded-circle p-2">
                                <i class="bi bi-geo-alt-fill fs-5 text-success"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-0">Lokacija u biblioteci</h6>
                                <div class="d-flex flex-wrap gap-2 mt-1">
                                    <span class="badge bg-dark"><i class="bi bi-layers me-1"></i>Sprat
                                        <?= $bookLocation->floor ?></span>
                                    <span class="badge bg-primary"><i class="bi bi-signpost-split me-1"></i>Sektor
                                        <?= $bookLocation->sector ?></span>
                                    <span class="badge bg-success"><i class="bi bi-bookshelf me-1"></i>Polica
                                        <?= $bookLocation->shelf ?></span>
                                </div>
                                <?php if ($bookLocation->description): ?>
                                    <small
                                        class="text-muted d-block mt-1"><?= htmlspecialchars($bookLocation->description) ?></small>
                                <?php endif; ?>
                            </div>
                            <a href="<?= APP_URL ?>/map/book?id=<?= $book->id ?>" class="btn btn-outline-success btn-sm">
                                <i class="bi bi-map me-1"></i>Prikaži na mapi
                            </a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Availability -->
            <div class="mb-3">
                <?php if ($book->available_copies > 0): ?>
                    <span class="badge bg-success fs-6 px-3 py-2">
                        <i class="bi bi-check-circle me-1"></i>Dostupno - <?= $book->available_copies ?> od
                        <?= $book->total_copies ?> primeraka
                    </span>
                <?php else: ?>
                    <span class="badge bg-danger fs-6 px-3 py-2">
                        <i class="bi bi-x-circle me-1"></i>Trenutno nedostupno
                    </span>
                <?php endif; ?>
            </div>

            <!-- Reserve button -->
            <?php if (\App\Core\Auth::check() && \App\Core\Auth::role() === 'user'): ?>
                <?php if ($book->available_copies > 0): ?>
                    <div class="d-flex gap-2 mb-3 flex-wrap">
                        <form method="POST" action="<?= APP_URL ?>/books/reserve">
                            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                            <input type="hidden" name="book_id" value="<?= $book->id ?>">
                            <button type="submit" class="btn btn-primary btn-lg"
                                onclick="return confirm('Da li želite da rezervišete ovu knjigu?')">
                                <i class="bi bi-bookmark-plus me-2"></i>Rezerviši
                            </button>
                        </form>
                        <form method="POST" action="<?= APP_URL ?>/reading-progress/update">
                            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                            <input type="hidden" name="book_id" value="<?= $book->id ?>">
                            <input type="hidden" name="current_page" value="0">
                            <input type="hidden" name="status" value="want_to_read">
                            <input type="hidden" name="total_pages" value="<?= $book->page_count ?? 0 ?>">
                            <button type="submit" class="btn btn-outline-primary btn-lg">
                                <i class="bi bi-journal-plus me-2"></i>Želim da čitam
                            </button>
                        </form>
                    </div>
                <?php endif; ?>
            <?php elseif (!\App\Core\Auth::check()): ?>
                <a href="<?= APP_URL ?>/login" class="btn btn-outline-primary btn-lg mb-3">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Prijavite se za rezervaciju
                </a>
            <?php endif; ?>

            <!-- Description -->
            <?php if ($book->description): ?>
                <div class="mt-4">
                    <h5>Opis</h5>
                    <p class="text-muted"><?= nl2br(htmlspecialchars($book->description)) ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Reviews Section -->
    <div class="mt-5">
        <h3 class="mb-4"><i class="bi bi-chat-quote me-2"></i>Recenzije (<?= count($reviews) ?>)</h3>

        <!-- Add Review -->
        <?php if (\App\Core\Auth::check() && !$hasReviewed): ?>
            <div class="card card-no-hover mb-4">
                <div class="card-body">
                    <h5 class="mb-3">Napišite recenziju</h5>
                    <form method="POST" action="<?= APP_URL ?>/reviews/add" id="reviewForm">
                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                        <input type="hidden" name="book_id" value="<?= $book->id ?>">

                        <div class="mb-3">
                            <label class="form-label">Ocena *</label>
                            <div class="star-rating">
                                <?php for ($i = 5; $i >= 1; $i--): ?>
                                    <input type="radio" name="rating" id="star<?= $i ?>" value="<?= $i ?>" required>
                                    <label for="star<?= $i ?>"><i class="bi bi-star-fill"></i></label>
                                <?php endfor; ?>
                            </div>
                            <div class="invalid-feedback d-block" id="ratingError" style="display:none!important;"></div>
                        </div>

                        <div class="mb-3">
                            <label for="comment" class="form-label">Komentar</label>
                            <textarea class="form-control" id="comment" name="comment" rows="3"
                                placeholder="Napišite vaše mišljenje o knjizi..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-send me-2"></i>Objavi recenziju
                        </button>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <!-- Existing Reviews -->
        <?php if (empty($reviews)): ?>
            <p class="text-muted">Još nema recenzija za ovu knjigu. Budite prvi koji će ostaviti recenziju!</p>
        <?php else: ?>
            <?php foreach ($reviews as $review): ?>
                <div class="review-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <strong><?= htmlspecialchars($review->first_name . ' ' . $review->last_name) ?></strong>
                            <span class="stars ms-2">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="bi bi-star<?= $i <= $review->rating ? '-fill' : '' ?>"></i>
                                <?php endfor; ?>
                            </span>
                            <br>
                            <small class="text-muted"><?= date('d.m.Y', strtotime($review->created_at)) ?></small>
                        </div>
                        <?php if (\App\Core\Auth::check() && \App\Core\Auth::id() === $review->user_id): ?>
                            <form method="POST" action="<?= APP_URL ?>/reviews/delete" class="d-inline">
                                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                <input type="hidden" name="review_id" value="<?= $review->id ?>">
                                <input type="hidden" name="book_id" value="<?= $book->id ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('Obrisati recenziju?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                    <?php if ($review->comment): ?>
                        <p class="mt-2 mb-0"><?= nl2br(htmlspecialchars($review->comment)) ?></p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php if (isset($book->qr_code) && $book->qr_code): ?>
    <script>
        (function () {
            const container = document.getElementById('bookQrCode');
            const qrText = '<?= APP_URL ?>/books/show?id=<?= $book->id ?>';

            const initQR = () => {
                if (typeof QRCode !== 'undefined') {
                    // Clear previous content just in case
                    container.innerHTML = '';
                    new QRCode(container, {
                        text: qrText,
                        width: 160,
                        height: 160,
                        colorDark: "#2c5f2d",
                        colorLight: "#ffffff",
                        correctLevel: QRCode.CorrectLevel.H
                    });
                } else {
                    // Retry every 200ms if library not yet available
                    setTimeout(initQR, 200);
                }
            };

            // Start initialization
            initQR();
        })();
    </script>
<?php endif; ?>