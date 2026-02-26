<div class="container my-5 animateUp">
    <h1 class="mb-4"><i class="bi bi-map me-2 text-primary-custom"></i>Interaktivna mapa biblioteke <span class="badge bg-info ms-2" style="font-size: 0.5em; vertical-align: middle;">HOLO-V1</span></h1>

    <?php if (isset($searchedBook) && $searchedBook): ?>
        <div class="alert alert-success d-flex align-items-center">
            <i class="bi bi-geo-alt-fill fs-4 me-3"></i>
            <div>
                <strong><?= htmlspecialchars($searchedBook->title) ?></strong> - <?= htmlspecialchars($searchedBook->author) ?>
                <br>
                <?php if ($highlightLocation): ?>
                    <span class="badge bg-dark mt-1">
                        <i class="bi bi-pin-map me-1"></i>
                        Sprat <?= $highlightLocation->floor ?> | Sektor <?= $highlightLocation->sector ?> | Polica <?= $highlightLocation->shelf ?>
                    </span>
                    <small class="text-muted ms-2"><?= htmlspecialchars($highlightLocation->description ?? '') ?></small>
                <?php else: ?>
                    <span class="text-muted">Lokacija nije definisana za ovu knjigu.</span>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Search book on map -->
    <div class="card card-no-hover mb-4 animateUp stagger-1">
        <div class="card-body">
            <h6 class="mb-3"><i class="bi bi-search me-2"></i>Pronađi knjigu na mapi</h6>
            <form method="GET" action="<?= APP_URL ?>/map/book" class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label small text-muted">Naziv ili autor knjige</label>
                    <input type="text" class="form-control" id="bookSearchInput" placeholder="Unesite naziv knjige..." autocomplete="off">
                    <input type="hidden" name="id" id="bookSearchId">
                    <div id="bookSearchResults" class="position-relative">
                        <div class="list-group position-absolute w-100 shadow-lg" id="bookSearchList" style="display:none; z-index:100; max-height:250px; overflow-y:auto;"></div>
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted">Ili unesite ID knjige</label>
                    <input type="number" class="form-control" id="bookIdDirect" placeholder="ID knjige" min="1">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-geo-alt me-1"></i>Pronađi na mapi</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Floor selector -->
    <div class="d-flex gap-2 mb-4 flex-wrap animateUp stagger-2">
        <?php foreach ($floors as $f): ?>
            <button class="btn <?= $f->floor === ($highlightLocation->floor ?? 0) ? 'btn-primary' : 'btn-outline-primary' ?> floor-btn px-4"
                    onclick="showFloor(<?= $f->floor ?>, this)">
                <i class="bi bi-<?= $f->floor === 0 ? 'house-door' : 'arrow-up-circle' ?> me-1"></i>
                <?= $f->floor === 0 ? 'Prizemlje' : 'Sprat ' . $f->floor ?>
            </button>
        <?php endforeach; ?>
    </div>

    <!-- Holographic Map Stage -->
    <div class="hologram-stage animateUp stagger-3">
        <div class="scan-line"></div>
        
        <div class="hologram-map-wrapper">
            <?php foreach ($floors as $f): ?>
                <div class="floor-map" id="floor-<?= $f->floor ?>" style="<?= $f->floor !== ($highlightLocation->floor ?? 0) ? 'display:none;' : '' ?>">

                    <?php if ($f->floor === 0): ?>
                    <!-- ==================== PRIZEMLJE ==================== -->
                    <svg viewBox="0 0 800 580" class="w-100 library-map" style="max-height: 600px;">
                        <defs>
                            <linearGradient id="bgGrad0" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" class="holo-primary" style="stop-opacity:0.05" />
                                <stop offset="100%" class="holo-secondary" style="stop-opacity:0.1" />
                            </linearGradient>
                            <linearGradient id="shelfGrad0" x1="0%" y1="0%" x2="0%" y2="100%">
                                <stop offset="0%" class="holo-primary" style="stop-opacity:0.4" />
                                <stop offset="100%" class="holo-secondary" style="stop-opacity:0.2" />
                            </linearGradient>
                            <linearGradient id="shelfHL0" x1="0%" y1="0%" x2="0%" y2="100%">
                                <stop offset="0%" class="holo-highlight" style="stop-opacity:0.8" />
                                <stop offset="100%" style="stop-color:#f0f;stop-opacity:0.4" />
                            </linearGradient>
                            <filter id="shShadow0"><feDropShadow dx="0" dy="0" stdDeviation="5" flood-color="#00f2ff" flood-opacity="0.5"/></filter>
                        </defs>

                        <!-- Background -->
                        <rect x="10" y="10" width="780" height="560" rx="16" fill="url(#bgGrad0)" stroke="rgba(0, 242, 255, 0.2)" stroke-width="1" stroke-dasharray="10,5"/>

                        <!-- Title -->
                        <text x="400" y="42" text-anchor="middle" fill="#00f2ff" font-family="Inter, sans-serif" font-size="20" font-weight="700">Prizemlje</text>

                        <!-- Sector labels -->
                        <text x="175" y="68" text-anchor="middle" fill="#aaa" font-size="12" font-weight="600" letter-spacing="4">SEKTOR A</text>
                        <text x="625" y="68" text-anchor="middle" fill="#aaa" font-size="12" font-weight="600" letter-spacing="4">SEKTOR B</text>

                        <!-- Left wall hint -->
                        <line x1="30" y1="75" x2="30" y2="380" stroke="#ddd6cc" stroke-width="2"/>
                        <line x1="320" y1="75" x2="320" y2="380" stroke="#ddd6cc" stroke-width="1.5" stroke-dasharray="6,4" opacity="0.4"/>
                        <!-- Right wall hint -->
                        <line x1="770" y1="75" x2="770" y2="380" stroke="#ddd6cc" stroke-width="2"/>
                        <line x1="480" y1="75" x2="480" y2="380" stroke="#ddd6cc" stroke-width="1.5" stroke-dasharray="6,4" opacity="0.4"/>

                        <!-- ===== Shelves A1, A2, A3 (left) ===== -->
                        <?php
                        $shelfPositions0 = [
                            'A1' => [40,  85, 270, 58],
                            'A2' => [40, 165, 270, 58],
                            'A3' => [40, 245, 270, 58],
                            'B1' => [490, 85, 270, 58],
                            'B2' => [490,165, 270, 58],
                            'B3' => [490,245, 270, 58],
                        ];
                        $floorLocations0 = array_filter($locations, fn($l) => $l->floor === 0);
                        foreach ($floorLocations0 as $loc):
                            $isHL = $highlightLocation && $highlightLocation->id === $loc->id;
                            $pos = $shelfPositions0[$loc->shelf] ?? null;
                            if (!$pos) continue;
                            [$sx, $sy, $sw, $sh] = $pos;
                        ?>
                            <g class="shelf-group" style="cursor:pointer;"
                               onclick="showLocationInfo(<?= $loc->id ?>,'<?= htmlspecialchars($loc->name, ENT_QUOTES) ?>','<?= htmlspecialchars($loc->description ?? '', ENT_QUOTES) ?>','<?= $loc->sector ?>','<?= $loc->shelf ?>')">
                                <rect x="<?= $sx ?>" y="<?= $sy ?>" width="<?= $sw ?>" height="<?= $sh ?>" rx="8"
                                      fill="<?= $isHL ? 'url(#shelfHL0)' : 'url(#shelfGrad0)' ?>"
                                      stroke="<?= $isHL ? '#1e4620' : '#7da64c' ?>"
                                      stroke-width="<?= $isHL ? '3' : '1.5' ?>"
                                      filter="<?= $isHL ? 'url(#shShadow0)' : '' ?>"/>
                                <text x="<?= $sx+14 ?>" y="<?= $sy+24 ?>" fill="<?= $isHL?'#fff':'#3a6b3c' ?>" font-size="14">&#x1F4DA;</text>
                                <text x="<?= $sx+38 ?>" y="<?= $sy+25 ?>" fill="<?= $isHL?'#fff':'#2c5f2d' ?>" font-size="14" font-weight="700"><?= $loc->shelf ?></text>
                                <text x="<?= $sx+$sw/2 ?>" y="<?= $sy+46 ?>" text-anchor="middle" fill="<?= $isHL?'rgba(255,255,255,0.9)':'#5a7a5c' ?>" font-size="11" font-weight="500"><?= htmlspecialchars(mb_substr($loc->name,0,28)) ?></text>
                                <?php if ($isHL): ?>
                                    <circle cx="<?= $sx+$sw-14 ?>" cy="<?= $sy+14 ?>" r="7" fill="#d4a84b">
                                        <animate attributeName="r" values="5;9;5" dur="1.5s" repeatCount="indefinite"/>
                                        <animate attributeName="opacity" values="1;0.3;1" dur="1.5s" repeatCount="indefinite"/>
                                    </circle>
                                <?php endif; ?>
                            </g>
                        <?php endforeach; ?>

                        <!-- ===== Čitaonica (center, below shelves) ===== -->
                        <rect x="335" y="330" width="130" height="60" rx="10" fill="rgba(151,188,98,0.12)" stroke="#97bc62" stroke-width="1.5" stroke-dasharray="6,3"/>
                        <text x="400" y="358" text-anchor="middle" fill="#7da64c" font-size="18">&#x1F4D6;</text>
                        <text x="400" y="378" text-anchor="middle" fill="#6a9a4c" font-size="11" font-weight="600">Čitaonica</text>

                        <!-- Stolovi u čitaonici -->
                        <rect x="350" y="348" width="20" height="14" rx="3" fill="none" stroke="#b5d48a" stroke-width="1" opacity="0.5"/>
                        <rect x="430" y="348" width="20" height="14" rx="3" fill="none" stroke="#b5d48a" stroke-width="1" opacity="0.5"/>

                        <!-- ===== Recepcija ===== -->
                        <rect x="300" y="420" width="200" height="50" rx="10" fill="#d4a84b" fill-opacity="0.2" stroke="#d4a84b" stroke-width="2"/>
                        <text x="400" y="443" text-anchor="middle" fill="#8b6914" font-size="12" font-weight="600">&#x1F4CB; Recepcija</text>
                        <text x="400" y="460" text-anchor="middle" fill="#a88930" font-size="9">Zaduženje / Vraćanje knjiga</text>

                        <!-- ===== Ulaz ===== -->
                        <rect x="330" y="500" width="140" height="38" rx="6" fill="#97bc62" stroke="#2c5f2d" stroke-width="2"/>
                        <text x="400" y="524" text-anchor="middle" fill="#1e4620" font-size="13" font-weight="700">&#x1F6AA; ULAZ</text>

                        <!-- Hodnik strelice -->
                        <line x1="400" y1="470" x2="400" y2="498" stroke="#bbb" stroke-width="1.5" marker-end="none"/>
                        <polygon points="392,496 400,504 408,496" fill="#bbb"/>

                        <!-- Legend -->
                        <g transform="translate(560, 500)">
                            <rect x="0" y="0" width="200" height="50" rx="8" fill="white" fill-opacity="0.85" stroke="#e0dbd4"/>
                            <rect x="12" y="12" width="18" height="12" rx="3" fill="url(#shelfGrad0)" stroke="#7da64c"/>
                            <text x="36" y="23" fill="#666" font-size="10">Polica</text>
                            <rect x="12" y="30" width="18" height="12" rx="3" fill="url(#shelfHL0)" stroke="#1e4620"/>
                            <text x="36" y="41" fill="#666" font-size="10">Lokacija tražene knjige</text>
                        </g>
                    </svg>

                    <?php else: ?>
                    <!-- ==================== SPRAT 1 ==================== -->
                    <svg viewBox="0 0 800 540" class="w-100 library-map" style="max-height: 570px;">
                        <defs>
                            <linearGradient id="bgGrad1" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" class="holo-secondary" style="stop-opacity:0.05" />
                                <stop offset="100%" class="holo-primary" style="stop-opacity:0.1" />
                            </linearGradient>
                            <linearGradient id="shelfGrad1" x1="0%" y1="0%" x2="0%" y2="100%">
                                <stop offset="0%" class="holo-secondary" style="stop-opacity:0.4" />
                                <stop offset="100%" class="holo-primary" style="stop-opacity:0.2" />
                            </linearGradient>
                            <linearGradient id="shelfHL1" x1="0%" y1="0%" x2="0%" y2="100%">
                                <stop offset="0%" class="holo-highlight" style="stop-opacity:0.8" />
                                <stop offset="100%" style="stop-color:#f0f;stop-opacity:0.4" />
                            </linearGradient>
                            <filter id="shShadow1"><feDropShadow dx="0" dy="0" stdDeviation="5" flood-color="#00f2ff" flood-opacity="0.5"/></filter>
                        </defs>

                        <!-- Background -->
                        <rect x="10" y="10" width="780" height="520" rx="16" fill="url(#bgGrad1)" stroke="rgba(0, 242, 255, 0.2)" stroke-width="1" stroke-dasharray="10,5"/>
                        <!-- Decorative pattern -->
                        <circle cx="100" cy="480" r="80" fill="rgba(126,200,227,0.04)"/>
                        <circle cx="700" cy="100" r="100" fill="rgba(126,200,227,0.04)"/>

                        <!-- Title -->
                        <text x="400" y="42" text-anchor="middle" fill="#00f2ff" font-family="Inter, sans-serif" font-size="20" font-weight="700">Sprat 1</text>

                        <!-- Sector labels -->
                        <text x="175" y="68" text-anchor="middle" fill="#8ab" font-size="12" font-weight="600" letter-spacing="4">SEKTOR C</text>
                        <text x="625" y="68" text-anchor="middle" fill="#8ab" font-size="12" font-weight="600" letter-spacing="4">SEKTOR D</text>

                        <!-- Wall hints -->
                        <line x1="30" y1="75" x2="30" y2="400" stroke="#c5d9b2" stroke-width="2"/>
                        <line x1="320" y1="75" x2="320" y2="400" stroke="#c5d9b2" stroke-width="1.5" stroke-dasharray="6,4" opacity="0.3"/>
                        <line x1="770" y1="75" x2="770" y2="400" stroke="#c5d9b2" stroke-width="2"/>
                        <line x1="480" y1="75" x2="480" y2="400" stroke="#c5d9b2" stroke-width="1.5" stroke-dasharray="6,4" opacity="0.3"/>

                        <!-- ===== Shelves C1, C2 (left) + D1, D2, D3 (right) ===== -->
                        <?php
                        $shelfPositions1 = [
                            'C1' => [40,  85, 270, 62],
                            'C2' => [40, 175, 270, 62],
                            'D1' => [490, 85, 270, 62],
                            'D2' => [490,175, 270, 62],
                            'D3' => [490,265, 270, 62],
                        ];
                        $floorLocations1 = array_filter($locations, fn($l) => $l->floor === 1);
                        foreach ($floorLocations1 as $loc):
                            $isHL = $highlightLocation && $highlightLocation->id === $loc->id;
                            $pos = $shelfPositions1[$loc->shelf] ?? null;
                            if (!$pos) continue;
                            [$sx, $sy, $sw, $sh] = $pos;
                        ?>
                            <g class="shelf-group" style="cursor:pointer;"
                               onclick="showLocationInfo(<?= $loc->id ?>,'<?= htmlspecialchars($loc->name, ENT_QUOTES) ?>','<?= htmlspecialchars($loc->description ?? '', ENT_QUOTES) ?>','<?= $loc->sector ?>','<?= $loc->shelf ?>')">
                                <rect x="<?= $sx ?>" y="<?= $sy ?>" width="<?= $sw ?>" height="<?= $sh ?>" rx="8"
                                      fill="<?= $isHL ? 'url(#shelfHL1)' : 'url(#shelfGrad1)' ?>"
                                      stroke="<?= $isHL ? '#1e4620' : '#4a9bb8' ?>"
                                      stroke-width="<?= $isHL ? '3' : '1.5' ?>"
                                      filter="<?= $isHL ? 'url(#shShadow1)' : '' ?>"/>
                                <text x="<?= $sx+14 ?>" y="<?= $sy+26 ?>" fill="<?= $isHL?'#fff':'#2a7a96' ?>" font-size="14">&#x1F4DA;</text>
                                <text x="<?= $sx+38 ?>" y="<?= $sy+27 ?>" fill="<?= $isHL?'#fff':'#1f6882' ?>" font-size="14" font-weight="700"><?= $loc->shelf ?></text>
                                <text x="<?= $sx+$sw/2 ?>" y="<?= $sy+48 ?>" text-anchor="middle" fill="<?= $isHL?'rgba(255,255,255,0.9)':'#3a8da8' ?>" font-size="11" font-weight="500"><?= htmlspecialchars(mb_substr($loc->name,0,28)) ?></text>
                                <?php if ($isHL): ?>
                                    <circle cx="<?= $sx+$sw-14 ?>" cy="<?= $sy+14 ?>" r="7" fill="#d4a84b">
                                        <animate attributeName="r" values="5;9;5" dur="1.5s" repeatCount="indefinite"/>
                                        <animate attributeName="opacity" values="1;0.3;1" dur="1.5s" repeatCount="indefinite"/>
                                    </circle>
                                <?php endif; ?>
                            </g>
                        <?php endforeach; ?>

                        <!-- Studijska soba (levo dole) -->
                        <rect x="40" y="275" width="270" height="65" rx="10" fill="rgba(126,200,227,0.1)" stroke="#7ec8e3" stroke-width="1.5" stroke-dasharray="6,3"/>
                        <text x="175" y="305" text-anchor="middle" fill="#5bb3d0" font-size="16">&#x1F4BB;</text>
                        <text x="175" y="326" text-anchor="middle" fill="#4a9bb8" font-size="11" font-weight="500">Studijska soba / Računari</text>

                        <!-- Prostor za grupni rad (centar) -->
                        <rect x="335" y="355" width="130" height="55" rx="10" fill="rgba(151,188,98,0.1)" stroke="#97bc62" stroke-width="1.5" stroke-dasharray="6,3"/>
                        <text x="400" y="380" text-anchor="middle" fill="#7da64c" font-size="14">&#x1F465;</text>
                        <text x="400" y="398" text-anchor="middle" fill="#6a9a4c" font-size="10" font-weight="500">Grupni rad</text>

                        <!-- WC -->
                        <rect x="680" y="365" width="80" height="40" rx="6" fill="#f0f0f0" stroke="#ccc" stroke-width="1"/>
                        <text x="720" y="390" text-anchor="middle" fill="#999" font-size="10">&#x1F6BB; WC</text>

                        <!-- Stepenice -->
                        <rect x="345" y="440" width="110" height="50" rx="8" fill="#e8e4df" stroke="#ccc" stroke-width="1.5"/>
                        <text x="400" y="462" text-anchor="middle" fill="#888" font-size="14">&#x1FA9C;</text>
                        <text x="400" y="480" text-anchor="middle" fill="#888" font-size="10" font-weight="500">Stepenice</text>

                        <!-- Strelica dole -->
                        <line x1="400" y1="490" x2="400" y2="510" stroke="#bbb" stroke-width="1.5"/>
                        <polygon points="392,508 400,516 408,508" fill="#bbb"/>

                        <!-- Legend -->
                        <g transform="translate(560, 465)">
                            <rect x="0" y="0" width="200" height="50" rx="8" fill="white" fill-opacity="0.85" stroke="#c5d9b2"/>
                            <rect x="12" y="12" width="18" height="12" rx="3" fill="url(#shelfGrad1)" stroke="#4a9bb8"/>
                            <text x="36" y="23" fill="#666" font-size="10">Polica</text>
                            <rect x="12" y="30" width="18" height="12" rx="3" fill="url(#shelfHL1)" stroke="#1e4620"/>
                            <text x="36" y="41" fill="#666" font-size="10">Lokacija tražene knjige</text>
                        </g>
                    </svg>
                    <?php endif; ?>
                </div> <!-- .floor-map -->
            <?php endforeach; ?>
        </div> <!-- .hologram-map-wrapper -->
    </div> <!-- .hologram-stage -->

    <!-- Location info popup -->
    <div id="locationInfo" class="card card-no-hover mt-3 border-start border-4 border-success" style="display: none;">
        <div class="card-body">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-success bg-opacity-10 rounded-circle p-3">
                    <i class="bi bi-geo-alt-fill fs-4 text-success"></i>
                </div>
                <div>
                    <h5 class="mb-1" id="locName"></h5>
                    <p class="text-muted mb-0">
                        <i class="bi bi-signpost-split me-1"></i>Sektor: <strong id="locSector"></strong>
                        <span class="mx-2">|</span>
                        <i class="bi bi-bookshelf me-1"></i>Polica: <strong id="locShelf"></strong>
                    </p>
                    <small class="text-muted" id="locDesc"></small>
                </div>
            </div>
        </div>
    </div>

    <!-- All locations list -->
    <div class="card card-no-hover mt-4">
        <div class="card-body">
            <h5><i class="bi bi-list-ul me-2"></i>Pregled svih lokacija</h5>
            <div class="table-responsive mt-3">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th><i class="bi bi-bookshelf me-1"></i>Polica</th>
                            <th><i class="bi bi-signpost-split me-1"></i>Sektor</th>
                            <th><i class="bi bi-layers me-1"></i>Sprat</th>
                            <th>Kategorija</th>
                            <th><i class="bi bi-info-circle me-1"></i>Opis</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($locations as $loc): ?>
                            <tr class="<?= ($highlightLocation && $highlightLocation->id === $loc->id) ? 'table-success fw-bold' : '' ?>"
                                style="cursor:pointer;" onclick="showLocationInfo(<?= $loc->id ?>,'<?= htmlspecialchars($loc->name, ENT_QUOTES) ?>','<?= htmlspecialchars($loc->description ?? '', ENT_QUOTES) ?>','<?= $loc->sector ?>','<?= $loc->shelf ?>')">
                                <td><span class="badge bg-primary"><?= htmlspecialchars($loc->shelf) ?></span></td>
                                <td><?= htmlspecialchars($loc->sector) ?></td>
                                <td>
                                    <?php if ($loc->floor === 0): ?>
                                        <span class="badge bg-secondary">Prizemlje</span>
                                    <?php else: ?>
                                        <span class="badge bg-info">Sprat <?= $loc->floor ?></span>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($loc->name) ?></td>
                                <td class="text-muted small"><?= htmlspecialchars($loc->description ?? '') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function showFloor(floor, btn) {
    const maps = document.querySelectorAll('.floor-map');
    maps.forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'scale(0.9) translateZ(-50px)';
        setTimeout(() => el.style.display = 'none', 400);
    });
    
    setTimeout(() => {
        const active = document.getElementById('floor-' + floor);
        active.style.display = '';
        // Force reflow
        active.offsetHeight;
        active.style.opacity = '1';
        active.style.transform = 'scale(1) translateZ(0)';
    }, 405);

    document.querySelectorAll('.floor-btn').forEach(b => {
        b.classList.remove('btn-primary');
        b.classList.add('btn-outline-primary');
    });
    btn.classList.remove('btn-outline-primary');
    btn.classList.add('btn-primary');
}

