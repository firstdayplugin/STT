<?php
/**
 * Anima — Industry detail (route: /industri/[slug]). ONE shared template for every
 * industry; all copy is CMS-driven (industri + solusi_pilar + industri_pilar).
 * Redesign "Command Deck": cinematic hero → pinned, scroll-scrubbed pillar deck
 * where each pillar's capabilities assemble into a glowing constellation → light
 * CTA finale. Motion in inddeck.js; static stacked layout on mobile/reduced-motion.
 */
$db = $db ?? (class_exists('Database') ? Database::getInstance() : null);
$Q  = function (string $sql, array $p = []) use ($db) { try { return $db ? $db->fetchAll($sql, $p) : []; } catch (\Throwable $e) { return []; } };
$ind = $industri_data ?? [];
$iid = (int)($ind['id'] ?? 0);

$pillars = $Q("SELECT * FROM solusi_pilar WHERE is_active=1 ORDER BY urutan, id");
$cells = [];
foreach ($Q("SELECT * FROM industri_pilar WHERE industri_id = ?", [$iid]) as $cc) { $cells[(int)$cc['pilar_id']] = $cc; }

// Constellation icon: clean stroke line-icon (matches the sketch look) chosen by
// keyword from the capability title — NOT the uploaded raster icon, which renders
// as a boxed thumbnail and clashes with the dark HUD style.
$IDC_ICONS = [
  'server'   => '<rect x="3" y="4" width="18" height="7" rx="1.5"/><rect x="3" y="13" width="18" height="7" rx="1.5"/><path d="M7 7.5h.01M7 16.5h.01"/>',
  'database' => '<ellipse cx="12" cy="5.5" rx="8" ry="3"/><path d="M4 5.5v13c0 1.7 3.6 3 8 3s8-1.3 8-3v-13"/><path d="M4 12c0 1.7 3.6 3 8 3s8-1.3 8-3"/>',
  'cloud'    => '<path d="M17 18H7a4 4 0 0 1 0-8 5 5 0 0 1 9.6-1.3A3.5 3.5 0 0 1 17 18z"/>',
  'layers'   => '<path d="M12 3 3 7.5l9 4.5 9-4.5z"/><path d="M3 12l9 4.5L21 12"/><path d="M3 16.5 12 21l9-4.5"/>',
  'scale'    => '<path d="M12 4v16"/><path d="M5 8l-3 5a3 3 0 0 0 6 0z"/><path d="M19 8l-3 5a3 3 0 0 0 6 0z"/><path d="M5 8l7-2 7 2"/><path d="M7 20h10"/>',
  'shield'   => '<path d="M12 3l7 3v5c0 4.5-3 8-7 10-4-2-7-5.5-7-10V6z"/><path d="M9 12l2 2 4-4"/>',
  'gavel'    => '<path d="M3 21h9"/><path d="m6.5 16.5 4-4"/><path d="m8 8 5 5"/><path d="M7 11.5 11.5 7l5.5 5.5-4.5 4.5z"/><path d="m14 5 4 4"/>',
  'bot'      => '<rect x="4" y="8" width="16" height="11" rx="2.5"/><path d="M12 8V4M8 13h.01M16 13h.01M9 16h6"/>',
  'brain'    => '<path d="M9.5 4a2.5 2.5 0 0 0-2.4 1.8A3 3 0 0 0 5 11a3 3 0 0 0 1.2 5.5A2.5 2.5 0 0 0 11 18V5.5A1.5 1.5 0 0 0 9.5 4z"/><path d="M14.5 4a2.5 2.5 0 0 1 2.4 1.8A3 3 0 0 1 19 11a3 3 0 0 1-1.2 5.5A2.5 2.5 0 0 1 13 18V5.5A1.5 1.5 0 0 1 14.5 4z"/>',
  'cpu'      => '<rect x="6" y="6" width="12" height="12" rx="2"/><rect x="9.5" y="9.5" width="5" height="5" rx="1"/><path d="M9 2v3M15 2v3M9 19v3M15 19v3M2 9h3M2 15h3M19 9h3M19 15h3"/>',
  'camera'   => '<rect x="3" y="7" width="18" height="12" rx="2"/><path d="M8.5 7 10 4.5h4L15.5 7"/><circle cx="12" cy="13" r="3"/>',
  'eye'      => '<path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"/><circle cx="12" cy="12" r="3"/>',
  'microscope'=> '<path d="M6 18h8"/><path d="M3 22h18"/><path d="M14 22a7 7 0 1 0 0-14h-1"/><path d="M9 14h2"/><path d="M8 6h6v4a2 2 0 0 1-2 2h-2a2 2 0 0 1-2-2z"/><path d="M12 6V3a1 1 0 0 0-1-1h-1a1 1 0 0 0-1 1v3"/>',
  'magnifier'=> '<circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>',
  'chart'    => '<path d="M3 3v18h18"/><path d="M7 14l3-3 3 3 5-5"/>',
  'trending' => '<path d="M3 17l6-6 4 4 7-7"/><path d="M17 8h4v4"/>',
  'alert'    => '<path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/><path d="M12 9v4M12 17h.01"/>',
  'gear'     => '<circle cx="12" cy="12" r="3"/><path d="M19 12a7 7 0 0 0-.1-1.2l2-1.6-2-3.4-2.4 1a7 7 0 0 0-2-1.2L14 2h-4l-.5 2.6a7 7 0 0 0-2 1.2l-2.4-1-2 3.4 2 1.6A7 7 0 0 0 5 12c0 .4 0 .8.1 1.2l-2 1.6 2 3.4 2.4-1a7 7 0 0 0 2 1.2L10 22h4l.5-2.6a7 7 0 0 0 2-1.2l2.4 1 2-3.4-2-1.6z"/>',
  'router'   => '<rect x="3" y="13" width="18" height="7" rx="2"/><path d="M7 16.5h.01M11 16.5h.01"/><path d="M16 17v-1M12 10V7M12 7a4 4 0 0 0-4 4M12 7a4 4 0 0 1 4 4"/>',
  'sitemap'  => '<rect x="9" y="3" width="6" height="4.5" rx="1"/><rect x="2" y="16.5" width="6" height="4.5" rx="1"/><rect x="16" y="16.5" width="6" height="4.5" rx="1"/><path d="M12 7.5v4M5 16.5v-2h14v2"/>',
  'wifi'     => '<path d="M2.5 8.5a15 15 0 0 1 19 0"/><path d="M5.5 12a11 11 0 0 1 13 0"/><path d="M8.5 15.3a6 6 0 0 1 7 0"/><path d="M12 18.5h.01"/>',
  'net'      => '<circle cx="5" cy="6" r="2"/><circle cx="19" cy="6" r="2"/><circle cx="12" cy="18" r="2"/><path d="M6.7 7.3 10.6 16M17.3 7.3 13.4 16M7 6h10"/>',
  'radar'    => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="4.5"/><path d="M12 12 19 9"/><circle cx="12" cy="12" r="1"/>',
  'firewall' => '<rect x="3" y="4" width="18" height="16" rx="1.5"/><path d="M3 9.3h18M3 14.6h18M9 4v5.3M15 9.3v5.3M9 14.6V20"/>',
  'globe'    => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18"/><path d="M12 3a14 14 0 0 1 0 18 14 14 0 0 1 0-18z"/>',
  'bug'      => '<rect x="8" y="7" width="8" height="11" rx="4"/><path d="M8 11H4M8 15H4M16 11h4M16 15h4M9 7.5 7.5 4.5M15 7.5 16.5 4.5M12 18v3"/>',
  'target'   => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.5"/>',
  'fingerprint'=> '<path d="M12 5a7 7 0 0 0-7 7v3"/><path d="M12 8.5a3.5 3.5 0 0 0-3.5 3.5v4"/><path d="M12 12v4.5"/><path d="M19 12a7 7 0 0 0-3-5.7"/><path d="M15.5 12v1.5a5 5 0 0 1-1 3.5"/>',
  'key'      => '<circle cx="8" cy="8" r="4.5"/><path d="m11.2 11.2 8 8M16.5 16.5 18.5 14.5M18.5 18.5 20.5 16.5"/>',
  'lock'     => '<rect x="4" y="11" width="16" height="9" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/>',
  'envelope' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/>',
  'clock'    => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
  'wrench'   => '<path d="M14.7 6.3a4 4 0 0 1-5 5L4 17v3h3l5.7-5.7a4 4 0 0 1 5-5z"/>',
  'clipboard'=> '<rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2H9z"/><path d="m8.5 13 2 2 4-4"/>',
  'people'   => '<circle cx="8" cy="8" r="3"/><circle cx="17" cy="9" r="2.5"/><path d="M3 19.5a5 5 0 0 1 10 0M14 19a4.2 4.2 0 0 1 7-2"/>',
  'headset'  => '<path d="M4 13v-1a8 8 0 0 1 16 0v1"/><rect x="2.5" y="13" width="4" height="6" rx="1.8"/><rect x="17.5" y="13" width="4" height="6" rx="1.8"/><path d="M20 19a4 4 0 0 1-4 3h-2"/>',
  'broadcast'=> '<circle cx="12" cy="12" r="2"/><path d="M8.2 8.2a6 6 0 0 0 0 7.6M15.8 8.2a6 6 0 0 1 0 7.6M5.5 5.5a10 10 0 0 0 0 13M18.5 5.5a10 10 0 0 1 0 13"/>',
  'shopping' => '<path d="M5 8h14l-1 12H6z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/>',
  'factory'  => '<path d="M3 21V10l6 4V10l6 4V7l6 4v10z"/><path d="M3 21h18M7 17h.01M12 17h.01M16 17h.01"/>',
  'iot'      => '<circle cx="12" cy="12" r="2.5"/><circle cx="12" cy="4" r="1.5"/><circle cx="12" cy="20" r="1.5"/><circle cx="4" cy="12" r="1.5"/><circle cx="20" cy="12" r="1.5"/><path d="M12 9.5v-4M12 14.5v4M9.5 12h-4M14.5 12h4"/>',
  'heart'    => '<path d="M12 20s-7-4.6-7-10a4 4 0 0 1 7-2.5A4 4 0 0 1 19 10c0 5.4-7 10-7 10z"/><path d="M6.5 11h2.5l1-1.8L12 13l1-2h4.5"/>',
  'stethoscope'=> '<path d="M5 3v5a4 4 0 0 0 8 0V3"/><path d="M4.5 3h1.5M12 3h1.5"/><path d="M9 12v2a5 5 0 0 0 10 0v-1"/><circle cx="19" cy="11" r="2"/>',
  'satellite'=> '<path d="m6 10-3 3 4 4 3-3z"/><path d="m9 7 8 8"/><path d="m13 11 4-4"/><path d="M14 4a6 6 0 0 1 6 6"/><path d="M7 17a3 3 0 0 1-3 3"/>',
  'leaf'     => '<path d="M4 20c0-8 6-14 16-14 0 10-6 14-14 14a6 6 0 0 1-2-.3z"/><path d="M4.5 19.5C7 14 11 11 16 10"/>',
  'gauge'    => '<path d="M4 18a8 8 0 1 1 16 0"/><path d="m12 18 4-5"/><circle cx="12" cy="18" r="1.2"/>',
  'refresh'  => '<path d="M20.5 12a8.5 8.5 0 1 1-2.8-6.3"/><path d="M20.5 4v5h-5"/>',
  'plug'     => '<path d="M9 2v6M15 2v6"/><path d="M7 8h10v2.5a5 5 0 0 1-10 0z"/><path d="M12 15.5V22"/>',
  'monitor'  => '<rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/><path d="m7.5 10 2.5 2 3.5-4"/>',
  'bolt'     => '<path d="M12 2 4 13h6l-1 9 9-12h-6z"/>',
  'endpoint' => '<rect x="3" y="4" width="18" height="12" rx="2"/><path d="M2 20h20"/><path d="m9 8-2 2 2 2M14 8l2 2-2 2"/>',
  'file'     => '<path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/><path d="M14 3v6h6"/>',
];
// Ordered keyword → icon (specific acronyms/domain nouns first, generic catch-alls last).
$IDC_MAP = [
  'next-generation firewall'=>'firewall','ngfw'=>'firewall',
  'web application firewall'=>'globe','waf'=>'globe',
  'ddos'=>'bolt','siem'=>'monitor','soar'=>'gear',
  'security operations'=>'radar','soc'=>'radar',
  'edr'=>'endpoint','ndr'=>'radar','xdr'=>'layers',
  'vapt'=>'bug','sd-wan'=>'router','sdn'=>'router','software-defined'=>'router',
  'hpc'=>'cpu','high-performance'=>'cpu','llm'=>'brain','language model'=>'brain',
  'pacs'=>'database','emr'=>'heart','iomt'=>'heart','cspm'=>'cloud','cni'=>'gavel',
  'cctv'=>'camera','mri'=>'microscope',
  'facial recognition'=>'fingerprint','video analytics'=>'camera','surveillance'=>'camera','camera'=>'camera',
  'computer vision'=>'microscope','visual inspection'=>'microscope','defect'=>'microscope','quality control'=>'microscope','inspection'=>'microscope','image enhancement'=>'eye','image'=>'eye','radiology'=>'microscope','pathology'=>'microscope',
  'patient assist'=>'stethoscope','triage'=>'heart','clinical'=>'heart','patient'=>'heart','hospital'=>'heart','medical'=>'heart',
  'shop-floor'=>'factory','production'=>'factory','industrial'=>'factory','manufactur'=>'factory','ot / ics'=>'factory','ics security'=>'factory','ot security'=>'factory','it & ot'=>'factory','it/ot'=>'factory','workplace safety'=>'factory',
  'satellite'=>'satellite','field & edge'=>'satellite','field'=>'satellite',
  'citizen'=>'globe','portal'=>'globe',
  'sustainab'=>'leaf','environmental'=>'leaf',
  'smart building'=>'iot','campus'=>'iot','iot data'=>'database','iot'=>'iot','sensor'=>'iot',
  'live commerce'=>'broadcast','streaming'=>'broadcast','commerce'=>'shopping','retail'=>'shopping',
  'virtual consultant'=>'headset','consultant'=>'headset',
  'firewall'=>'firewall','endpoint'=>'endpoint','zero trust'=>'key',
  'penetration'=>'bug','pentest'=>'bug','vulnerab'=>'bug',
  'posture assessment'=>'target','security posture'=>'target','risk assessment'=>'trending',
  'threat intel'=>'alert','threat detection'=>'radar','unified threat'=>'radar',
  'digital forensic'=>'fingerprint','forensic'=>'fingerprint','digital evidence'=>'fingerprint','evidence'=>'fingerprint','criminal intelligence'=>'fingerprint','biometric'=>'fingerprint',
  'cyber drill'=>'clipboard','drill'=>'clipboard','security awareness'=>'clipboard','awareness'=>'clipboard',
  'table top'=>'people','exercise'=>'people',
  'patch'=>'wrench','incident response'=>'alert','email'=>'envelope',
  'encryption'=>'lock','data protection'=>'lock',
  'secure access'=>'key','identity'=>'key','access control'=>'key','smart access'=>'key',
  'managed security'=>'shield','cloud security'=>'cloud',
  'micro-segmentation'=>'sitemap','segmentation'=>'sitemap',
  'network security'=>'firewall','network protection'=>'firewall','industrial network'=>'firewall','network hardware'=>'router','wan'=>'net',
  'multi-site'=>'sitemap','converged'=>'sitemap',
  'connectivity'=>'wifi','reliable network'=>'wifi','networking'=>'wifi','remote it support'=>'wifi','remote'=>'wifi',
  'hyperscale'=>'server','data center'=>'server','datacenter'=>'server','data centers'=>'server',
  'hybrid cloud'=>'cloud','multi-cloud'=>'cloud','private cloud'=>'cloud','virtualization'=>'cloud','cloud'=>'cloud',
  'converged infrastructure'=>'layers',
  'edge computing'=>'cpu','edge'=>'cpu','compute'=>'cpu','processing'=>'cpu','gpu'=>'cpu',
  'high availability'=>'scale','high-availability'=>'scale','redundant'=>'scale','scalab'=>'scale','resilient'=>'scale','flexible'=>'scale','adaptive'=>'scale',
  'backup'=>'refresh','disaster recovery'=>'refresh','recovery'=>'refresh','continuity'=>'refresh','resiliency'=>'refresh','lifecycle'=>'refresh',
  'medical storage'=>'database','storage'=>'database','lakehouse'=>'database','data platform'=>'database','enterprise data'=>'database','data governance'=>'database',
  'capacity'=>'gauge','optimization'=>'gauge','efficiency'=>'gauge',
  'generative'=>'bot','genai'=>'bot','avatar'=>'bot','chatbot'=>'bot',
  'ai/ml'=>'brain','machine learning'=>'brain',
  'intelligent automation'=>'gear','automation report'=>'chart','automation operation'=>'gear','automation'=>'gear',
  'operational analytics'=>'chart','operational risk'=>'trending','operations'=>'gear','orchestr'=>'gear','automated resolution'=>'gear','resolution'=>'gear',
  'fraud'=>'alert','anomaly'=>'alert',
  'predictive maintenance'=>'wrench','asset intelligence'=>'wrench','asset lifecycle'=>'refresh','asset'=>'wrench','maintenance'=>'wrench',
  'predictive'=>'trending',
  'business intelligence'=>'chart','advanced analytics'=>'chart','dashboard'=>'chart','report'=>'chart','case analytics'=>'file',
  'customer interaction'=>'headset','customer experience'=>'headset','customer'=>'headset','cx'=>'headset','agent'=>'headset','experience'=>'headset',
  'collaboration'=>'people','modern workplace'=>'people','workplace'=>'people',
  'core system'=>'plug','integration'=>'plug',
  'document management'=>'file','document'=>'file',
  'compliance'=>'gavel','governance'=>'gavel','regulat'=>'gavel',
  '24/7'=>'clock','24x7'=>'clock','365'=>'clock','uptime'=>'clock','always'=>'clock',
  'monitoring'=>'eye','monitor'=>'eye','vision'=>'eye','threat'=>'alert',
  // generic catch-alls (last resort)
  'security'=>'shield','secure'=>'shield','protection'=>'shield','proteksi'=>'shield',
  'detection'=>'alert','platform'=>'layers',
  'analytic'=>'chart','insight'=>'trending','intelligence'=>'alert','business'=>'chart',
  'network'=>'net','data'=>'database','ai'=>'brain','smart'=>'iot',
];
// Ordered candidate icon keys for a capability title (most-specific first, de-duplicated).
$cap_keys = function (string $title) use ($IDC_MAP) {
    $t = function_exists('mb_strtolower') ? mb_strtolower(trim($title)) : strtolower(trim($title));
    $keys = [];
    if ($t === '') return $keys;
    foreach ($IDC_MAP as $kw => $ic) {
        if (strpos($t, $kw) !== false && !in_array($ic, $keys, true)) $keys[] = $ic;
    }
    return $keys;
};
// Pick a DISTINCT, name-matched icon within one constellation ($used tracked by ref).
$cap_pick = function (string $title, array &$used) use ($IDC_ICONS, $cap_keys) {
    $cands = $cap_keys($title);
    $pick = null;
    foreach ($cands as $c) { if (!in_array($c, $used, true)) { $pick = $c; break; } }
    if ($pick === null) {
        $pool = array_values(array_diff(array_keys($IDC_ICONS), $used));
        if (!$pool) $pool = array_keys($IDC_ICONS);
        $pick = $pool[ crc32($title) % count($pool) ];
    }
    $used[] = $pick;
    return '<svg viewBox="0 0 24 24">' . ($IDC_ICONS[$pick] ?? $IDC_ICONS['net']) . '</svg>';
};
// Gradient the trailing word(s) of a plain-text heading (honours [word] markers too).
$accent = function (string $raw): string {
    $raw = trim($raw);
    if ($raw === '') return '';
    if (strpos($raw, '[') !== false) return preg_replace('/\[(.+?)\]/u', '<span class="g">$1</span>', nbhyph(htmlspecialchars($raw, ENT_QUOTES, 'UTF-8')));
    $safe = nbhyph(htmlspecialchars($raw, ENT_QUOTES, 'UTF-8'));
    return preg_replace('/((?:\S+\s+)?\S+)(\s*)$/u', '<span class="g">$1</span>$2', $safe);
};

