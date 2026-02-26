<div class="container my-5">
    <h1 class="mb-4"><i class="bi bi-map me-2 text-primary-custom"></i>Interaktivna mapa biblioteke</h1>

    <?php if (isset($searchedBook) && $searchedBook): ?>
        <div class="alert alert-info">
            <i class="bi bi-geo-alt-fill me-2"></i>
            Lokacija knjige "<strong><?= htmlspecialchars($searchedBook->title) ?></strong>":
            <?php if ($highlightLocation): ?>
                <strong>Sprat <?= $highlightLocation->floor ?>, Sektor <?= $highlightLocation->sector ?>, Polica <?= $highlightLocation->shelf ?></strong>
                - <?= htmlspecialchars($highlightLocation->description ?? '') ?>
            <?php else: ?>
                <span class="text-muted">Lokacija nije definisana za ovu knjigu.</span>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- Search book on map -->
    <div class="card card-no-hover mb-4">
        <div class="card-body">
            <form method="GET" action="<?= APP_URL ?>/map/book" class="row g-3 align-items-end">
                <div class="col-md-8">
                    <label class="form-label">Pronađi knjigu na mapi</label>
                    <input type="number" class="form-control" name="id" placeholder="Unesite ID knjige" min="1" required>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search me-1"></i>Pronađi</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Floor selector -->
    <div class="d-flex gap-2 mb-4">
        <?php foreach ($floors as $f): ?>
            <button class="btn btn-outline-primary floor-btn <?= $f->floor === ($highlightLocation->floor ?? 0) ? 'active' : '' ?>"
                    onclick="showFloor(<?= $f->floor ?>)">
                <?= $f->floor === 0 ? 'Prizemlje' : 'Sprat ' . $f->floor ?>
            </button>
        <?php endforeach; ?>
    </div>

    <!-- SVG Map -->
    <div class="card card-no-hover">
        <div class="card-body p-3">
            <?php foreach ($floors as $f): ?>
                <div class="floor-map" id="floor-<?= $f->floor ?>" style="<?= $f->floor !== ($highlightLocation->floor ?? 0) ? 'display:none;' : '' ?>">
                    <svg viewBox="0 0 500 350" class="w-100" style="max-height: 500px;">
                        <!-- Background -->
                        <rect x="10" y="10" width="480" height="330" rx="12" fill="#faf8f5" stroke="#e8e4df" stroke-width="2"/>

                        <!-- Title -->
                        <text x="250" y="35" text-anchor="middle" fill="#2c5f2d" font-family="Playfair Display, serif" font-size="16" font-weight="600">
                            <?= $f->floor === 0 ? 'Prizemlje' : 'Sprat ' . $f->floor ?>
                        </text>

                        <!-- Entrance -->
                        <?php if ($f->floor === 0): ?>
                            <rect x="200" y="320" width="100" height="20" rx="4" fill="#97bc62" stroke="#2c5f2d" stroke-width="1"/>
                            <text x="250" y="335" text-anchor="middle" fill="#1e4620" font-size="10" font-weight="600">ULAZ</text>

                            <!-- Reception -->
                            <rect x="190" y="270" width="120" height="40" rx="6" fill="#d4a84b" fill-opacity="0.3" stroke="#d4a84b" stroke-width="1.5"/>
                            <text x="250" y="295" text-anchor="middle" fill="#8b6914" font-size="10" font-weight="500">Recepcija</text>

                            <!-- Reading area -->
                            <rect x="170" y="140" width="160" height="80" rx="6" fill="#e8e4df" fill-opacity="0.5" stroke="#ccc" stroke-width="1" stroke-dasharray="4"/>
                            <text x="250" y="185" text-anchor="middle" fill="#999" font-size="10">Čitaonica</text>
                        <?php else: ?>
                            <!-- Stairs -->
                            <rect x="220" y="280" width="60" height="40" rx="4" fill="#e8e4df" stroke="#ccc" stroke-width="1"/>
                            <text x="250" y="305" text-anchor="middle" fill="#999" font-size="9">Stepenice</text>
                        <?php endif; ?>

                        <!-- Shelves / Locations -->
                        <?php
                        $floorLocations = array_filter($locations, fn($l) => $l->floor === $f->floor);
                        foreach ($floorLocations as $loc):
                            $isHighlighted = $highlightLocation && $highlightLocation->id === $loc->id;
                            $fillColor = $isHighlighted ? '#2c5f2d' : '#97bc62';
                            $textColor = $isHighlighted ? '#ffffff' : '#1e4620';
                            $strokeColor = $isHighlighted ? '#1e4620' : '#3a7d44';
                            $opacity = $isHighlighted ? '1' : '0.4';
                            $width = 130;
                            $height = 55;
                            $x = (float)$loc->svg_x;
                            $y = (float)$loc->svg_y;
                        ?>
                            <g class="shelf-group" data-location-id="<?= $loc->id ?>" style="cursor: pointer;"
                               onclick="showLocationInfo(<?= $loc->id ?>, '<?= htmlspecialchars($loc->name, ENT_QUOTES) ?>', '<?= htmlspecialchars($loc->description ?? '', ENT_QUOTES) ?>', '<?= $loc->sector ?>', '<?= $loc->shelf ?>')">
                                <!-- Shelf rect -->
                                <rect x="<?= $x ?>" y="<?= $y ?>" width="<?= $width ?>" height="<?= $height ?>" rx="6"
                                      fill="<?= $fillColor ?>" fill-opacity="<?= $opacity ?>" stroke="<?= $strokeColor ?>" stroke-width="<?= $isHighlighted ? '3' : '1.5' ?>"/>
                                <!-- Shelf icon -->
                                <text x="<?= $x + 10 ?>" y="<?= $y + 22 ?>" fill="<?= $textColor ?>" font-size="14">&#x1F4DA;</text>
                                <!-- Shelf label -->
                                <text x="<?= $x + 30 ?>" y="<?= $y + 22 ?>" fill="<?= $textColor ?>" font-size="11" font-weight="<?= $isHighlighted ? '700' : '500' ?>">
                                    <?= htmlspecialchars($loc->shelf) ?>
                                </text>
                                <text x="<?= $x + $width/2 ?>" y="<?= $y + 42 ?>" text-anchor="middle" fill="<?= $textColor ?>" font-size="9">
                                    <?= htmlspecialchars(mb_substr($loc->name, 0, 20)) ?>
                                </text>

                                <?php if ($isHighlighted): ?>
                                    <!-- Pulsing indicator -->
                                    <circle cx="<?= $x + $width - 12 ?>" cy="<?= $y + 12 ?>" r="6" fill="#d4a84b">
                                        <animate attributeName="r" values="4;8;4" dur="1.5s" repeatCount="indefinite"/>
                                        <animate attributeName="opacity" values="1;0.4;1" dur="1.5s" repeatCount="indefinite"/>
                                    </circle>
                                <?php endif; ?>
                            </g>
                        <?php endforeach; ?>

                        <!-- Legend -->
                        <rect x="370" y="300" width="12" height="12" rx="2" fill="#97bc62" fill-opacity="0.4" stroke="#3a7d44"/>
                        <text x="387" y="311" fill="#666" font-size="9">Polica</text>
                        <rect x="370" y="318" width="12" height="12" rx="2" fill="#2c5f2d" stroke="#1e4620"/>
                        <text x="387" y="329" fill="#666" font-size="9">Tražena knjiga</text>
                    </svg>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Location info popup -->
    <div id="locationInfo" class="card card-no-hover mt-3" style="display: none;">
        <div class="card-body">
            <h5 id="locName"></h5>
            <p class="text-muted mb-1"><i class="bi bi-geo-alt me-1"></i>Sektor: <strong id="locSector"></strong>, Polica: <strong id="locShelf"></strong></p>
            <p class="text-muted mb-0" id="locDesc"></p>
        </div>
    </div>

    <!-- All locations list -->
    <div class="card card-no-hover mt-4">
        <div class="card-body">
            <h5><i class="bi bi-list-ul me-2"></i>Sve lokacije</h5>
            <div class="table-responsive mt-3">
                <table class="table table-hover">
                    <thead>
                        <tr><th>Polica</th><th>Sektor</th><th>Sprat</th><th>Opis</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($locations as $loc): ?>
                            <tr class="<?= ($highlightLocation && $highlightLocation->id === $loc->id) ? 'table-success' : '' ?>">
                                <td><strong><?= htmlspecialchars($loc->shelf) ?></strong></td>
                                <td><?= htmlspecialchars($loc->sector) ?></td>
                                <td><?= $loc->floor === 0 ? 'Prizemlje' : 'Sprat ' . $loc->floor ?></td>
                                <td class="text-muted"><?= htmlspecialchars($loc->description ?? '') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function showFloor(floor) {
    document.querySelectorAll('.floor-map').forEach(el => el.style.display = 'none');
    document.getElementById('floor-' + floor).style.display = '';
    document.querySelectorAll('.floor-btn').forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');
}

function showLocationInfo(id, name, desc, sector, shelf) {
    document.getElementById('locationInfo').style.display = '';
    document.getElementById('locName').textContent = name;
    document.getElementById('locSector').textContent = sector;
    document.getElementById('locShelf').textContent = shelf;
    document.getElementById('locDesc').textContent = desc;
    document.getElementById('locationInfo').scrollIntoView({behavior: 'smooth'});
}
</script>