function showLocationInfo(id, name, desc, sector, shelf) {
    document.getElementById('locationInfo').style.display = '';
    document.getElementById('locName').textContent = name;
    document.getElementById('locSector').textContent = sector;
    document.getElementById('locShelf').textContent = shelf;
    document.getElementById('locDesc').textContent = desc;
    document.getElementById('locationInfo').scrollIntoView({behavior: 'smooth', block: 'nearest'});
}

// Book search autocomplete
let searchTimeout;
const searchInput = document.getElementById('bookSearchInput');
const searchList = document.getElementById('bookSearchList');
const searchIdField = document.getElementById('bookSearchId');
const bookIdDirect = document.getElementById('bookIdDirect');

if (searchInput) {
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        const q = this.value.trim();
        if (q.length < 2) { searchList.style.display = 'none'; return; }
        searchTimeout = setTimeout(() => {
            fetch('<?= APP_URL ?>/api/search-books?q=' + encodeURIComponent(q))
                .then(r => r.json())
                .then(data => {
                    if (!data.books || data.books.length === 0) {
                        searchList.innerHTML = '<div class="list-group-item text-muted small">Nema rezultata</div>';
                        searchList.style.display = '';
                        return;
                    }
                    searchList.innerHTML = data.books.slice(0, 8).map(b =>
                        '<a href="#" class="list-group-item list-group-item-action py-2" data-id="' + b.id + '">' +
                        '<strong>' + escapeHtml(b.title) + '</strong><br>' +
                        '<small class="text-muted">' + escapeHtml(b.author) + '</small></a>'
                    ).join('');
                    searchList.style.display = '';
                    searchList.querySelectorAll('a').forEach(a => {
                        a.addEventListener('click', function(e) {
                            e.preventDefault();
                            searchIdField.value = this.dataset.id;
                            searchInput.value = this.querySelector('strong').textContent;
                            searchList.style.display = 'none';
                        });
                    });
                });
        }, 300);
    });
    document.addEventListener('click', function(e) {
        if (!searchInput.contains(e.target) && !searchList.contains(e.target)) searchList.style.display = 'none';
    });
}
if (bookIdDirect) {
    bookIdDirect.addEventListener('input', function() { searchIdField.value = this.value; });
}
function escapeHtml(text) { const d = document.createElement('div'); d.textContent = text; return d.innerHTML; }
</script>
