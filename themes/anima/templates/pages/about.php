<?php
/**
 * Anima theme — About Us (route: /about-us). Full Figma layout, fully CMS-driven.
 * Singular copy + vision images: ac()/aimg('about', key) (Konten Halaman → Tentang Kami).
 * Repeaters (mission, ICARE values, milestones, awards, quality, certs) come from `about_items`
 * (admin "Tentang Kami"), each language-aware via tr_field and image-capable.
 * Sliders (milestone cross-fade, awards/quality/cert) are driven by anima-ui.js.
 */
if (!isset($db) && class_exists('Database')) { $db = Database::getInstance(); }
$seo = [
  'title'       => get_setting('site_title_about', 'About Us — ' . get_setting('site_name', 'Sapta Tunas Teknologi')),
  'description' => get_setting('site_description_about', 'Sapta Tunas Teknologi — Enterprise Solution Provider sejak 2015.'),
];
$anima_body_class = 'page-inner';
include theme_path('templates/layouts/header.php');

$about_q = function (string $seksi) use ($db) {
    try { return $db ? $db->fetchAll("SELECT * FROM about_items WHERE seksi=? AND is_active=1 ORDER BY urutan, id", [$seksi]) : []; }
    catch (\Throwable $e) { return []; }
};
$mission    = $about_q('mission');
$values     = $about_q('value');
$milestones = $about_q('milestone');
$awards     = $about_q('award');
$quality    = $about_q('quality');
$certs      = $about_q('cert');
// about_items fields are all plain text: strip any stray HTML (e.g. a <p> wrapper from the
// CMS/import) and decode entities so tags never render as literal text, anywhere on the page.
$atr = fn($row, $field) => trim(strip_tags(html_entity_decode((string)tr_field('about_items', (int)($row['id'] ?? 0), $field, $row[$field] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
$aimgu = fn($row) => !empty($row['gambar']) ? uploads_url($row['gambar']) : '';

// group helper (awards by year, certs by brand) preserving order
$group_by = function (array $rows, string $key) {
    $g = [];
    foreach ($rows as $r) { $k = trim((string)($r[$key] ?? '')); if ($k === '') $k = '—'; $g[$k][] = $r; }
    return $g;
};
// Awards are shown as ONE list sorted by year, NEWEST → oldest (client request).
usort($awards, fn($a, $b) => ((int)($b['tahun'] ?? 0)) <=> ((int)($a['tahun'] ?? 0)));
$certsByBrand = $group_by($certs, 'grup');

// Milestone data for the cross-fade slider (JSON injected CSP-safely).
$mile_json = [];
foreach ($milestones as $m) {
    $mile_json[] = [
        'year'  => (string)($m['tahun'] ?? ''),
        'now'   => (($m['kode'] ?? '') === 'now'),
        'title' => (string)$atr($m, 'judul'),
        'text'  => (string)$atr($m, 'teks'),
        'img'   => $aimgu($m),
    ];
}

$check = '<svg viewBox="0 0 24 24"><path d="M20 6L9 17l-5-5"/></svg>';
$arrowL = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 6l-6 6 6 6"/></svg>';
$arrowR = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 6l6 6 6-6" transform="rotate(-90 12 12)"/></svg>';
$arrowRt = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 6l6 6-6 6"/></svg>';
$vimg1 = aimg('about', 'vision_img1', '');
$vimg2 = aimg('about', 'vision_img2', '');
// About hero photo: admin-editable (Konten Halaman → Tentang Kami → "Foto Hero"),
// with a sensible existing default when nothing has been uploaded yet.
$abhero = aimg('about', 'hero_img', uploads_url('design3/towers-up.jpg'));
?>
<main class="page-body">

  <?php
  // Scale.com-style constellation hero: five equal capability cards joined by
  // animated connector lines that trace the perimeter (a closed ring, built in
  // abouthero.js from DOM order — no parent/child). Boxes drift organically and
  // follow the cursor; hovering a card zooms the photo + label. Photos reuse
  // existing site assets (design3/*) — admin can swap them. Decorative (not links).
  // Order below traces the ring: TL → TR → R → bottom-centre → L.
  // [key, label, image(uploads path), isParent, left, top, size(px)]
  $abh_boxes = [
    ['infra',  'Enterprise Infrastructure',    'design3/about-infra.jpg',   false, '12%', '19%', 150],
    ['cyber',  'Cybersecurity',                'design3/about-cyber.jpg',   false, '78%', '19%', 150],
    ['ai',     'Artificial Intelligence (AI)', 'design3/about-ai.jpg',      false, '80%', '60%', 126],
    ['aiplat', 'AI Platform & Applications',   'design3/about-aiplat.jpg',  false, '45%', '74%', 132],
    ['data',   'Data Management',              'design3/about-data.jpg',    false, '8%',  '60%', 126],
  ];
  // Dummy video for the dark scene card (admin can replace uploads/about/vision.mp4).
  $abhero_video = uploads_url('about/vision.mp4');
  ?>
  <div class="abh-stack">
  <section class="abh" id="abhero" aria-label="Enterprise infrastructure and security">
    <svg class="abh-links" id="abhLinks" aria-hidden="true"></svg>
    <div class="abh-copy">
      <h1 class="notranslate" translate="no" data-idhtml="<?= htmlspecialchars('Selamat datang di Sapta Tunas Teknologi', ENT_QUOTES) ?>"><?= ac('about', 'hero_title') ?: 'Welcome to Sapta Tunas Teknologi' ?></h1>
      <p class="notranslate" translate="no" data-idhtml="<?= htmlspecialchars('Berdiri sejak 2015, kami adalah penyedia Enterprise Solution terkemuka yang berdedikasi memajukan Solusi dan Layanan teknologi bisnis di Indonesia.', ENT_QUOTES) ?>"><?= ac('about', 'hero_sub') ?: 'Established in 2015, we are leading Enterprise Solution provider dedicated to advancing business technology Solutions and Services in Indonesia.' ?></p>
    </div>
    <div class="abh-stage" id="abhStage">
      <?php foreach ($abh_boxes as $b): list($k, $label, $img, $parent, $lx, $ty, $sz) = $b; ?>
        <div class="abh-box<?= $parent ? ' parent' : '' ?>" data-k="<?= htmlspecialchars($k) ?>" style="left:<?= $lx ?>;top:<?= $ty ?>;--w:<?= (int)$sz ?>px;--h:<?= (int)$sz ?>px">
          <div class="abh-inner">
            <div class="abh-frame" style="width:var(--w);height:var(--h)"><img src="<?= htmlspecialchars(uploads_url($img)) ?>" alt="<?= htmlspecialchars($label) ?>"></div>
            <div class="abh-lbl"><span class="abh-tick"></span><?= htmlspecialchars($label) ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="abh-hint" aria-hidden="true"><span>Scroll to explore</span><span class="abh-k"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M6 13l6 6 6-6"/></svg></span></div>
  </section>

  <!-- Dark "cover" scene: rises over the hero, presents OUR VISION with a video
       card, then the card shrinks + lifts and OUR MISSION appears as glass cards
       wired to the card by flowing cables. Scroll-driven motion in aboutscene.js;
       collapses to a static stack on mobile. Replaces the old flat Vision+Mission. -->
  <div class="abd-wrap" id="abdWrap">
    <div class="abd-pin">
      <div class="abd-stage">
        <canvas class="abd-net" id="abdNet" aria-hidden="true"></canvas>

        <div class="abd-v" id="abdV">
          <h2><?= ac('about', 'vision_title') ?: 'Our Vision' ?></h2>
          <p><?= ac('about', 'vision_body') ?></p>
        </div>

        <div class="abd-card" id="abdCard">
          <?php if (!empty($abhero_video)): ?>
          <video src="<?= htmlspecialchars($abhero_video) ?>" muted loop playsinline autoplay preload="auto"></video>
          <?php endif; ?>
          <canvas id="abdCardArt" aria-hidden="true"></canvas>
        </div>

        <div class="abd-miss" id="abdMiss">
          <h3><?= ac('about', 'mission_title') ?: 'Our Mission' ?></h3>
          <div class="abd-grid">
            <?php foreach ($mission as $i => $m): ?>
              <div class="abd-mcard"><span class="n"><?= sprintf('%02d', (int)$i + 1) ?></span><p><?= htmlspecialchars($atr($m, 'teks')) ?></p></div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
  </div><!-- /.abh-stack -->
  <script src="<?= theme_asset('assets/js/abouthero.js') ?>" defer></script>
  <script src="<?= theme_asset('assets/js/aboutscene.js') ?>" defer></script>

  <?php
  // Our Milestone — official validated timeline (exact copy of the client's data).
  // Horizontal journey: scroll travels sideways through the years. Photos are
  // placeholders (design3/*), swappable here. [year, items[], image(uploads path)]
  $mile_data = [
    ['2015', ['Established on May 8th, 2015'], 'design3/office-plant.jpg'],
    ['2016', ['Trusted Solution Provider Dell Technologies', 'Solution Provider Professional of VMware by Broadcom'], 'design3/office-desks.jpg'],
    ['2017', ['Dell Technologies Platinum Partner', 'Partnership with Microsoft'], 'design3/team-meeting.jpg'],
    ['2018', ['Dell Technologies Titanium Partner', 'Advanced VMware by Broadcom'], 'design3/glass-facade.jpg'],
    ['2019', ['Partnership with Veeam', 'Partnership with Commvault'], 'design3/office-open.jpg'],
    ['2020', ['Partnership with Cisco', 'Partnership with Fortinet'], 'design3/monitor-dark.jpg'],
    ['2021', ['Partnership with RedHat'], 'design3/desk-window.jpg'],
    ['2022', ['Partnership with NVIDIA', 'Partnership with Weka'], 'design3/ai-phone.jpg'],
    ['2023', ['Partnership with Sangfor', 'Partnership with Nutanix', 'Partnership with HYCU'], 'design3/office-corridor.jpg'],
    ['2024', ['Dell Advanced Performing Services', 'Partnership with Elastic', 'Partnership with Cyble', 'Partnership with Rafay'], 'design3/team-work.jpg'],
    ['2025', ['Partnership with infraon', 'Partnership with SenseTime', 'Partnership with Xeratic', 'Partner with Soca'], 'design3/imac-design.jpg'],
    ['Present', ['Partnership with AMD', 'Partnership with T-Innoware', 'Partnership with Redis'], 'design3/towers-up.jpg'],
  ];
  // Photo override: let an admin swap ANY milestone photo from the CMS
  // (Admin → Tentang Kami → Milestone → "Gambar milestone"), matched by year.
  // The curated bullet text above stays authoritative; only the image changes.
  // Keyed lowercase; a row flagged "now" also answers for the "Present" slide.
  $mile_img_by_year = [];
  foreach ($milestones as $m) {
      $gb = trim((string)($m['gambar'] ?? ''));
      if ($gb === '') continue;
      $src = preg_match('#^(https?:|/|data:)#', $gb) ? $gb : uploads_url($gb);
      $yk = strtolower(trim((string)($m['tahun'] ?? '')));
      if ($yk !== '') $mile_img_by_year[$yk] = $src;
      if (($m['kode'] ?? '') === 'now') $mile_img_by_year['present'] = $src;
  }
  // Client: show the NEWEST year first everywhere — the journey starts at Present
  // and travels back through the years.
  $mile_data = array_reverse($mile_data);
  $mile_n = count($mile_data);
  ?>
  <section class="mj-wrap" id="mjWrap" aria-label="Our Milestone">
    <div class="mj-pin">
      <div class="mj-head">
        <h2 class="notranslate" translate="no">Our <span class="b">Milestone</span></h2>
      </div>
      <div class="mj-stage"><div class="mj-track notranslate" id="mjTrack" translate="no">
        <?php foreach ($mile_data as $m): list($yr, $items, $img) = $m; ?>
          <div class="mj-slide">
            <div class="mj-txt">
              <div class="mj-yrow">
                <span class="mj-bar" aria-hidden="true"></span>
                <div class="mj-ycol"><div class="mj-year"><?= htmlspecialchars($yr) ?></div><span class="mj-uline" aria-hidden="true"></span></div>
              </div>
              <?php if (count($items) > 1): ?>
                <ul class="mj-list"><?php foreach ($items as $it): ?><li><?= htmlspecialchars($it) ?></li><?php endforeach; ?></ul>
              <?php else: ?>
                <div class="mj-single"><?= htmlspecialchars($items[0] ?? '') ?></div>
              <?php endif; ?>
            </div>
            <div class="mj-media"><img src="<?= htmlspecialchars($mile_img_by_year[strtolower($yr)] ?? uploads_url($img)) ?>" alt=""></div>
          </div>
        <?php endforeach; ?>
      </div></div>
      <div class="mj-rail notranslate" id="mjRail" translate="no">
        <div class="mj-line"></div><div class="mj-fill" id="mjFill"></div><div class="mj-head-dot" id="mjDot"></div>
        <?php foreach ($mile_data as $i => $m): ?>
          <div class="mj-yr" style="left:<?= $mile_n > 1 ? (($i / ($mile_n - 1)) * 100) : 0 ?>%"><b></b><?= htmlspecialchars($m[0]) ?></div>
        <?php endforeach; ?>
      </div>
      <div class="mj-hint" aria-hidden="true">hover a photo to travel through the years &rarr;</div>
    </div>
  </section>
  <script src="<?= theme_asset('assets/js/aboutmile.js') ?>" defer></script>

  <!-- Our Value — ICARE constellation (dark, scroll-scrubbed). The ICARE letters
       (wireframe + corner ticks) stay readable; scrolling wires each value card in
       one-by-one via a drawing cable, with the active letter lit. Motion in
       aboutvalue.js; collapses to a static stack on mobile. CMS: about_items 'value'. -->
  <section class="icv-wrap notranslate" id="icvWrap" translate="no" aria-label="Our Value — ICARE">
    <div class="icv-pin">
      <div class="icv-inner">
        <canvas class="icv-net" id="icvNet" aria-hidden="true"></canvas>
        <div class="icv-head">
          <h2><?= ac('about', 'values_eyebrow') ?: 'Our' ?> <span class="hl"><?= ac('about', 'values_title') ?: 'Value' ?></span></h2>
        </div>
        <div class="icv-letters" id="icvLetters">
          <?php foreach ($values as $v): ?>
            <div class="icv-ltr" data-k="<?= htmlspecialchars($v['kode'] ?? '') ?>"><i class="tl"></i><i class="br"></i><?= htmlspecialchars($v['kode'] ?? '') ?><span class="cap"><?= htmlspecialchars($atr($v, 'judul')) ?></span></div>
          <?php endforeach; ?>
        </div>
        <div class="icv-cards" id="icvCards">
          <?php
          // ICARE value icons (3D glow set). Mapped by value code; falls back to the
          // letter when a code has no matching icon. uploads/about/value/<kode>.png
          $icv_icons = ['I','C','A','R','E'];
          foreach ($values as $v):
            $v_code = strtoupper(trim((string)($v['kode'] ?? '')));
            $v_icon = in_array($v_code, $icv_icons, true)
              ? uploads_url('about/value/'.strtolower($v_code).'.png') : '';
            $v_title = mb_convert_case($atr($v, 'judul'), MB_CASE_TITLE, 'UTF-8');
          ?>
            <div class="icv-card">
              <?php if ($v_icon): ?>
                <span class="lb lb-ic"><img src="<?= htmlspecialchars($v_icon) ?>" alt="<?= htmlspecialchars($v_title) ?>" loading="lazy" decoding="async"></span>
              <?php else: ?>
                <span class="lb"><?= htmlspecialchars($v_code) ?></span>
              <?php endif; ?>
              <div class="t"><?= htmlspecialchars($v_title) ?></div>
              <div class="d"><?= htmlspecialchars($atr($v, 'teks')) ?></div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>
  <script src="<?= theme_asset('assets/js/aboutvalue.js') ?>" defer></script>

  <!-- Awards — "3D Spotlight Coverflow" (light, scroll-scrubbed). Trophies rotate
       through a central spotlight; the centred card is big & clear with its year,
       and the org + title read below. Motion in aboutawards.js; static grid on
       mobile. CMS: about_items 'award' (tahun / teks=org / judul / gambar). -->
  <?php if ($awards): $awn = count($awards);
    // Year pagination (like "Our Milestone"): distinct years → index of that year's
    // first award card in the coverflow. $awards is already sorted newest → oldest.
    $aw_years = [];
    foreach ($awards as $aw_idx => $aw_row) {
      $aw_y = trim((string)($aw_row['tahun'] ?? ''));
      if ($aw_y !== '' && !isset($aw_years[$aw_y])) $aw_years[$aw_y] = $aw_idx;
    }
  ?>
  <section class="aw-wrap" id="awWrap" aria-label="Awards">
    <div class="aw-pin">
      <div class="aw-glow" aria-hidden="true"></div>
      <div class="aw-head">
        <div class="aw-eyebrow notranslate" translate="no">Hall of Fame</div>
        <h2 class="aw-title notranslate" translate="no">A Decade of <span class="hl">Recognition</span></h2>
        <div class="aw-stat"><b><?= $awn ?>+</b><span>awards &amp; recognitions</span></div>
      </div>
      <div class="aw-stage" id="awStage">
        <?php foreach ($awards as $a): $ai = $aimgu($a);
          // Plain text only — strip any stray HTML (e.g. a <p> wrapper from the CMS field) + decode entities.
          $a_org = trim(strip_tags(html_entity_decode((string)$atr($a, 'teks'), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
          $a_ttl = trim(strip_tags(html_entity_decode((string)$atr($a, 'judul'), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
          $a_year = trim((string)($a['tahun'] ?? ''));
        ?>
          <div class="aw-card" data-org="<?= htmlspecialchars($a_org) ?>" data-ttl="<?= htmlspecialchars($a_ttl) ?>">
            <?php if ($a_year !== ''): ?><span class="yr"><?= htmlspecialchars($a_year) ?></span><?php endif; ?>
            <div class="ph"><?php if ($ai): ?><img src="<?= htmlspecialchars($ai) ?>" alt="<?= htmlspecialchars($a_ttl) ?>" loading="lazy" data-fallback="bg"><?php else: ?><span class="ab-ph">Sertifikat</span><?php endif; ?></div>
            <div class="cap"><?php if ($a_org !== ''): ?><span class="co"><?= htmlspecialchars($a_org) ?></span><?php endif; ?><?= htmlspecialchars($a_ttl) ?></div>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="aw-info" id="awInfo"><div class="org"></div><div class="ttl"></div></div>
      <?php if (count($aw_years) > 1): $ayn = count($aw_years); $aw_yi = 0; ?>
      <!-- Year pagination — mirrors "Our Milestone" rail; click a year to jump. -->
      <div class="aw-rail" id="awRail">
        <div class="aw-line"></div><div class="aw-fill" id="awFill"></div><div class="aw-head-dot" id="awDot"></div>
        <?php foreach ($aw_years as $aw_y => $aw_cidx): ?>
          <div class="aw-yr" data-idx="<?= (int)$aw_cidx ?>" style="left:<?= $ayn > 1 ? (($aw_yi / ($ayn - 1)) * 100) : 0 ?>%"><b></b><?= htmlspecialchars($aw_y) ?></div>
        <?php $aw_yi++; endforeach; ?>
      </div>
      <?php endif; ?>
      <div class="aw-hint notranslate" translate="no" data-idhtml="Arahkan kursor ke penghargaan atau klik tahun untuk menjelajah &rarr;" aria-hidden="true">hover an award, or click a year, to travel &rarr;</div>
    </div>
  </section>
  <script src="<?= theme_asset('assets/js/aboutawards.js') ?>" defer></script>
  <?php endif; ?>

  <!-- Our Quality Standards — "Trust Seals" (dark band). International standard
       marks become framed plaques on a dark wall; each reveals with a light sweep
       as the band enters view, tied by a glowing trust rail. Motion in
       aboutquality.js; static stack on mobile. CMS: about_items 'quality'. -->
  <?php if ($quality): $qn = count($quality); ?>
  <section class="qs" id="qsSec" aria-label="Our Quality Standards">
    <canvas class="qs-bg" id="qsBg" aria-hidden="true"></canvas>
    <div class="qs-head">
      <div class="qs-eyebrow">Accredited &amp; Certified</div>
      <h2><?= ac('about', 'quality_title', true) ?></h2>
      <p><?= ac('about', 'quality_intro') ?></p>
    </div>
    <div class="qs-rail-wrap<?= $qn > 3 ? ' many' : '' ?>">
      <div class="qs-rail" aria-hidden="true"><i id="qsFill"></i></div>
      <div class="qs-grid" id="qsGrid" style="--n:<?= min(5, max(1, $qn)) ?>">
        <?php foreach ($quality as $q): $qi = $aimgu($q);
          $q_ttl = trim((string)$atr($q, 'judul'));
          $q_sub = trim((string)$atr($q, 'teks'));
        ?>
          <div class="qs-card">
            <span class="qs-node" aria-hidden="true"></span>
            <div class="qs-frame"><?php if ($qi): ?><img src="<?= htmlspecialchars($qi) ?>" alt="<?= htmlspecialchars($q_ttl) ?>" loading="lazy" data-fallback="bg"><?php else: ?><span class="ab-ph"><?= htmlspecialchars($q_ttl) ?: 'Logo' ?></span><?php endif; ?></div>
            <?php if ($q_ttl !== '' || $q_sub !== ''): ?>
            <div class="qs-meta"><?php if ($q_ttl !== ''): ?><div class="t"><?= htmlspecialchars($q_ttl) ?></div><?php endif; ?><?php if ($q_sub !== ''): ?><div class="s"><?= htmlspecialchars($q_sub) ?></div><?php endif; ?></div>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="qs-foot">Independently audited &amp; internationally accredited</div>
  </section>
  <script src="<?= theme_asset('assets/js/aboutquality.js') ?>" defer></script>
  <?php endif; ?>

  <!-- Technical Credentials — "Brand Credential Wall" (light, pinned & scroll-
       scrubbed). Vertical scroll walks through vendor categories; each category's
       badges light up one-by-one into a wall, the active category index highlights,
       and the tabs are clickable. Motion in aboutcert.js; static per-category grid
       on mobile. CMS: about_items 'cert' (grup = category). -->
  <?php if ($certs): $cwn = count($certsByBrand); $cwi = 0; ?>
  <section class="cw-wrap" id="cwWrap" aria-label="Technical Credentials" style="height:<?= max(320, $cwn * 115) ?>vh">
    <div class="cw-pin">
      <div class="cw-head">
        <div class="cw-eyebrow">Proven Professional</div>
        <h2><?= ac('about', 'certs_title', true) ?></h2>
        <p><?= ac('about', 'certs_intro') ?></p>
      </div>
      <div class="cw-body">
        <aside class="cw-side">
          <div class="cw-catwrap">
            <?php $cwi = 0; foreach ($certsByBrand as $brand => $items): ?>
              <div class="cw-cat<?= $cwi === 0 ? ' on' : '' ?>"><div class="n"><?= htmlspecialchars($brand) ?></div></div>
            <?php $cwi++; endforeach; ?>
          </div>
          <ol class="cw-nav" id="cwNav">
            <?php $cwi = 0; foreach ($certsByBrand as $brand => $items): ?>
              <li class="<?= $cwi === 0 ? 'on' : '' ?>" data-i="<?= $cwi ?>"><?= htmlspecialchars($brand) ?></li>
            <?php $cwi++; endforeach; ?>
          </ol>
        </aside>
        <div class="cw-wall" id="cwWall">
          <?php $cwi = 0; foreach ($certsByBrand as $brand => $items): ?>
            <div class="cw-layer<?= $cwi === 0 ? ' on' : '' ?><?= count($items) <= 3 ? ' few' : '' ?>">
              <div class="cw-mcat"><?= htmlspecialchars($brand) ?></div>
              <?php foreach ($items as $c): $ci = $aimgu($c); $c_cap = trim((string)$atr($c, 'judul')); ?>
                <div class="cw-badge">
                  <div class="bx"><?php if ($ci): ?><img src="<?= htmlspecialchars($ci) ?>" alt="<?= htmlspecialchars($c_cap) ?>" loading="lazy" data-fallback="bg"><?php else: ?><span class="ab-ph">Badge</span><?php endif; ?></div>
                  <?php if ($c_cap !== ''): ?><div class="cap"><?= htmlspecialchars($c_cap) ?></div><?php endif; ?>
                </div>
              <?php endforeach; ?>
            </div>
          <?php $cwi++; endforeach; ?>
        </div>
      </div>
    </div>
  </section>
  <script src="<?= theme_asset('assets/js/aboutcert.js') ?>" defer></script>
  <?php endif; ?>

</main>
<?php include theme_path('templates/layouts/footer.php'); ?>
