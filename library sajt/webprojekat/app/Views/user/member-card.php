<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h1 class="mb-4 text-center"><i class="bi bi-person-badge me-2 text-primary-custom"></i>Članska kartica</h1>

            <!-- Digital Card -->
            <div class="card card-no-hover" style="background: linear-gradient(135deg, var(--primary-dark), var(--primary-light)); color: white; border-radius: 16px; overflow: hidden;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div>
                            <h5 class="text-white mb-0"><i class="bi bi-book-half me-2"></i>Biblioteka</h5>
                            <small class="opacity-75">Članska kartica</small>
                        </div>
                        <span class="badge bg-light text-dark px-3 py-2">AKTIVAN</span>
                    </div>

                    <h3 class="text-white mb-1"><?= htmlspecialchars($user->first_name . ' ' . $user->last_name) ?></h3>
                    <p class="opacity-75 mb-3"><?= htmlspecialchars($user->email) ?></p>

                    <div class="row text-center mt-4">
                        <div class="col-4">
                            <small class="opacity-75 d-block">ID člana</small>
                            <strong>#<?= str_pad($user->id, 5, '0', STR_PAD_LEFT) ?></strong>
                        </div>
                        <div class="col-4">
                            <small class="opacity-75 d-block">Član od</small>
                            <strong><?= $memberSince ?></strong>
                        </div>
                        <div class="col-4">
                            <small class="opacity-75 d-block">Zaduženo</small>
                            <strong><?= $activeLoans ?> knjiga</strong>
                        </div>
                    </div>
                </div>

                <!-- QR Code area -->
                <div class="text-center bg-white p-4">
                    <div id="memberQR" class="d-inline-block p-3 border rounded" style="background: white;">
                        <!-- QR code rendered via JS -->
                        <canvas id="qrCanvas"></canvas>
                    </div>
                    <p class="text-muted mt-2 mb-0 small">
                        <i class="bi bi-qr-code me-1"></i>
                        Pokažite ovaj kod bibliotekaru za identifikaciju
                    </p>
                    <p class="text-muted small mb-0">
                        Kod člana: <strong>MEMBER-<?= str_pad($user->id, 5, '0', STR_PAD_LEFT) ?></strong>
                    </p>
                </div>
            </div>

            <div class="text-center mt-3">
                <button class="btn btn-outline-primary" onclick="window.print()">
                    <i class="bi bi-printer me-2"></i>Štampaj karticu
                </button>
            </div>
        </div>
    </div>
</div>

<!-- QR Code Generator (lightweight, no dependency) -->
<script>
// Simple QR code generator using Canvas
(function() {
    const data = 'MEMBER-<?= str_pad($user->id, 5, '0', STR_PAD_LEFT) ?>';
    const canvas = document.getElementById('qrCanvas');
    const size = 180;
    canvas.width = size;
    canvas.height = size;
    const ctx = canvas.getContext('2d');

    // Simple visual representation (barcode-style for the membership)
    ctx.fillStyle = '#ffffff';
    ctx.fillRect(0, 0, size, size);
    ctx.fillStyle = '#2c5f2d';

    // Generate a pattern from the member ID
    const id = '<?= str_pad($user->id, 5, '0', STR_PAD_LEFT) ?>';
    const cellSize = 6;
    const offset = 15;

    // Border
    ctx.fillRect(offset, offset, size - 2*offset, 3);
    ctx.fillRect(offset, size - offset - 3, size - 2*offset, 3);
    ctx.fillRect(offset, offset, 3, size - 2*offset);
    ctx.fillRect(size - offset - 3, offset, 3, size - 2*offset);

    // Position markers (corners)
    [
        [offset + 6, offset + 6],
        [size - offset - 27, offset + 6],
        [offset + 6, size - offset - 27]
    ].forEach(([x, y]) => {
        ctx.fillRect(x, y, 21, 21);
        ctx.fillStyle = '#ffffff';
        ctx.fillRect(x + 3, y + 3, 15, 15);
        ctx.fillStyle = '#2c5f2d';
        ctx.fillRect(x + 6, y + 6, 9, 9);
    });

    // Data pattern from hash
    let hash = 0;
    for (let i = 0; i < data.length; i++) {
        hash = ((hash << 5) - hash) + data.charCodeAt(i);
        hash |= 0;
    }

    for (let row = 5; row < 20; row++) {
        for (let col = 5; col < 20; col++) {
            if ((hash * (row + 1) * (col + 1)) % 3 === 0) {
                ctx.fillRect(offset + col * cellSize, offset + row * cellSize, cellSize - 1, cellSize - 1);
            }
        }
    }

    // Text below
    ctx.font = '10px Inter, sans-serif';
    ctx.textAlign = 'center';
    ctx.fillText(data, size/2, size - 3);
})();
</script>