$ind_label = tr_field('industri', $iid, 'label', $ind['label'] ?? '');
$intro = tr_field('industri', $iid, 'intro', $ind['intro'] ?? '');
if (trim($intro) === '') $intro = get_content('industri', 'detail_intro', '');
$hero_img = !empty($ind['hero_image']) ? uploads_url($ind['hero_image']) : (!empty($ind['gambar']) ? uploads_url($ind['gambar']) : '');
$n = count($pillars);
$deck_h = max(560, 120 + $n * 160);   // pinned scrub travel (heavy): ~160vh / pillar

$seo = ['title' => ($ind_label ?: 'Industry') . ' — ' . get_setting('site_name', 'Sapta Tunas Teknologi'),
        'description' => mb_substr(strip_tags($intro), 0, 160)];
$anima_body_class = 'page-inner';
include theme_path('templates/layouts/header.php');
?>
<main class="page-body idc-page">

  <!-- Cinematic hero: industry photo + data-network + scan sweep + cursor parallax. -->
  <section class="idc-hero<?= $hero_img === '' ? ' idc-hero--plain' : '' ?>"<?= $hero_img !== '' ? ' style="--idc-photo:url(' . htmlspecialchars($hero_img) . ')"' : '' ?>>
    <div class="idc-photo" aria-hidden="true"></div>
    <div class="idc-hero-ov" aria-hidden="true"></div>
    <canvas class="idc-net" id="idcNet" aria-hidden="true"></canvas>
    <div class="idc-scan" aria-hidden="true"></div>
    <div class="idc-hero-in">
      <div class="idc-eye"><?= htmlspecialchars(get_content('industri', 'detail_eyebrow', 'Industries')) ?></div>
      <h1 class="idc-h1 notranslate" translate="no"><?= $accent($ind_label) ?></h1>
      <?php if (trim($intro) !== ''): ?><p class="idc-intro"><?= strip_tags(str_replace('</p>', ' ', (string)$intro), '<b><strong><i><em><a><br><span>') ?></p><?php endif; ?>
    </div>
    <?php if ($pillars): ?><div class="idc-cue" aria-hidden="true"><?= htmlspecialchars(t('scroll', 'Scroll')) ?></div><?php endif; ?>
  </section>

  <?php if ($pillars): ?>
  <!-- Pinned pillar deck. Each .idc-panel dwells sharp, then crossfades; its
       capability constellation assembles from the `fitur` icons. -->
  <section class="idc-deck" id="idcDeck" style="height:<?= (int)$deck_h ?>vh" aria-label="<?= htmlspecialchars($ind_label) ?> — solution pillars">
    <div class="idc-pin">
      <canvas class="idc-dust" id="idcDust" aria-hidden="true"></canvas>
      <div class="idc-deck-eye"><?= htmlspecialchars(get_content('industri', 'detail_pillars_eyebrow', 'Solutions by Pillar')) ?></div>
      <div class="idc-rail" id="idcRail">
        <span class="idc-rail-line" aria-hidden="true"></span>
        <?php foreach ($pillars as $i => $pl): $rl_nama = tr_field('solusi_pilar', (int)$pl['id'], 'nama', $pl['nama']); ?>
          <button type="button" class="<?= $i === 0 ? 'on' : '' ?>" aria-label="<?= htmlspecialchars($rl_nama) ?>"><span class="rl notranslate" translate="no"><?= htmlspecialchars($rl_nama) ?></span><span class="idx"><?= sprintf('%02d', $i + 1) ?></span><span class="d"></span></button>
        <?php endforeach; ?>
      </div>
      <div class="idc-stage">
        <?php foreach ($pillars as $i => $pl):
          $cell = $cells[(int)$pl['id']] ?? null;
          $pilar_nama = tr_field('solusi_pilar', (int)$pl['id'], 'nama', $pl['nama']);
          $pilar_desk = tr_field('solusi_pilar', (int)$pl['id'], 'deskripsi', $pl['deskripsi'] ?? '');
          $heading = ($cell && $cell['heading'] !== null && $cell['heading'] !== '')
                   ? tr_field('industri_pilar', (int)$cell['id'], 'heading', $cell['heading']) : $pilar_nama;
          $konten  = ($cell && $cell['konten'] !== null && $cell['konten'] !== '')
                   ? tr_field('industri_pilar', (int)$cell['id'], 'konten', $cell['konten']) : ('<p>' . pt($pilar_desk) . '</p>');
          $fitur = [];
          if (!empty($cell['fitur'])) { $d = json_decode($cell['fitur'], true); if (is_array($d)) $fitur = $d; }
        ?>
        <article class="idc-panel<?= $i === 0 ? ' show' : '' ?>"<?= $i === 0 ? '' : ' style="opacity:0;visibility:hidden"' ?>>
          <div class="idc-txt">
            <div class="idc-num idc-rv d1"><?= sprintf('%02d', $i + 1) ?><span class="idc-num-tot">/<?= sprintf('%02d', count($pillars)) ?></span></div>
            <div class="idc-peye idc-rv d2"><?= htmlspecialchars($pilar_nama) ?></div>
            <h2 class="idc-ph idc-rv d2 notranslate" translate="no"><?= $accent($heading) ?></h2>
            <div class="idc-prose idc-rv d3"><?= $konten ?></div>
          </div>
          <div class="idc-con">
            <canvas aria-hidden="true"></canvas>
            <?php $con_used = []; /* distinct icons per constellation */ ?>
            <?php if ($fitur): foreach ($fitur as $k => $f):
              $f_title = trim((string)($f['judul'] ?? ''));
              $f_teks  = trim((string)($f['teks'] ?? ''));
              $has = $f_teks !== '';
              $f_svg = $cap_pick($f_title, $con_used);
            ?>
              <?php if ($has): ?>
              <button type="button" class="idc-node has-detail<?= $k === 0 ? ' lead' : '' ?>" aria-haspopup="dialog">
                <span class="idc-dot"><?= $f_svg ?></span>
                <span class="idc-lb"><?= htmlspecialchars($f_title) ?></span>
                <div class="idc-nd" hidden><?= $f_teks ?></div>
              </button>
              <?php else: ?>
              <div class="idc-node<?= $k === 0 ? ' lead' : '' ?>">
                <span class="idc-dot"><?= $f_svg ?></span>
                <span class="idc-lb"><?= htmlspecialchars($f_title) ?></span>
              </div>
              <?php endif; ?>
            <?php endforeach; endif; ?>
          </div>
        </article>
        <?php endforeach; ?>
      </div>
      <div class="idc-scrollcue" id="idcScrollCue" aria-hidden="true"><span class="idc-sc-t"><?= htmlspecialchars(t('scroll', 'Scroll')) ?> to explore</span><span class="idc-sc-a"><i></i><i></i><i></i></span></div>
    </div>
    <!-- capability detail popover (fixed overlay; filled from the clicked node) -->
    <div class="idc-modal" id="idcModal" hidden>
      <div class="idc-modal-scrim" data-idc-close></div>
      <div class="idc-modal-card" role="dialog" aria-modal="true" aria-labelledby="idcModalT">
        <button type="button" class="idc-modal-x" data-idc-close aria-label="<?= htmlspecialchars(t('close', 'Close')) ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        <div class="idc-modal-head"><span class="idc-modal-ic" id="idcModalIc" aria-hidden="true"></span><h3 class="idc-modal-t" id="idcModalT"></h3></div>
        <div class="idc-modal-body" id="idcModalBody"></div>
      </div>
    </div>
  </section>
  <script src="<?= theme_asset('assets/js/inddeck.js') ?>" defer></script>
  <?php endif; ?>

  <?php
  // Light CTA finale (shared .cf; reveal + particles in ctafinale.js).
  $cta_title = get_content('industri', 'detail_cta_title', 'Ready to power the future of [' . ($ind_label ?: 'your business') . '?]');
  $cta_text  = get_content('industri', 'detail_cta_text', "Discuss your infrastructure, security, data, and AI needs with a partner trusted by global technology leaders.");
  $cta_label = get_content('industri', 'detail_cta_label', t('contact_us', "Let's Discuss Your Needs"));
  $cta_arrow = '<svg viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';
  ?>
  <section class="cf notranslate" translate="no" aria-label="Contact">
    <canvas class="cf-bg" id="cfBg" aria-hidden="true"></canvas>
    <span class="au au1" aria-hidden="true"></span><span class="au au2" aria-hidden="true"></span><span class="au au3" aria-hidden="true"></span>
    <span class="ring" aria-hidden="true"></span>
    <div class="cf-in">
      <?php $cta_eye = get_content('industri', 'detail_cta_eyebrow', 'Start your transformation'); if (trim($cta_eye) !== ''): ?><div class="cf-eye"><?= htmlspecialchars($cta_eye) ?></div><?php endif; ?>
      <h2 class="cf-h notranslate" translate="no" data-text="<?= htmlspecialchars($cta_title, ENT_QUOTES, 'UTF-8') ?>"></h2>
      <p class="cf-p"><?= htmlspecialchars($cta_text) ?></p>
      <div class="cf-btns">
        <a class="btn btn-p" href="<?= htmlspecialchars(url('contact-us')) ?>"><?= htmlspecialchars($cta_label) ?> <?= $cta_arrow ?></a>
      </div>
    </div>
  </section>
  <script src="<?= theme_asset('assets/js/ctafinale.js') ?>" defer></script>
</main>
<?php include theme_path('templates/layouts/footer.php'); ?>
