<div class="container my-5">
    <div class="row">
        <div class="col-lg-3 col-md-4">
            <?php include VIEWS_PATH . '/partials/librarian-sidebar.php'; ?>
        </div>
        <div class="col-lg-9 col-md-8">
            <h1 class="mb-4"><i class="bi bi-cloud-download me-2"></i>Uvezi iz Google Books</h1>

            <!-- Search -->
            <div class="card card-no-hover mb-4">
                <div class="card-body">
                    <label class="form-label fw-bold">Pretraži Google Books</label>
                    <div class="input-group">
                        <input type="text" class="form-control" id="googleSearchInput"
                            placeholder="Unesite naslov ili autora knjige...">
                        <button class="btn btn-primary" type="button" id="googleSearchBtn">
                            <i class="bi bi-search me-1"></i>Pretraži
                        </button>
                    </div>
                </div>
            </div>

            <!-- Search Results -->
            <div id="googleResults" class="mb-4" style="display: none;">
                <h5 class="mb-3">Rezultati pretrage</h5>
                <div id="googleResultsList"></div>
            </div>

            <!-- Import Form -->
            <div id="importForm" style="display: none;">
                <div class="card card-no-hover">
                    <div class="card-body p-4">
                        <h5 class="mb-3">Izabrana knjiga</h5>
                        <div id="selectedBookPreview" class="mb-3"></div>

                        <form method="POST" action="<?= APP_URL ?>/librarian/books/import">
                            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                            <input type="hidden" name="google_books_id" id="selectedGoogleId">

                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">Kategorija</label>
                                    <select class="form-select" name="category_id">
                                        <option value="">Izaberite kategoriju</option>
                                        <?php foreach ($categories as $cat): ?>
                                            <option value="<?= $cat->id ?>"><?= htmlspecialchars($cat->name) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Lokacija na mapi</label>
                                    <select class="form-select" name="location_id">
                                        <option value="">Izaberite lokaciju (opciono)</option>
                                        <?php foreach ($locations as $loc): ?>
                                            <option value="<?= $loc->id ?>">
                                                Sprat: <?= $loc->floor ?>, Sektor: <?= htmlspecialchars($loc->sector) ?>,
                                                Polica: <?= htmlspecialchars($loc->shelf) ?>
                                                (<?= htmlspecialchars($loc->name) ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Broj primeraka</label>
                                    <input type="number" class="form-control" name="total_copies" value="1" min="1">
                                </div>
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-download me-2"></i>Uvezi knjigu
                                </button>
                                <button type="button" class="btn btn-outline-secondary ms-2"
                                    onclick="resetImport()">Otkaži</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const searchInput = document.getElementById('googleSearchInput');
    const searchBtn = document.getElementById('googleSearchBtn');
    const resultsContainer = document.getElementById('googleResults');
    const resultsList = document.getElementById('googleResultsList');
    const importForm = document.getElementById('importForm');

    searchBtn.addEventListener('click', searchGoogleBooks);
    searchInput.addEventListener('keypress', function (e) {
        if (e.key === 'Enter') searchGoogleBooks();
    });

    function searchGoogleBooks() {
        const query = searchInput.value.trim();
        if (!query) return;

        searchBtn.innerHTML = '<span class="loading-spinner"></span>';
        searchBtn.disabled = true;

        fetch('<?= APP_URL ?>/api/google-books?q=' + encodeURIComponent(query))
            .then(r => r.json())
            .then(data => {
                resultsList.innerHTML = '';
                if (!data.items || data.items.length === 0) {
                    resultsList.innerHTML = '<p class="text-muted">Nema rezultata.</p>';
                } else {
                    data.items.forEach(item => {
                        const div = document.createElement('div');
                        div.className = 'google-book-result mb-2';
                        div.innerHTML = `
                        <img src="${item.thumbnail || 'data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%2260%22 height=%2290%22><rect fill=%22%23ddd%22 width=%2260%22 height=%2290%22/></svg>'}" alt="">
                        <div>
                            <strong>${item.title}</strong><br>
                            <small class="text-muted">${(item.authors || []).join(', ')}</small><br>
                            <small class="text-muted">${item.publisher || ''} ${item.publishedDate || ''}</small>
                            ${item.description ? '<br><small class="text-muted">' + item.description + '...</small>' : ''}
                        </div>
                    `;
                        div.addEventListener('click', () => selectBook(item, div));
                        resultsList.appendChild(div);
                    });
                }
                resultsContainer.style.display = 'block';
                searchBtn.innerHTML = '<i class="bi bi-search me-1"></i>Pretraži';
                searchBtn.disabled = false;
            })
            .catch(() => {
                resultsList.innerHTML = '<p class="text-danger">Greška pri pretrazi. Pokušajte ponovo.</p>';
                resultsContainer.style.display = 'block';
                searchBtn.innerHTML = '<i class="bi bi-search me-1"></i>Pretraži';
                searchBtn.disabled = false;
            });
    }

    function selectBook(item, element) {
        document.querySelectorAll('.google-book-result').forEach(el => el.classList.remove('selected'));
        element.classList.add('selected');

        document.getElementById('selectedGoogleId').value = item.id;
        document.getElementById('selectedBookPreview').innerHTML = `
        <div class="d-flex gap-3 p-3 bg-light rounded">
            <img src="${item.thumbnail || ''}" style="width:60px; height:90px; object-fit:cover;" class="rounded">
            <div>
                <strong>${item.title}</strong><br>
                <span class="text-muted">${(item.authors || []).join(', ')}</span><br>
                <small class="text-muted">ISBN: ${item.isbn || 'N/A'} | ${item.pageCount || '?'} strana</small>
            </div>
        </div>
    `;
        importForm.style.display = 'block';
        importForm.scrollIntoView({ behavior: 'smooth' });
    }

    function resetImport() {
        importForm.style.display = 'none';
        document.querySelectorAll('.google-book-result').forEach(el => el.classList.remove('selected'));
    }
</script>