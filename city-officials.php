<?php
$officials = [];
$file = __DIR__ . '/data/officials.json';
if (is_file($file)) {
  $data = json_decode(file_get_contents($file), true);
  if (is_array($data)) $officials = array_values(array_filter($data, 'is_array'));
}
$mayor = null; $viceMayor = null; $council = [];
foreach ($officials as $official) {
  $role = strtolower((string)($official['position'] ?? ''));
  if (strpos($role, 'vice mayor') !== false) $viceMayor = $official;
  elseif (strpos($role, 'mayor') !== false) $mayor = $official;
  else $council[] = $official;
}
function officialEsc($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
/* Match portraits by the official's surname before using generic stored filenames.
   Only consider local images in static/officials, and keep verified site backups. */
function officialSurnameTokens(string $name): array {
  $name = preg_replace('/^HON\\.?\\s+/i', '', trim($name));
  $parts = preg_split('/\\b[A-Z]\\.\\s+/u', $name);
  $surname = trim(end($parts));
  if (count($parts) === 1) {
    $words = preg_split('/\\s+/u', $surname);
    $surname = end($words);
  }
  $tokens = preg_split('/[^a-z]+/', strtolower($surname));
  return array_values(array_filter($tokens, static function ($word) {
    return strlen($word) >= 4 && !in_array($word, ['guzman_de'], true);
  }));
}
function officialPhoto(array $official): string {
  $name = (string)($official['name'] ?? '');
  $tokens = officialSurnameTokens($name);
  $localDirectory = __DIR__ . '/static/officials';
  if (is_dir($localDirectory)) {
    foreach (glob($localDirectory . '/*') ?: [] as $candidate) {
      if (!is_file($candidate) || !preg_match('/\\.(?:png|jpe?g|webp|gif)$/i', $candidate)) continue;
      $filename = strtolower(pathinfo($candidate, PATHINFO_FILENAME));
      foreach ($tokens as $surname) {
        if (strpos($filename, $surname) !== false) {
          return 'static/officials/' . rawurlencode(basename($candidate));
        }
      }
    }
  }
  $photo = trim((string)($official['image'] ?? ''));
  if ($photo !== '') {
    if (preg_match('~^https://(?:i[0-3]\.wp\.com/koronadal\.gov\.ph|koronadal\.gov\.ph)/~i', $photo)) return $photo;
    if (preg_match('~^static/officials/[a-z0-9_.-]+\.(?:png|jpe?g|webp|gif)$~i', $photo) && is_file(__DIR__ . '/' . $photo)) return $photo;
  }
  $fallback = trim((string)($official['fallback_image'] ?? ''));
  return preg_match('~^https://(?:i[0-3]\\.wp\\.com/koronadal\\.gov\\.ph|koronadal\\.gov\\.ph)/~i', $fallback) ? $fallback : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="theme-color" content="#ffffff">
<title>City Government & Officials | City of Koronadal</title>
<meta name="description" content="Know the executive and legislative branches and elected officials of the City Government of Koronadal.">
<link rel="icon" href="favicon.ico">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="city-portal.css?v=20261226-3" />
  <link rel="stylesheet" href="portal-theme.css?v=20261226-3">
  <link rel="stylesheet" href="gateway-layout.css?v=20261226-3">
  <link rel="stylesheet" href="portal-intro.css?v=2">
  <script src="portal-intro.js?v=1"></script>
  <script src="portal-media.js?v=1"></script>
</head>
<body class="officials-page civic-government-page">
<div class="kd-portal-intro" id="kdPortalIntro" role="status" aria-label="Welcome to Koronadal App">
  <div class="kd-intro-emblem" aria-hidden="true">
    <span class="kd-intro-orbit"></span>
    <span class="kd-intro-orbit kd-intro-orbit-secondary"></span>
    <div class="kd-intro-seal"><img src="./Logo.png" alt="" width="108" height="108" fetchpriority="high"></div>
  </div>
  <div class="kd-intro-title"><span>Welcome to</span><strong>Koronadal App</strong></div>
  <span class="kd-intro-progress" aria-hidden="true"></span>
</div>
<header class="kd-site-header">
  <div class="kd-site-header-inner">
    <a class="kd-site-brand" href="./"><img src="./Logo.png" alt="City of Koronadal seal" width="64" height="64"><span><strong>Koronadal Digital Gateway</strong><small>City of Koronadal Online Services</small></span></a>
    <nav class="kd-site-nav" aria-label="Main navigation">
      <a href="./"><i class="fas fa-house" aria-hidden="true"></i><span>Home</span></a>
      <a href="./#services"><i class="fas fa-grip" aria-hidden="true"></i><span>Services</span></a>
      <a href="mayor-corner"><i class="fas fa-landmark" aria-hidden="true"></i><span>Mayor's Corner</span></a>
      <a href="city-officials" class="active" aria-current="page"><i class="fas fa-users" aria-hidden="true"></i><span>Leadership</span></a>
      <a href="emergency-contacts" class="kd-emergency-link"><i class="fas fa-phone-volume" aria-hidden="true"></i><span>Emergency</span></a>
    </nav>
  </div>
</header>
<nav class="kd-mobile-nav" aria-label="Mobile navigation">
      <a href="./"><i class="fas fa-house" aria-hidden="true"></i><span>Home</span></a>
      <a href="./#services"><i class="fas fa-grip" aria-hidden="true"></i><span>Services</span></a>
      <a href="mayor-corner"><i class="fas fa-landmark" aria-hidden="true"></i><span>Mayor's Corner</span></a>
      <a href="city-officials" class="active" aria-current="page"><i class="fas fa-users" aria-hidden="true"></i><span>Leadership</span></a>
      <a href="emergency-contacts" class="kd-emergency-link"><i class="fas fa-phone-volume" aria-hidden="true"></i><span>Emergency</span></a>
</nav>
<main class="cg-main">
  <section class="cg-hero">
    <span class="cg-kicker"><i class="fas fa-landmark" aria-hidden="true"></i> CITY GOVERNMENT</span>
    <h1>Government of Koronadal</h1>
    <p>Know how our city government serves residents through its executive offices, legislative council, and barangay communities.</p>
  </section>
  <section class="cg-section" aria-labelledby="cgStructure">
    <div class="cg-heading"><span>LOCAL GOVERNMENT</span><h2 id="cgStructure">How the City Government Works</h2><p>Three important parts of local government work together to deliver services.</p></div>
    <div class="cg-structure">
      <article><span class="cg-structure-icon"><i class="fas fa-building-columns" aria-hidden="true"></i></span><h3>Executive</h3><p>Office of the City Mayor, executive offices, and departments managing day-to-day government services.</p><a href="#cgExecutive">Meet the executive leaders <i class="fas fa-arrow-right" aria-hidden="true"></i></a></article>
      <article><span class="cg-structure-icon"><i class="fas fa-users" aria-hidden="true"></i></span><h3>Legislative</h3><p>The Sangguniang Panlungsod enacts ordinances, approves local measures, and represents the city's people.</p><a href="#cgCouncil">Meet the city council <i class="fas fa-arrow-right" aria-hidden="true"></i></a></article>
      <article><span class="cg-structure-icon"><i class="fas fa-location-dot" aria-hidden="true"></i></span><h3>Barangays</h3><p>Koronadal's 27 barangays are the city's local communities, each led by its own barangay officials.</p><a href="#cgBarangays">Barangay information <i class="fas fa-arrow-right" aria-hidden="true"></i></a></article>
    </div>
  </section>
  <section class="cg-section" id="cgExecutive" aria-labelledby="cgExecutiveTitle">
    <div class="cg-heading"><span>EXECUTIVE LEADERSHIP</span><h2 id="cgExecutiveTitle">City Mayor and Vice Mayor</h2><p>Officials serving in the leadership of the City of Koronadal.</p></div>
    <div class="cg-featured-grid">
      <?php foreach ([$mayor, $viceMayor] as $leader): if (!is_array($leader)) continue; ?>
      <article class="cg-official cg-featured">
        <div class="cg-photo">
          <?php $leaderPhoto = officialPhoto($leader); ?>
          <?php if ($leaderPhoto !== ''): ?><img src="<?= officialEsc($leaderPhoto) ?>" alt="Portrait of <?= officialEsc($leader['name'] ?? 'City official') ?>" loading="lazy" referrerpolicy="no-referrer" data-kd-image-fallback><?php endif; ?>
          <span class="cg-photo-fallback" <?= $leaderPhoto !== '' ? 'hidden' : '' ?>><i class="fas fa-user-tie" aria-hidden="true"></i></span>
        </div>
        <div class="cg-official-info"><span class="cg-official-role"><?= officialEsc($leader['position'] ?? '') ?></span><h3><?= officialEsc($leader['name'] ?? '') ?></h3>
          <p>City Government of Koronadal</p>
          <?php if (stripos($leader['position'] ?? '', 'vice') === false): ?><a href="mayor-corner">Visit Mayor’s Corner <i class="fas fa-arrow-right" aria-hidden="true"></i></a><?php endif; ?>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </section>
  <section class="cg-section" id="cgCouncil" aria-labelledby="cgCouncilTitle">
    <div class="cg-heading"><span>LEGISLATIVE BRANCH</span><h2 id="cgCouncilTitle">Sangguniang Panlungsod</h2><p>Meet the city council members and sectoral representatives listed in the official directory.</p></div>
    <div class="cg-council-grid">
      <?php foreach ($council as $official): ?>
      <article class="cg-official cg-council-member">
        <div class="cg-photo">
          <?php $memberPhoto = officialPhoto($official); ?>
          <?php if ($memberPhoto !== ''): ?><img src="<?= officialEsc($memberPhoto) ?>" alt="Portrait of <?= officialEsc($official['name'] ?? 'Council member') ?>" loading="lazy" referrerpolicy="no-referrer" data-kd-image-fallback><?php endif; ?>
          <span class="cg-photo-fallback" <?= $memberPhoto !== '' ? 'hidden' : '' ?>><i class="fas fa-user" aria-hidden="true"></i></span>
        </div>
        <div class="cg-official-info"><span class="cg-official-role"><?= officialEsc($official['position'] ?? '') ?></span><h3><?= officialEsc($official['name'] ?? '') ?></h3></div>
      </article>
      <?php endforeach; ?>
    </div>
    <?php if (!$council): ?><p class="cg-empty">Council profiles are being updated.</p><?php endif; ?>
  </section>
  <section class="cg-section" id="cgBarangays" aria-labelledby="cgBarangayTitle">
    <div class="cg-barangay-note"><div><span>COMMUNITY GOVERNANCE</span><h2 id="cgBarangayTitle">27 Barangays of Koronadal</h2><p>Barangays deliver essential local services and connect residents with the city government.</p></div><a href="https://koronadal.gov.ph/" target="_blank" rel="noopener noreferrer">Visit the city website <i class="fas fa-arrow-up-right-from-square" aria-hidden="true"></i></a></div>
  </section>
  <?php include __DIR__ . '/city-live-panel.php'; ?>
</main>
<?php include __DIR__ . '/shared-footer.php'; ?>
</body></html>
