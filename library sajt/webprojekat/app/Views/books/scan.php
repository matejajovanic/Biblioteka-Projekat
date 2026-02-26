<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h1 class="mb-4 text-center"><i class="bi bi-qr-code-scan me-2 text-primary-custom"></i>Skeniraj QR kod</h1>

            <div class="card card-no-hover">
                <div class="card-body text-center p-4">
                    <p class="text-muted mb-4">Skenirajte QR kod knjige kamerom ili unesite kod ručno.</p>

                    <!-- Manual input -->
                    <form method="GET" action="<?= APP_URL ?>/books/scan" class="mb-4">
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-qr-code"></i></span>
                            <input type="text" class="form-control" name="code" placeholder="Unesite kod knjige (npr. BOOK-00001)" required>
                            <button class="btn btn-primary" type="submit">
                                <i class="bi bi-search me-1"></i>Traži
                            </button>
                        </div>
                    </form>

                    <hr>

                    <!-- Camera scanner (HTML5) -->
                    <h5 class="mb-3"><i class="bi bi-camera me-2"></i>Skeniraj kamerom</h5>
                    <div id="scanner-container" class="mb-3">
                        <video id="scanner-video" class="w-100 rounded" style="max-height: 300px; background: #000; display: none;" autoplay playsinline></video>
                        <canvas id="scanner-canvas" style="display: none;"></canvas>
                    </div>

                    <button class="btn btn-outline-primary" id="startScanBtn" onclick="startScanner()">
                        <i class="bi bi-camera-video me-2"></i>Pokreni kameru
                    </button>
                    <button class="btn btn-outline-danger" id="stopScanBtn" onclick="stopScanner()" style="display: none;">
                        <i class="bi bi-stop-circle me-2"></i>Zaustavi kameru
                    </button>

                    <div id="scanResult" class="mt-3" style="display: none;">
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle me-2"></i>Pronađen kod: <strong id="scannedCode"></strong>
                        </div>
                    </div>

                    <div class="mt-4 p-3 bg-light rounded">
                        <h6><i class="bi bi-info-circle me-2"></i>Kako funkcioniše?</h6>
                        <ul class="text-start text-muted small mb-0">
                            <li>Svaka knjiga u biblioteci ima QR kod na poleđini</li>
                            <li>Skenirajte kod kamerom telefona ili unesite ga ručno</li>
                            <li>Format koda: <code>BOOK-XXXXX</code> (npr. BOOK-00001)</li>
                            <li>Bićete preusmereni na stranicu knjige</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let stream = null;

function startScanner() {
    const video = document.getElementById('scanner-video');
    const startBtn = document.getElementById('startScanBtn');
    const stopBtn = document.getElementById('stopScanBtn');

    navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } })
        .then(function(s) {
            stream = s;
            video.srcObject = s;
            video.style.display = 'block';
            startBtn.style.display = 'none';
            stopBtn.style.display = '';
        })
        .catch(function(err) {
            alert('Greška pri pokretanju kamere: ' + err.message + '\n\nKoristite ručni unos koda.');
        });
}

function stopScanner() {
    const video = document.getElementById('scanner-video');
    const startBtn = document.getElementById('startScanBtn');
    const stopBtn = document.getElementById('stopScanBtn');

    if (stream) {
        stream.getTracks().forEach(track => track.stop());
        stream = null;
    }
    video.style.display = 'none';
    startBtn.style.display = '';
    stopBtn.style.display = 'none';
}
</script>
