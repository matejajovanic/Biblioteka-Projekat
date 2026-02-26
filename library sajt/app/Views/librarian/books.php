<div class="container my-5">
    <div class="row">
        <div class="col-lg-3 col-md-4">
            <?php include VIEWS_PATH . '/partials/librarian-sidebar.php'; ?>
        </div>
        <div class="col-lg-9 col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="mb-0"><i class="bi bi-book me-2"></i>Knjige</h1>
                <div class="d-flex gap-2">
                    <a href="<?= APP_URL ?>/librarian/books/import" class="btn btn-outline-primary">
                        <i class="bi bi-cloud-download me-1"></i>Google Books
                    </a>
                    <a href="<?= APP_URL ?>/librarian/books/add" class="btn btn-primary">
                        <i class="bi bi-plus-lg me-1"></i>Dodaj
                    </a>
                </div>
            </div>

            <!-- Search -->
            <form method="GET" action="<?= APP_URL ?>/librarian/books" class="mb-4">
                <div class="input-group">
                    <input type="text" class="form-control" name="q" value="<?= htmlspecialchars($searchQuery ?? '') ?>" placeholder="Pretraži knjige...">
                    <button class="btn btn-outline-primary" type="submit"><i class="bi bi-search"></i></button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Naslov</th>
                            <th>Autor</th>
                            <th>Primerci</th>
                            <th>Dostupno</th>
                            <th>Akcije</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($books as $book): ?>
                            <tr>
                                <td>
                                    <a href="<?= APP_URL ?>/books/show?id=<?= $book->id ?>">
                                        <?= htmlspecialchars($book->title) ?>
                                    </a>
                                </td>
                                <td><?= htmlspecialchars($book->author) ?></td>
                                <td><?= $book->total_copies ?></td>
                                <td>
                                    <span class="badge bg-<?= $book->available_copies > 0 ? 'success' : 'danger' ?>">
                                        <?= $book->available_copies ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="<?= APP_URL ?>/librarian/books/edit?id=<?= $book->id ?>" class="btn btn-sm btn-outline-primary me-1">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="<?= APP_URL ?>/librarian/books/delete" class="d-inline">
                                        <input type="hidden" name="csrf_token" value="<?= $this->csrf() ?>">
                                        <input type="hidden" name="id" value="<?= $book->id ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Obrisati ovu knjigu?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php include VIEWS_PATH . '/partials/pagination.php'; ?>
        </div>
    </div>
</div>
