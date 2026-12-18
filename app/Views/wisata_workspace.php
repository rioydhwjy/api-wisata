<?php
/** @var string $hubAppUrl */
/** @var string $pilotsAppUrl */
/** @var list<array<string, mixed>> $places */
/** @var list<array<string, mixed>> $users */
/** @var list<array<string, mixed>> $ratings */
/** @var bool $storageAvailable */
/** @var string $sourceQuery */
/** @var list<array<string, string>> $sourcePlaces */
/** @var string|null $sourceError */
/** @var string $tab */
/** @var string|null $notice */
/** @var string|null $error */
/** @var array{places:int,pilots:?int,gsgSchedules:?int,pilotStatus:string,gsgStatus:string} $integration */
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Katalog destinasi, pengunjung, dan rating bersumber.">
    <title>Tapak | Wisata</title>
    <style>
        :root {
            color-scheme: light;
            font-family: "Trebuchet MS", "Segoe UI", sans-serif;
            color: #233531;
            background: #f3f0e7;
            --paper: #f3f0e7;
            --ink: #233531;
            --muted: #687871;
            --teal: #16756f;
            --coral: #dc684a;
            --line: #d7d2c6;
        }
        * { box-sizing: border-box; }
        body { margin: 0; background: var(--paper); }
        .site-header { display: flex; min-height: 72px; align-items: center; justify-content: space-between; gap: 20px; padding: 0 max(24px, calc((100vw - 1200px) / 2)); background: #fffdf8; border-bottom: 1px solid var(--line); }
        .site-brand { display: flex; align-items: center; gap: 11px; color: var(--ink); text-decoration: none; }
        .brand-symbol { display: grid; width: 38px; aspect-ratio: 1; place-items: center; border-radius: 50%; background: var(--teal); color: white; font-family: Georgia, serif; font-size: 1.2rem; }
        .brand-word, .brand-subtitle { display: block; }
        .brand-word { font-family: Georgia, serif; font-size: 1.2rem; font-weight: 700; }
        .brand-subtitle { margin-top: 2px; color: var(--muted); font-size: .68rem; text-transform: uppercase; }
        .site-nav { display: flex; flex-wrap: wrap; align-items: center; gap: 20px; }
        .site-nav a { color: var(--ink); font-size: .83rem; font-weight: 700; text-decoration: none; }
        .site-nav a:hover, .site-nav a:focus-visible { color: var(--coral); text-decoration: underline; text-underline-offset: 4px; }
        .site-nav form { margin: 0; }
        .site-nav button { border: 0; padding: 8px 0; background: transparent; color: var(--coral); font: inherit; font-size: .82rem; font-weight: 750; cursor: pointer; }
        main, footer { width: min(100% - 48px, 1200px); margin: 0 auto; }
        .hero { position: relative; display: flex; min-height: 330px; align-items: flex-end; overflow: hidden; margin: 25px 0 29px; background: #173c38; color: white; }
        .hero img, .hero-shade { position: absolute; inset: 0; width: 100%; height: 100%; }
        .hero img { object-fit: cover; object-position: center 54%; }
        .hero-shade { background: linear-gradient(90deg, rgba(13,35,32,.82), rgba(13,35,32,.08) 80%); }
        .hero-copy { position: relative; z-index: 1; max-width: 720px; padding: 32px 38px; }
        .hero-kicker { margin: 0 0 11px; color: #b6e2d3; font-size: .73rem; font-weight: 800; text-transform: uppercase; }
        h1 { margin: 0; font-family: Georgia, serif; font-size: 3.8rem; font-weight: 500; line-height: .98; }
        .hero-copy > p:last-child { max-width: 480px; margin: 13px 0 0; color: #e4eee6; font-size: .91rem; line-height: 1.55; }
        .hero-note { position: absolute; z-index: 1; top: 18px; right: 18px; padding: 8px 10px; background: rgba(15,44,40,.8); color: #e2eee4; font-size: .68rem; font-weight: 750; text-transform: uppercase; }
        .flash { margin: 0 0 14px; padding: 11px 14px; border-left: 3px solid var(--teal); background: #dcece4; color: #23594e; }
        .flash.error { border-color: var(--coral); background: #fae9e2; color: #8c3d2c; }
        .toolbar { display: flex; align-items: flex-end; justify-content: space-between; gap: 18px; padding-bottom: 16px; border-bottom: 1px solid var(--line); }
        .section-kicker { margin: 0 0 6px; color: var(--coral); font-size: .69rem; font-weight: 800; text-transform: uppercase; }
        .toolbar h2 { margin: 0; font-family: Georgia, serif; font-size: 1.8rem; font-weight: 500; }
        .tabs { display: flex; flex-wrap: wrap; gap: 7px; }
        .tabs button { min-height: 37px; padding: 8px 13px; border: 1px solid var(--line); border-radius: 999px; background: transparent; color: var(--ink); font: inherit; font-size: .78rem; font-weight: 750; cursor: pointer; }
        .tabs button[aria-pressed="true"] { border-color: var(--teal); background: var(--teal); color: white; }
        button:focus-visible, a:focus-visible, input:focus-visible, select:focus-visible, summary:focus-visible { outline: 3px solid rgba(220,104,74,.4); outline-offset: 2px; }
        .workspace-panel { padding: 18px 0 36px; }
        .panel-heading { display: flex; align-items: flex-end; justify-content: space-between; gap: 18px; margin: 4px 0 14px; }
        .panel-heading h3 { margin: 0; font-family: Georgia, serif; font-size: 1.45rem; font-weight: 500; }
        .panel-heading p { margin: 5px 0 0; color: var(--muted); font-size: .8rem; }
        .source-search { display: grid; grid-template-columns: minmax(0,1fr) auto; gap: 8px; max-width: 690px; margin: 14px 0 16px; }
        label { display: block; margin-bottom: 5px; color: #51635c; font-size: .75rem; font-weight: 750; }
        input, select { width: 100%; min-height: 40px; padding: 8px 10px; border: 1px solid #cbcfc5; border-radius: 3px; background: #fffdf8; color: var(--ink); font: inherit; font-size: .82rem; }
        input::placeholder { color: #8b9690; }
        .primary-button, button.primary { min-height: 40px; padding: 8px 13px; border: 1px solid var(--coral); border-radius: 3px; background: var(--coral); color: white; font: inherit; font-size: .8rem; font-weight: 800; cursor: pointer; }
        .primary-button:hover, button.primary:hover { background: #c95339; }
        .source-results, .place-grid, .people-grid, .rating-grid { display: grid; grid-template-columns: repeat(3,minmax(0,1fr)); gap: 12px; }
        .source-result, .place-card, .person-card, .rating-card { min-width: 0; padding: 15px; border: 1px solid var(--line); background: #fffdf8; }
        .source-result { border-top: 2px solid #7da698; }
        .source-result h4, .place-card h4, .person-card h4, .rating-card h4 { margin: 8px 0 5px; font-family: Georgia, serif; font-size: 1.12rem; font-weight: 500; overflow-wrap: anywhere; }
        .source-result p, .place-card p, .person-card p, .rating-card p { margin: 5px 0; color: var(--muted); font-size: .78rem; line-height: 1.45; }
        .source-link { color: var(--teal); font-size: .73rem; font-weight: 750; text-underline-offset: 3px; }
        .source-result form { display: grid; gap: 7px; margin-top: 11px; }
        .source-result form input { min-height: 35px; }
        .source-result button { min-height: 35px; font-size: .74rem; }
        .source-note { margin: 12px 0 0; color: var(--muted); font-size: .72rem; line-height: 1.5; }
        details.manual-add { margin: 16px 0 20px; border-top: 1px solid var(--line); border-bottom: 1px solid var(--line); }
        details.manual-add summary { padding: 12px 0; color: var(--teal); font-size: .79rem; font-weight: 750; cursor: pointer; }
        .manual-form { display: grid; grid-template-columns: repeat(3,minmax(0,1fr)); gap: 10px; padding: 0 0 15px; }
        .manual-form .wide { grid-column: 1 / -1; }
        .manual-form button { align-self: end; }
        .place-card { display: flex; min-height: 190px; flex-direction: column; border-top: 3px solid var(--teal); }
        .place-top { display: flex; align-items: center; justify-content: space-between; gap: 8px; color: var(--muted); font-size: .7rem; }
        .category-pill { padding: 4px 8px; border-radius: 999px; background: #dcece4; color: #23685c; font-weight: 750; }
        .place-price { margin-top: auto !important; padding-top: 9px; color: var(--coral) !important; font-weight: 800; }
        .record-actions { display: flex; align-items: center; gap: 12px; margin-top: auto; padding-top: 13px; }
        .record-actions details { flex: 1; }
        .record-actions summary { color: var(--teal); font-size: .74rem; font-weight: 750; cursor: pointer; }
        .record-actions form { margin: 0; }
        .delete-button { min-height: 30px; padding: 4px 8px; border: 1px solid #e3c2b9; border-radius: 3px; background: transparent; color: var(--coral); font: inherit; font-size: .73rem; cursor: pointer; }
        .edit-form { display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); gap: 8px; margin-top: 10px; padding-top: 10px; border-top: 1px solid var(--line); }
        .edit-form .wide { grid-column: 1 / -1; }
        .edit-form button { width: 100%; }
        .person-card { display: flex; align-items: flex-start; gap: 13px; background: #e5eeea; }
        .avatar { display: grid; width: 40px; flex: 0 0 40px; aspect-ratio: 1; place-items: center; border-radius: 50%; background: var(--coral); color: white; font-family: Georgia,serif; }
        .person-card h4 { margin: 0 0 5px; }
        .person-card .record-actions { width: 100%; }
        .rating-card { display: flex; min-height: 170px; flex-direction: column; background: #f5e9d8; }
        .stars { margin-top: auto; color: #cb6c32; font-size: 1.35rem; }
        .rating-card .record-actions { margin-top: 8px; }
        .network-band { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); margin: 18px 0 22px; border-block: 1px solid var(--line); }
        .network-band article { min-height: 100px; padding: 16px; border-right: 1px solid var(--line); }
        .network-band article:last-child { border-right: 0; }
        .network-band span, .network-band strong { display: block; }
        .network-band span { color: var(--muted); font-size: .68rem; text-transform: uppercase; }
        .network-band strong { margin-top: 8px; color: var(--teal); font-family: Georgia, serif; font-size: 1.2rem; font-weight: 500; }
        .network-band em { display: block; margin-top: 5px; color: var(--muted); font-size: .72rem; font-style: normal; }
        .empty-state { grid-column: 1 / -1; padding: 28px 16px; border: 1px dashed #c3c6bb; color: var(--muted); font-size: .83rem; line-height: 1.5; text-align: center; }
        footer { padding: 14px 0 26px; border-top: 1px solid var(--line); color: var(--muted); font-size: .72rem; }
        [hidden] { display: none !important; }
        @media (max-width: 900px) { .source-results, .place-grid, .people-grid, .rating-grid { grid-template-columns: repeat(2,minmax(0,1fr)); } }
        @media (max-width: 620px) {
            .site-header { align-items: flex-start; flex-direction: column; padding: 13px 17px; gap: 12px; }
            .site-nav { width: 100%; justify-content: space-between; gap: 8px; }
            main, footer { width: min(100% - 28px, 1200px); }
            .hero { min-height: 360px; margin-top: 14px; }
            .hero-copy { padding: 25px 21px; }
            h1 { font-size: 2.7rem; }
            .hero-note { right: 10px; top: 10px; }
            .toolbar { align-items: flex-start; flex-direction: column; }
            .tabs { width: 100%; }
            .tabs button { flex: 1; }
            .panel-heading { align-items: flex-start; flex-direction: column; }
            .source-search { grid-template-columns: 1fr; }
            .source-results, .place-grid, .people-grid, .rating-grid, .manual-form { grid-template-columns: 1fr; }
            .manual-form .wide, .edit-form .wide { grid-column: auto; }
            .network-band { grid-template-columns: 1fr; }
            .network-band article { border-right: 0; border-bottom: 1px solid var(--line); }
            .edit-form { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<header class="site-header">
    <a class="site-brand" href="<?= esc(site_url(), 'attr') ?>" aria-label="Tapak Wisata">
        <span class="brand-symbol">T</span>
        <span><span class="brand-word">tapak</span><span class="brand-subtitle">Wisata / places & community</span></span>
    </a>
    <nav class="site-nav" aria-label="Navigasi sistem">
        <a href="<?= esc($hubAppUrl, 'attr') ?>" target="_blank" rel="noopener noreferrer">GSG Flight Desk ↗</a>
        <a href="<?= esc($pilotsAppUrl, 'attr') ?>" target="_blank" rel="noopener noreferrer">Pilot Registry ↗</a>
        <form method="post" action="<?= esc(site_url('logout'), 'attr') ?>"><?= csrf_field() ?><button type="submit">Keluar</button></form>
    </nav>
</header>
<main>
    <section class="hero" aria-label="Ruang kerja Wisata">
        <img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&amp;fit=crop&amp;w=1800&amp;q=85" alt="Pura dan lanskap tropis Bali" fetchpriority="high">
        <div class="hero-shade" aria-hidden="true"></div>
        <div class="hero-copy">
            <p class="hero-kicker">Destinasi / Pengalaman / Cerita</p>
            <h1>Tempat nyata.<br>Cerita nyata.</h1>
            <p>Katalog destinasi bersumber dari OpenStreetMap, dengan pengunjung dan rating yang dikelola di ruang kerja ini.</p>
        </div>
        <span class="hero-note">Wisata / Indonesia</span>
    </section>

    <?php if (is_string($notice) && $notice !== ''): ?><p class="flash" role="status"><?= esc($notice) ?></p><?php endif ?>
    <?php if (is_string($error) && $error !== ''): ?><p class="flash error" role="alert"><?= esc($error) ?></p><?php endif ?>
    <?php if (! $storageAvailable): ?><p class="flash error" role="alert">Database belum tersambung atau migrasi Wisata belum dijalankan. Pencarian OSM dapat dilakukan, tetapi perubahan belum dapat disimpan.</p><?php endif ?>

    <section class="network-band" aria-label="Ringkasan lintas aplikasi">
        <article><span>Wisata</span><strong><?= esc((string) $integration['places']) ?> tempat lokal</strong><em>Data aplikasi ini</em></article>
        <article><span>Pilot Registry</span><strong><?= $integration['pilots'] === null ? '—' : esc((string) $integration['pilots']) ?> profil</strong><em><?= esc($integration['pilotStatus']) ?></em></article>
        <article><span>GSG Flight Desk</span><strong><?= $integration['gsgSchedules'] === null ? '—' : esc((string) $integration['gsgSchedules']) ?> jadwal</strong><em><?= esc($integration['gsgStatus']) ?></em></article>
    </section>

    <div class="toolbar">
        <div><p class="section-kicker">Koleksi operasional</p><h2 id="workspace-title">Tempat wisata</h2></div>
        <div class="tabs" role="group" aria-label="Pilih ruang kerja Wisata">
            <button type="button" data-tab="places" aria-pressed="true">Tempat</button>
            <button type="button" data-tab="users" aria-pressed="false">Pengunjung</button>
            <button type="button" data-tab="ratings" aria-pressed="false">Rating</button>
        </div>
    </div>

    <section class="workspace-panel" data-panel="places" aria-labelledby="places-title">
        <div class="panel-heading"><div><h3 id="places-title">Jelajahi tempat bersumber</h3><p><?= count($places) ?> tempat tersimpan · OpenStreetMap</p></div></div>
        <form class="source-search" method="get" action="<?= esc(site_url(), 'attr') ?>">
            <input type="hidden" name="tab" value="places">
            <input type="search" name="place_source" value="<?= esc($sourceQuery, 'attr') ?>" minlength="3" maxlength="100" placeholder="Cari nama tempat atau kota, mis. Borobudur" required>
            <button class="primary-button" type="submit">Cari di OSM</button>
        </form>
        <?php if (is_string($sourceError) && $sourceError !== ''): ?><p class="flash error" role="alert"><?= esc($sourceError) ?></p><?php endif ?>
        <?php if ($sourceQuery !== '' && $sourcePlaces === [] && $sourceError === null): ?><div class="empty-state">Tidak ada hasil tempat untuk pencarian ini.</div><?php endif ?>
        <?php if ($sourcePlaces !== []): ?>
            <div class="source-results">
                <?php foreach ($sourcePlaces as $place): ?>
                    <article class="source-result">
                        <div class="place-top"><span class="category-pill"><?= esc($place['category']) ?></span><span><?= esc(strtoupper($place['osm_type'])) ?> <?= esc($place['osm_id']) ?></span></div>
                        <h4><?= esc($place['place_name']) ?></h4>
                        <p><?= esc($place['city'] ?: 'Kota belum terpetakan · isi saat menyimpan') ?><?= $place['latitude'] !== '' ? ' · ' . esc($place['latitude']) . ', ' . esc($place['longitude']) : '' ?></p>
                        <a class="source-link" href="<?= esc($place['source_url'], 'attr') ?>" target="_blank" rel="noopener noreferrer">Buka sumber OSM ↗</a>
                        <form method="post" action="<?= esc(site_url('workspace/places'), 'attr') ?>">
                            <?= csrf_field() ?><input type="hidden" name="workspace_tab" value="places">
                            <input type="hidden" name="place_name" value="<?= esc($place['place_name'], 'attr') ?>">
                            <input type="hidden" name="category" value="<?= esc($place['category'], 'attr') ?>">
                            <input type="hidden" name="osm_type" value="<?= esc($place['osm_type'], 'attr') ?>">
                            <input type="hidden" name="osm_id" value="<?= esc($place['osm_id'], 'attr') ?>">
                            <input type="hidden" name="latitude" value="<?= esc($place['latitude'], 'attr') ?>">
                            <input type="hidden" name="longitude" value="<?= esc($place['longitude'], 'attr') ?>">
                            <input type="hidden" name="source_url" value="<?= esc($place['source_url'], 'attr') ?>">
                            <label>Kota</label><input name="city" value="<?= esc($place['city'], 'attr') ?>" placeholder="Isi berdasarkan sumber" required>
                            <label>Harga tiket (opsional)</label><input type="number" min="0" step="0.01" name="price" placeholder="Kosongkan bila tidak diketahui">
                            <button class="primary" type="submit">Simpan tempat bersumber</button>
                        </form>
                    </article>
                <?php endforeach ?>
            </div>
        <?php endif ?>
        <details class="manual-add">
            <summary>Tambah tempat dengan sumber lain</summary>
            <form class="manual-form" method="post" action="<?= esc(site_url('workspace/places'), 'attr') ?>">
                <?= csrf_field() ?><input type="hidden" name="workspace_tab" value="places">
                <div><label>Nama tempat</label><input name="place_name" required minlength="3"></div>
                <div><label>Kategori</label><input name="category" required maxlength="50"></div>
                <div><label>Kota</label><input name="city" required maxlength="50"></div>
                <div><label>Harga (opsional)</label><input type="number" name="price" min="0" step="0.01"></div>
                <div><label>OSM type (opsional)</label><select name="osm_type"><option value="">Bukan OSM</option><option value="node">Node</option><option value="way">Way</option><option value="relation">Relation</option></select></div>
                <div><label>OSM ID (opsional)</label><input name="osm_id" maxlength="24"></div>
                <div><label>Latitude</label><input type="number" name="latitude" min="-90" max="90" step="any"></div>
                <div><label>Longitude</label><input type="number" name="longitude" min="-180" max="180" step="any"></div>
                <div class="wide"><label>URL sumber publik</label><input type="url" name="source_url" required></div>
                <button class="primary" type="submit">Simpan tempat</button>
            </form>
        </details>
        <div class="place-grid">
            <?php if ($places === []): ?>
                <div class="empty-state"><?= $sourcePlaces !== [] ? 'Hasil sumber di atas belum disimpan ke katalog.' : 'Belum ada tempat OSM di katalog. Cari dan simpan tempat dari sumber, atau tambahkan tempat dengan URL rujukan.' ?></div>
            <?php else: ?>
                <?php foreach ($places as $place): ?>
                    <article class="place-card">
                        <div class="place-top"><span class="category-pill"><?= esc($place['category']) ?></span><span><?= esc(strtoupper((string) $place['osm_type'])) ?> <?= esc($place['osm_id']) ?></span></div>
                        <h4><?= esc($place['place_name']) ?></h4>
                        <p><?= esc($place['city']) ?><?= $place['latitude'] !== null ? ' · ' . esc($place['latitude']) . ', ' . esc($place['longitude']) : '' ?></p>
                        <p class="place-price"><?= $place['price'] === null ? 'Harga belum diketahui' : 'Rp ' . esc(number_format((float) $place['price'], 0, ',', '.')) ?></p>
                        <a class="source-link" href="<?= esc($place['source_url'], 'attr') ?>" target="_blank" rel="noopener noreferrer">Sumber ↗</a>
                        <div class="record-actions">
                            <details><summary>Edit</summary>
                                <form class="edit-form" method="post" action="<?= esc(site_url('workspace/places/' . (int) $place['place_id'] . '/update'), 'attr') ?>">
                                    <?= csrf_field() ?><input type="hidden" name="workspace_tab" value="places">
                                    <div><label>Nama</label><input name="place_name" value="<?= esc($place['place_name'], 'attr') ?>" required></div>
                                    <div><label>Kategori</label><input name="category" value="<?= esc($place['category'], 'attr') ?>" required></div>
                                    <div><label>Kota</label><input name="city" value="<?= esc($place['city'], 'attr') ?>" required></div>
                                    <div><label>Harga (opsional)</label><input type="number" min="0" step="0.01" name="price" value="<?= esc($place['price'] ?? '', 'attr') ?>"></div>
                                    <input type="hidden" name="osm_type" value="<?= esc($place['osm_type'] ?? '', 'attr') ?>"><input type="hidden" name="osm_id" value="<?= esc($place['osm_id'] ?? '', 'attr') ?>"><input type="hidden" name="latitude" value="<?= esc($place['latitude'] ?? '', 'attr') ?>"><input type="hidden" name="longitude" value="<?= esc($place['longitude'] ?? '', 'attr') ?>">
                                    <div class="wide"><label>URL sumber</label><input type="url" name="source_url" value="<?= esc($place['source_url'], 'attr') ?>" required></div>
                                    <button class="primary wide" type="submit">Simpan</button>
                                </form>
                            </details>
                            <form method="post" action="<?= esc(site_url('workspace/places/' . (int) $place['place_id'] . '/delete'), 'attr') ?>"><?= csrf_field() ?><input type="hidden" name="workspace_tab" value="places"><button class="delete-button" type="submit">Hapus</button></form>
                        </div>
                    </article>
                <?php endforeach ?>
            <?php endif ?>
        </div>
        <p class="source-note">Pencarian tempat menggunakan Nominatim/OpenStreetMap secara user-triggered; data OSM © OpenStreetMap contributors, ODbL. Hormati batas penggunaan layanan publik.</p>
    </section>

    <section class="workspace-panel" data-panel="users" hidden>
        <div class="panel-heading"><div><h3>Pengunjung</h3><p>Profil yang dibuat operator dari data pengguna nyata; tidak ada profil contoh.</p></div></div>
        <details class="manual-add" open><summary>Tambah pengunjung</summary>
            <form class="manual-form" method="post" action="<?= esc(site_url('workspace/users'), 'attr') ?>">
                <?= csrf_field() ?><input type="hidden" name="workspace_tab" value="users">
                <div><label>Lokasi</label><input name="location" required minlength="3" maxlength="100"></div>
                <div><label>Usia</label><input type="number" name="age" min="1" required></div>
                <button class="primary" type="submit">Simpan pengunjung</button>
            </form>
        </details>
        <div class="people-grid">
            <?php if ($users === []): ?><div class="empty-state">Belum ada pengunjung tercatat.</div><?php else: ?>
                <?php foreach ($users as $user): ?>
                    <article class="person-card">
                        <span class="avatar" aria-hidden="true"><?= esc(mb_strtoupper(mb_substr($user['location'], 0, 1))) ?></span>
                        <div>
                            <p class="record-id">Pengunjung / #<?= (int) $user['user_id'] ?></p>
                            <h4><?= esc($user['location']) ?></h4>
                            <p>Usia <?= (int) $user['age'] ?> tahun</p>
                            <div class="record-actions">
                                <details><summary>Edit</summary><form class="edit-form" method="post" action="<?= esc(site_url('workspace/users/' . (int) $user['user_id'] . '/update'), 'attr') ?>">
                                    <?= csrf_field() ?><input type="hidden" name="workspace_tab" value="users">
                                    <div><label>Lokasi</label><input name="location" value="<?= esc($user['location'], 'attr') ?>" required></div>
                                    <div><label>Usia</label><input type="number" name="age" value="<?= (int) $user['age'] ?>" min="1" required></div><button class="primary wide" type="submit">Simpan</button>
                                </form></details>
                                <form method="post" action="<?= esc(site_url('workspace/users/' . (int) $user['user_id'] . '/delete'), 'attr') ?>"><?= csrf_field() ?><input type="hidden" name="workspace_tab" value="users"><button class="delete-button" type="submit">Hapus</button></form>
                            </div>
                        </div>
                    </article>
                <?php endforeach ?>
            <?php endif ?>
        </div>
    </section>

    <section class="workspace-panel" data-panel="ratings" hidden>
        <div class="panel-heading"><div><h3>Rating pengunjung</h3><p>Masukan nyata yang dicatat operator; rating selalu terkait dengan tempat dan pengunjung.</p></div></div>
        <details class="manual-add" open><summary>Tambah rating</summary>
            <form class="manual-form" method="post" action="<?= esc(site_url('workspace/ratings'), 'attr') ?>">
                <?= csrf_field() ?><input type="hidden" name="workspace_tab" value="ratings">
                <div><label>Pengunjung</label><select name="user_id" required><option value="">Pilih pengunjung</option><?php foreach ($users as $user): ?><option value="<?= (int) $user['user_id'] ?>"><?= esc($user['location']) ?> · #<?= (int) $user['user_id'] ?></option><?php endforeach ?></select></div>
                <div><label>Tempat</label><select name="place_id" required><option value="">Pilih tempat</option><?php foreach ($places as $place): ?><option value="<?= (int) $place['place_id'] ?>"><?= esc($place['place_name']) ?></option><?php endforeach ?></select></div>
                <div><label>Rating</label><select name="place_rating" required><option value="">Pilih nilai</option><?php for ($score = 1; $score <= 5; $score++): ?><option value="<?= $score ?>"><?= $score ?> dari 5</option><?php endfor ?></select></div>
                <button class="primary" type="submit">Simpan rating</button>
            </form>
        </details>
        <div class="rating-grid">
            <?php if ($ratings === []): ?><div class="empty-state">Belum ada rating tersimpan.</div><?php else: ?>
                <?php foreach ($ratings as $rating): ?>
                    <article class="rating-card">
                        <p class="record-id">Ulasan / #<?= (int) $rating['rating_id'] ?></p>
                        <h4><?= esc($rating['place_name']) ?></h4>
                        <p><?= esc($rating['location']) ?></p>
                        <span class="stars" aria-label="Rating <?= (int) $rating['place_rating'] ?> dari 5"><?= str_repeat('★', (int) $rating['place_rating']) . str_repeat('☆', 5 - (int) $rating['place_rating']) ?></span>
                        <div class="record-actions"><details><summary>Edit</summary>
                            <form class="edit-form" method="post" action="<?= esc(site_url('workspace/ratings/' . (int) $rating['rating_id'] . '/update'), 'attr') ?>">
                                <?= csrf_field() ?><input type="hidden" name="workspace_tab" value="ratings">
                                <div><label>Pengunjung</label><select name="user_id"><?php foreach ($users as $user): ?><option value="<?= (int) $user['user_id'] ?>" <?= (int) $user['user_id'] === (int) $rating['user_id'] ? 'selected' : '' ?>><?= esc($user['location']) ?> #<?= (int) $user['user_id'] ?></option><?php endforeach ?></select></div>
                                <div><label>Tempat</label><select name="place_id"><?php foreach ($places as $place): ?><option value="<?= (int) $place['place_id'] ?>" <?= (int) $place['place_id'] === (int) $rating['place_id'] ? 'selected' : '' ?>><?= esc($place['place_name']) ?></option><?php endforeach ?></select></div>
                                <div class="wide"><label>Nilai</label><select name="place_rating"><?php for ($score = 1; $score <= 5; $score++): ?><option value="<?= $score ?>" <?= $score === (int) $rating['place_rating'] ? 'selected' : '' ?>><?= $score ?> dari 5</option><?php endfor ?></select></div>
                                <button class="primary wide" type="submit">Simpan</button>
                            </form>
                        </details>
                        <form method="post" action="<?= esc(site_url('workspace/ratings/' . (int) $rating['rating_id'] . '/delete'), 'attr') ?>"><?= csrf_field() ?><input type="hidden" name="workspace_tab" value="ratings"><button class="delete-button" type="submit">Hapus</button></form></div>
                    </article>
                <?php endforeach ?>
            <?php endif ?>
        </div>
    </section>
</main>
<footer>OpenStreetMap contributors · ODbL · Data pengguna dan rating dicatat oleh operator.</footer>
<script>
    const tabs = [...document.querySelectorAll('[data-tab]')];
    const panels = [...document.querySelectorAll('[data-panel]')];
    const title = document.getElementById('workspace-title');
    const names = { places: 'Tempat wisata', users: 'Pengunjung', ratings: 'Rating' };

    function selectTab(tab) {
        const selected = names[tab] ? tab : 'places';
        tabs.forEach((button) => button.setAttribute('aria-pressed', String(button.dataset.tab === selected)));
        panels.forEach((panel) => { panel.hidden = panel.dataset.panel !== selected; });
        title.textContent = names[selected];
        const url = new URL(window.location.href);
        url.searchParams.set('tab', selected);
        history.replaceState(null, '', url);
    }

    tabs.forEach((button) => button.addEventListener('click', () => selectTab(button.dataset.tab)));
    selectTab(new URLSearchParams(window.location.search).get('tab') || '<?= esc($tab, 'js') ?>');
</script>
</body>
</html>