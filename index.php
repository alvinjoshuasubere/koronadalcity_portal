<?php
$serviceStatus = [];
$serviceStatusFile = __DIR__ . '/data/service_status.json';
if (is_file($serviceStatusFile)) {
  $decodedStatuses = json_decode(file_get_contents($serviceStatusFile), true);
  if (is_array($decodedStatuses))
    $serviceStatus = $decodedStatuses;
}
/* Treat only explicitly marked services as unavailable. Connectivity probes
   may fail from browser/network restrictions even when the portal is working. */
function cityServiceUnavailable(string $key, array $statuses): bool
{
  return strtolower(trim((string) ($statuses[$key] ?? 'available'))) === 'unavailable';
}
$emergencyData = [];
$officialsData = [];
$emergencyFile = __DIR__ . '/data/emergency_contacts.json';
$officialsFile = __DIR__ . '/data/officials.json';
if (file_exists($emergencyFile)) {
  $emergencyData = json_decode(file_get_contents($emergencyFile), true);
}
if (file_exists($officialsFile)) {
  $officialsData = json_decode(file_get_contents($officialsFile), true);
}
$mayor = null;
if (is_array($officialsData)) {
  foreach ($officialsData as $official) {
    $position = strtolower($official['position'] ?? '');
    if (strpos($position, 'mayor') !== false && strpos($position, 'vice') === false) {
      $mayor = $official;
      break;
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, viewport-fit=cover" />
  <meta name="theme-color" content="#ffffff" />
  <meta name="apple-mobile-web-app-capable" content="yes" />
  <meta name="apple-mobile-web-app-status-bar-style" content="default" />
  <meta name="apple-mobile-web-app-title" content="Koronadal City" />
  <meta name="description"
    content="Koronadal City digital gateway for online government services, emergency contacts, city information and citizen resources." />
  <link rel="manifest" href="manifest.webmanifest" />
  <title>Koronadal Digital Gateway</title>
  <link rel="icon" type="image/x-icon" href="favicon.ico" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />

<link rel="stylesheet" href="city-portal.css?v=20261226-3" />
  <link rel="stylesheet" href="civic-redesign.css?v=20261226-3" />
  <link rel="stylesheet" href="portal-theme.css?v=20261226-3">
  <link rel="stylesheet" href="gateway-layout.css?v=20261226-10">
  <link rel="stylesheet" href="portal-intro.css?v=2">
  <script src="portal-intro.js?v=1"></script>
  <script src="portal-media.js?v=1"></script>
</head>

<body class="portal-home-page civic-v2">
<div class="kd-portal-intro" id="kdPortalIntro" role="status" aria-label="Welcome to Koronadal App">
  <div class="kd-intro-emblem" aria-hidden="true">
    <span class="kd-intro-orbit"></span>
    <span class="kd-intro-orbit kd-intro-orbit-secondary"></span>
    <div class="kd-intro-seal"><img src="./Logo.png" alt="" width="108" height="108" fetchpriority="high"></div>
  </div>
  <div class="kd-intro-title"><span>Welcome to</span><strong>Koronadal App</strong></div>
  <span class="kd-intro-progress" aria-hidden="true"></span>
</div>
  <div class="kd-utility">
    <div class="kd-utility-inner"><span class="kd-utility-name"><i class="fas fa-landmark"></i> CITY GOVERNMENT OF
        KORONADAL</span>
      <div class="kd-header-clock" role="group" aria-label="Current Philippine date and time"><time id="kdLiveDate"
          class="kd-header-date">Loading date</time><span class="kd-clock-separator" aria-hidden="true">·</span><time
          id="kdLiveTime" class="kd-header-time">--:-- --</time></div>
    </div>
  </div>
  <header class="kd-site-header" id="portalHeader">
  <div class="kd-site-header-inner">
    <a class="kd-site-brand" href="#home"><img src="./Logo.png" alt="City of Koronadal seal" width="64" height="64"><span><strong>Koronadal Digital Gateway</strong><small>City of Koronadal Online Services</small></span></a>
    <nav class="kd-site-nav" id="desktopNav" aria-label="Main navigation">
      <a href="#home" class="active" aria-current="location"><i class="fas fa-house" aria-hidden="true"></i><span>Home</span></a>
      <a href="#services"><i class="fas fa-grip" aria-hidden="true"></i><span>Services</span></a>
      <a href="mayor-corner"><i class="fas fa-landmark" aria-hidden="true"></i><span>Mayor's Corner</span></a>
      <a href="city-officials"><i class="fas fa-users" aria-hidden="true"></i><span>Leadership</span></a>
      <a href="emergency-contacts" class="kd-emergency-link"><i class="fas fa-phone-volume" aria-hidden="true"></i><span>Emergency</span></a>
    </nav>
  </div>
</header>
<nav class="kd-mobile-nav" aria-label="Mobile navigation">
      <a href="#home" class="active" aria-current="location"><i class="fas fa-house" aria-hidden="true"></i><span>Home</span></a>
      <a href="#services"><i class="fas fa-grip" aria-hidden="true"></i><span>Services</span></a>
      <a href="mayor-corner"><i class="fas fa-landmark" aria-hidden="true"></i><span>Mayor's Corner</span></a>
      <a href="city-officials"><i class="fas fa-users" aria-hidden="true"></i><span>Leadership</span></a>
      <a href="emergency-contacts" class="kd-emergency-link"><i class="fas fa-phone-volume" aria-hidden="true"></i><span>Emergency</span></a>
</nav>
  <main class="portal-shell" id="home">
    <section class="civic-hero" aria-labelledby="gatewayHeading">
      <div class="civic-hero-inner">
        <div class="civic-hero-copy">
          <p class="civic-welcome">Maayong Adlaw, Koronadaleño!</p>
          <h1 id="gatewayHeading"><span class="kd-title-first">Explore, Transact and</span> <span class="kd-title-second">Connect with <span class="kd-title-city">KORONADAL</span></span></h1>
          <div class="civic-search" role="search">
            <i class="fas fa-magnifying-glass kd-search-icon" aria-hidden="true"></i>
            <input id="serviceSearch" type="search" aria-label="Search city services" placeholder="Search city services..." autocomplete="off">
            <button id="clearSearch" type="button" aria-label="Clear search"><i class="fas fa-xmark" aria-hidden="true"></i></button>
            <button id="submitSearch" type="button" aria-label="Search"><i class="fas fa-magnifying-glass" aria-hidden="true"></i><span>Search</span></button>
          </div>
        </div>
        <div class="kd-hero-photo">
          <img src="city-hall-hero.png" alt="Exterior of Koronadal City Hall" fetchpriority="high" decoding="async">
          <a class="kd-tour-link" href="city-hall-tour"><i class="fas fa-cube" aria-hidden="true"></i><span>Explore 3D City Hall</span><i class="fas fa-arrow-right" aria-hidden="true"></i></a>
        </div>
      </div>
    </section>
    <section class="civic-quick-panel" aria-labelledby="civicQuickHeading">
      <div class="civic-section-top">
        <h2 id="civicQuickHeading">Featured Services</h2>
        <a class="civic-all-link" href="#services">All services <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
      </div>
      <nav class="civic-shortcuts" aria-label="Popular city services">
          <a class="civic-shortcut<?= cityServiceUnavailable('business-permits', $serviceStatus) ? ' civic-shortcut-unavailable' : '' ?>"
            <?= cityServiceUnavailable('business-permits', $serviceStatus) ? 'aria-disabled="true" tabindex="-1"' : 'href="https://koronadalcityportal.com/login" target="_blank" rel="noopener noreferrer"' ?>>
            <span class="civic-shortcut-icon"><i class="fas fa-file-circle-check"
                aria-hidden="true"></i></span>
            <span class="civic-shortcut-label">Business Permits</span><span class="civic-shortcut-description">Apply for and renew business permits</span><?php if (cityServiceUnavailable('business-permits', $serviceStatus)): ?><small>Unavailable</small><?php endif; ?>
          </a>
          <a class="civic-shortcut<?= cityServiceUnavailable('citizen-services', $serviceStatus) ? ' civic-shortcut-unavailable' : '' ?>"
            <?= cityServiceUnavailable('citizen-services', $serviceStatus) ? 'aria-disabled="true" tabindex="-1"' : 'href="https://citizen.koronadalcityonlineservices.com/register" target="_blank" rel="noopener noreferrer"' ?>>
            <span class="civic-shortcut-icon"><i class="fas fa-users"
                aria-hidden="true"></i></span>
            <span class="civic-shortcut-label">Citizen Services</span><span class="civic-shortcut-description">Register for citizen services</span><?php if (cityServiceUnavailable('citizen-services', $serviceStatus)): ?><small>Unavailable</small><?php endif; ?>
          </a>
          <a class="civic-shortcut<?= cityServiceUnavailable('job-portal', $serviceStatus) ? ' civic-shortcut-unavailable' : '' ?>"
            <?= cityServiceUnavailable('job-portal', $serviceStatus) ? 'aria-disabled="true" tabindex="-1"' : 'href="https://jobs.koronadalcityonlineservices.com/" target="_blank" rel="noopener noreferrer"' ?>>
            <span class="civic-shortcut-icon"><i class="fas fa-briefcase"
                aria-hidden="true"></i></span>
            <span class="civic-shortcut-label">Jobs</span><span class="civic-shortcut-description">Find employment opportunities</span><?php if (cityServiceUnavailable('job-portal', $serviceStatus)): ?><small>Unavailable</small><?php endif; ?>
          </a>
          <a class="civic-shortcut" href="https://koronadal.gov.ph/27-barangay/" target="_blank" rel="noopener noreferrer">
            <span class="civic-shortcut-icon"><i class="fas fa-map-location-dot" aria-hidden="true"></i></span>
            <span class="civic-shortcut-label">Barangays</span><span class="civic-shortcut-description">View the official barangay directory</span>
          </a>
          <a class="civic-shortcut<?= cityServiceUnavailable('mtop-verification', $serviceStatus) ? ' civic-shortcut-unavailable' : '' ?>"
            <?= cityServiceUnavailable('mtop-verification', $serviceStatus) ? 'aria-disabled="true" tabindex="-1"' : 'href="https://traffic.koronadalcityonlineservices.com/" target="_blank" rel="noopener noreferrer"' ?>>
            <span class="civic-shortcut-icon"><i class="fas fa-motorcycle"
                aria-hidden="true"></i></span>
            <span class="civic-shortcut-label">Transport</span><span class="civic-shortcut-description">Verify MTOP and transport permits</span><?php if (cityServiceUnavailable('mtop-verification', $serviceStatus)): ?><small>Unavailable</small><?php endif; ?>
          </a>
          <a class="civic-shortcut<?= cityServiceUnavailable('permit-verification', $serviceStatus) ? ' civic-shortcut-unavailable' : '' ?>"
            <?= cityServiceUnavailable('permit-verification', $serviceStatus) ? 'aria-disabled="true" tabindex="-1"' : 'href="https://bplo.koronadalcityonlineservices.com/" target="_blank" rel="noopener noreferrer"' ?>>
            <span class="civic-shortcut-icon"><i class="fas fa-file-circle-check" aria-hidden="true"></i></span>
            <span class="civic-shortcut-label">Verify Permits</span><span class="civic-shortcut-description">Verify business permit information</span><?php if (cityServiceUnavailable('permit-verification', $serviceStatus)): ?><small>Unavailable</small><?php endif; ?>
          </a>
          <a class="civic-shortcut<?= cityServiceUnavailable('lgu-recruitment', $serviceStatus) ? ' civic-shortcut-unavailable' : '' ?>"
            <?= cityServiceUnavailable('lgu-recruitment', $serviceStatus) ? 'aria-disabled="true" tabindex="-1"' : 'href="https://careers.koronadalcityonlineservices.com/" target="_blank" rel="noopener noreferrer"' ?>>
            <span class="civic-shortcut-icon"><i class="fas fa-user-tie" aria-hidden="true"></i></span>
            <span class="civic-shortcut-label">LGU Recruitment</span><span class="civic-shortcut-description">Apply for city government jobs</span><?php if (cityServiceUnavailable('lgu-recruitment', $serviceStatus)): ?><small>Unavailable</small><?php endif; ?>
          </a>
          <a class="civic-shortcut<?= cityServiceUnavailable('online-assistance', $serviceStatus) ? ' civic-shortcut-unavailable' : '' ?>"
            <?= cityServiceUnavailable('online-assistance', $serviceStatus) ? 'aria-disabled="true" tabindex="-1"' : 'href="https://assistance.koronadalcityonlineservices.com/" target="_blank" rel="noopener noreferrer"' ?>>
            <span class="civic-shortcut-icon"><i class="fas fa-hand-holding-heart" aria-hidden="true"></i></span>
            <span class="civic-shortcut-label">Online Assistance</span><span class="civic-shortcut-description">Access social assistance services</span><?php if (cityServiceUnavailable('online-assistance', $serviceStatus)): ?><small>Unavailable</small><?php endif; ?>
          </a>
          <a class="civic-shortcut" href="emergency-contacts">
            <span class="civic-shortcut-icon"><i class="fas fa-phone-volume" aria-hidden="true"></i></span>
            <span class="civic-shortcut-label">Emergency</span><span class="civic-shortcut-description">Find emergency contact numbers</span>
          </a>
        </nav>
    </section>

    <section class="civic-information" aria-label="City information and resources">
      <article class="civic-info-card" id="city-info">
        <div class="civic-section-top"><h2>Koronadal at a Glance</h2><a class="civic-all-link" href="https://koronadal.gov.ph/27-barangay/" target="_blank" rel="noopener noreferrer">Directory <i class="fas fa-arrow-right" aria-hidden="true"></i></a></div>
        <div class="civic-facts">
          <div><span class="civic-fact-icon"><i class="fas fa-house-chimney" aria-hidden="true"></i></span><span><strong>27 Barangays</strong><small>Our local communities</small></span></div>
          <div><span class="civic-fact-icon"><i class="fas fa-location-dot" aria-hidden="true"></i></span><span><strong>SOCCSKSARGEN</strong><small>Regional center</small></span></div>
          <div><span class="civic-fact-icon"><i class="fas fa-map" aria-hidden="true"></i></span><span><strong>South Cotabato</strong><small>Province</small></span></div>
        </div>
      </article>
      <article class="civic-info-card">
        <div class="civic-section-top"><h2>Citizen Resources</h2></div>
        <div class="civic-link-list">
          <a href="city-officials"><i class="fas fa-users" aria-hidden="true"></i><span>Meet your city officials</span><i class="fas fa-chevron-right" aria-hidden="true"></i></a>
          <a href="#live-city-data"><i class="fas fa-cloud-sun" aria-hidden="true"></i><span>City weather forecast</span><i class="fas fa-chevron-right" aria-hidden="true"></i></a>
          <a href="https://koronadal.gov.ph/" target="_blank" rel="noopener noreferrer"><i class="fas fa-landmark" aria-hidden="true"></i><span>City government website</span><i class="fas fa-chevron-right" aria-hidden="true"></i></a>
        </div>
      </article>
    </section>
    <section class="portal-section services-section" id="services">
      <div class="services-title">
        <h2 class="directory-heading">Online City Services</h2>
        <p>Find the service you need and continue directly to its dedicated portal.</p>
      </div>
      <div class="service-grid kd-aborlan-grid" id="serviceGrid" aria-label="Available online services">
        <a class="service-card kd-aborlan-card<?= cityServiceUnavailable('business-permits', $serviceStatus) ? ' kd-service-disabled' : '' ?>"
          <?= cityServiceUnavailable('business-permits', $serviceStatus) ? ' aria-disabled="true" tabindex="-1"' : ' href="https://koronadalcityportal.com/login" target="_blank" rel="noopener noreferrer"' ?>
          data-service="business-permits" data-search="business permits licensing bplo renewal">
          <span class="kd-aborlan-card-heading"><span class="kd-aborlan-icon"><i class="fas fa-file-signature"
                aria-hidden="true"></i></span><strong>Business Permits & Licensing</strong></span>
          <?php if (cityServiceUnavailable('business-permits', $serviceStatus)): ?><span class="kd-service-unavailable"
              role="status"><i class="fas fa-circle-exclamation" aria-hidden="true"></i> Unavailable</span><?php endif; ?>
          <ul class="kd-aborlan-benefits">
            <li>New business permits</li>
            <li>Business permit renewal</li>
            <li>Licensing transactions</li>
          </ul>
          <span
            class="kd-aborlan-footer"><?= cityServiceUnavailable('business-permits', $serviceStatus) ? 'Service currently unavailable' : 'Open Business Permits & Licensing' ?><?php if (!cityServiceUnavailable('business-permits', $serviceStatus)): ?>
              <i class="fas fa-arrow-right" aria-hidden="true"></i><?php endif; ?></span>
        </a>
        <a class="service-card kd-aborlan-card<?= cityServiceUnavailable('permit-verification', $serviceStatus) ? ' kd-service-disabled' : '' ?>"
          <?= cityServiceUnavailable('permit-verification', $serviceStatus) ? ' aria-disabled="true" tabindex="-1"' : ' href="https://bplo.koronadalcityonlineservices.com/" target="_blank" rel="noopener noreferrer"' ?>
          data-service="permit-verification"
          data-search="verify business permit bplo business permit validation status authenticity lookup verification">
          <span class="kd-aborlan-card-heading"><span class="kd-aborlan-icon"><i class="fas fa-file-circle-check"
                aria-hidden="true"></i></span><strong>Verify Business Permit</strong></span>
          <?php if (cityServiceUnavailable('permit-verification', $serviceStatus)): ?><span
              class="kd-service-unavailable" role="status"><i class="fas fa-circle-exclamation" aria-hidden="true"></i>
              Unavailable</span><?php endif; ?>
          <ul class="kd-aborlan-benefits">
            <li>Business permit verification</li>
            <li>Check permit information</li>
            <li>View available permit records</li>
          </ul>
          <span
            class="kd-aborlan-footer"><?= cityServiceUnavailable('permit-verification', $serviceStatus) ? 'Service currently unavailable' : 'Open Permit Verification' ?><?php if (!cityServiceUnavailable('permit-verification', $serviceStatus)): ?>
              <i class="fas fa-arrow-right" aria-hidden="true"></i><?php endif; ?></span>
        </a>
        <a class="service-card kd-aborlan-card<?= cityServiceUnavailable('citizen-services', $serviceStatus) ? ' kd-service-disabled' : '' ?>"
          <?= cityServiceUnavailable('citizen-services', $serviceStatus) ? ' aria-disabled="true" tabindex="-1"' : ' href="https://citizen.koronadalcityonlineservices.com/register" target="_blank" rel="noopener noreferrer"' ?>
          data-service="citizen-services" data-search="citizen records transactions digital government">
          <span class="kd-aborlan-card-heading"><span class="kd-aborlan-icon"><i class="fas fa-id-card"
                aria-hidden="true"></i></span><strong>Unified Citizen Services</strong></span>
          <?php if (cityServiceUnavailable('citizen-services', $serviceStatus)): ?><span class="kd-service-unavailable"
              role="status"><i class="fas fa-circle-exclamation" aria-hidden="true"></i> Unavailable</span><?php endif; ?>
          <ul class="kd-aborlan-benefits">
            <li>Citizen registration</li>
            <li>Digital citizen profile</li>
            <li>Online city transactions</li>
          </ul>
          <span
            class="kd-aborlan-footer"><?= cityServiceUnavailable('citizen-services', $serviceStatus) ? 'Service currently unavailable' : 'Open Unified Citizen Services' ?><?php if (!cityServiceUnavailable('citizen-services', $serviceStatus)): ?>
              <i class="fas fa-arrow-right" aria-hidden="true"></i><?php endif; ?></span>
        </a>
        <a class="service-card kd-aborlan-card<?= cityServiceUnavailable('job-portal', $serviceStatus) ? ' kd-service-disabled' : '' ?>"
          <?= cityServiceUnavailable('job-portal', $serviceStatus) ? ' aria-disabled="true" tabindex="-1"' : ' href="https://jobs.koronadalcityonlineservices.com/" target="_blank" rel="noopener noreferrer"' ?>
          data-service="job-portal" data-search="jobs career employment">
          <span class="kd-aborlan-card-heading"><span class="kd-aborlan-icon"><i class="fas fa-briefcase"
                aria-hidden="true"></i></span><strong>Koronadal Job Portal</strong></span>
          <?php if (cityServiceUnavailable('job-portal', $serviceStatus)): ?><span class="kd-service-unavailable"
              role="status"><i class="fas fa-circle-exclamation" aria-hidden="true"></i> Unavailable</span><?php endif; ?>
          <ul class="kd-aborlan-benefits">
            <li>Available job postings</li>
            <li>Employment opportunities</li>
            <li>Job search and listings</li>
          </ul>
          <span
            class="kd-aborlan-footer"><?= cityServiceUnavailable('job-portal', $serviceStatus) ? 'Service currently unavailable' : 'Open Koronadal Job Portal' ?><?php if (!cityServiceUnavailable('job-portal', $serviceStatus)): ?>
              <i class="fas fa-arrow-right" aria-hidden="true"></i><?php endif; ?></span>
        </a>
        <a class="service-card kd-aborlan-card<?= cityServiceUnavailable('lgu-recruitment', $serviceStatus) ? ' kd-service-disabled' : '' ?>"
          <?= cityServiceUnavailable('lgu-recruitment', $serviceStatus) ? ' aria-disabled="true" tabindex="-1"' : ' href="https://careers.koronadalcityonlineservices.com/" target="_blank" rel="noopener noreferrer"' ?>
          data-service="lgu-recruitment" data-search="lgu recruitment careers applications">
          <span class="kd-aborlan-card-heading"><span class="kd-aborlan-icon"><i class="fas fa-user-tie"
                aria-hidden="true"></i></span><strong>LGU Recruitment</strong></span>
          <?php if (cityServiceUnavailable('lgu-recruitment', $serviceStatus)): ?><span class="kd-service-unavailable"
              role="status"><i class="fas fa-circle-exclamation" aria-hidden="true"></i> Unavailable</span><?php endif; ?>
          <ul class="kd-aborlan-benefits">
            <li>LGU job openings</li>
            <li>Recruitment announcements</li>
            <li>Application information</li>
          </ul>
          <span
            class="kd-aborlan-footer"><?= cityServiceUnavailable('lgu-recruitment', $serviceStatus) ? 'Service currently unavailable' : 'Open LGU Recruitment' ?><?php if (!cityServiceUnavailable('lgu-recruitment', $serviceStatus)): ?>
              <i class="fas fa-arrow-right" aria-hidden="true"></i><?php endif; ?></span>
        </a>
        <a class="service-card kd-aborlan-card<?= cityServiceUnavailable('mtop-verification', $serviceStatus) ? ' kd-service-disabled' : '' ?>"
          <?= cityServiceUnavailable('mtop-verification', $serviceStatus) ? ' aria-disabled="true" tabindex="-1"' : ' href="https://traffic.koronadalcityonlineservices.com/" target="_blank" rel="noopener noreferrer"' ?>
          data-service="mtop-verification" data-search="mtop transport tricycle verification">
          <span class="kd-aborlan-card-heading"><span class="kd-aborlan-icon"><i class="fas fa-motorcycle"
                aria-hidden="true"></i></span><strong>MTOP Verification</strong></span>
          <?php if (cityServiceUnavailable('mtop-verification', $serviceStatus)): ?><span class="kd-service-unavailable"
              role="status"><i class="fas fa-circle-exclamation" aria-hidden="true"></i> Unavailable</span><?php endif; ?>
          <ul class="kd-aborlan-benefits">
            <li>Operator permit lookup</li>
            <li>Tricycle permit verification</li>
            <li>Permit record reference</li>
          </ul>
          <span
            class="kd-aborlan-footer"><?= cityServiceUnavailable('mtop-verification', $serviceStatus) ? 'Service currently unavailable' : 'Open MTOP Verification' ?><?php if (!cityServiceUnavailable('mtop-verification', $serviceStatus)): ?>
              <i class="fas fa-arrow-right" aria-hidden="true"></i><?php endif; ?></span>
        </a>
        <a class="service-card kd-aborlan-card<?= cityServiceUnavailable('online-assistance', $serviceStatus) ? ' kd-service-disabled' : '' ?>"
          <?= cityServiceUnavailable('online-assistance', $serviceStatus) ? ' aria-disabled="true" tabindex="-1"' : ' href="https://assistance.koronadalcityonlineservices.com/" target="_blank" rel="noopener noreferrer"' ?>
          data-service="online-assistance" data-search="assistance help support social services">
          <span class="kd-aborlan-card-heading"><span class="kd-aborlan-icon"><i class="fas fa-hand-holding-heart"
                aria-hidden="true"></i></span><strong>Online Assistance</strong></span>
          <?php if (cityServiceUnavailable('online-assistance', $serviceStatus)): ?><span class="kd-service-unavailable"
              role="status"><i class="fas fa-circle-exclamation" aria-hidden="true"></i> Unavailable</span><?php endif; ?>
          <ul class="kd-aborlan-benefits">
            <li>Assistance portal access</li>
            <li>Public assistance inquiries</li>
            <li>Citizen support resources</li>
          </ul>
          <span
            class="kd-aborlan-footer"><?= cityServiceUnavailable('online-assistance', $serviceStatus) ? 'Service currently unavailable' : 'Open Online Assistance' ?><?php if (!cityServiceUnavailable('online-assistance', $serviceStatus)): ?>
              <i class="fas fa-arrow-right" aria-hidden="true"></i><?php endif; ?></span>
        </a>
      </div>
      <div class="search-empty" id="searchEmpty" role="status" aria-live="polite">No service found. Try another search.
      </div>
    </section>
    <section class="civic-leadership" id="leadership" aria-labelledby="civicMayorHeading">
      <div class="civic-leadership-copy">
        <p class="civic-caption">Mayor's Corner</p>
        <h2 id="civicMayorHeading"><?= htmlspecialchars($mayor['name'] ?? 'City Mayor', ENT_QUOTES, 'UTF-8') ?></h2>
        <p>From broadcast journalism to service as a city councilor and vice mayor, Mayor Araquil brings years of experience to the Office of the City Mayor.</p>
        <a class="civic-button civic-button-light" href="mayor-corner">Biography &amp; future plans <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
      </div>
      <div class="civic-leadership-art">
        <img src="Mayor.png" alt="City Mayor of Koronadal" loading="lazy" decoding="async" data-kd-image-fallback>
        <span class="kd-mayor-portrait-fallback" hidden>City Mayor of Koronadal</span>
      </div>
    </section>
    <section class="kd-emergency-banner" id="emergency" aria-labelledby="kdEmergencyTitle">
      <div class="kd-emergency-heading">
        <div class="kd-emergency-heading-copy">
          <span class="kd-emergency-label"><i class="fas fa-triangle-exclamation" aria-hidden="true"></i> EMERGENCY
            HOTLINES</span>
          <h2 id="kdEmergencyTitle">Emergency Assistance</h2>
          <p>Call the appropriate emergency response office directly.</p>
        </div>
      </div>
      <div class="kd-emergency-direct-grid">
        <?php
        $priorityHotlines = [
          ['label' => '911', 'type' => 'general', 'icon' => 'fa-phone-volume', 'subtitle' => 'National Emergency Hotline'],
          ['label' => 'PNP', 'type' => 'police', 'icon' => 'fa-shield-halved', 'logo' => 'https://commons.wikimedia.org/wiki/Special:FilePath/Philippine_National_Police_seal.svg', 'subtitle' => 'Koronadal City Police Station'],
          ['label' => 'BFP', 'type' => 'fire', 'icon' => 'fa-fire-extinguisher', 'logo' => 'https://commons.wikimedia.org/wiki/Special:FilePath/Bureau_of_Fire_Protection.png', 'subtitle' => 'Koronadal City Fire Station'],
          ['label' => 'CDRRMO', 'type' => 'disaster', 'icon' => 'fa-house-flood-water', 'logo' => 'Logo.png', 'subtitle' => 'City Disaster Risk Reduction']
        ];
        foreach ($priorityHotlines as $priority):
          $record = null;
          foreach ($emergencyData as $candidate) {
            if (is_array($candidate) && strtolower((string) ($candidate['type'] ?? '')) === $priority['type']) {
              $record = $candidate;
              break;
            }
          }
          $displayPhone = trim((string) ($record['phone'] ?? ''));
          $phoneWithoutExtension = preg_replace('/\s+ext\.?\s*\d+$/i', '', $displayPhone);
          $callNumber = preg_replace('/[^0-9+]/', '', $phoneWithoutExtension);
          ?>
          <div class="kd-direct-hotline">
            <span class="kd-direct-icon <?= !empty($priority['logo']) ? 'kd-direct-logo' : '' ?>">
              <?php if (!empty($priority['logo'])): ?>
                <img src="<?= htmlspecialchars($priority['logo'], ENT_QUOTES, 'UTF-8') ?>"
                  alt="<?= htmlspecialchars($priority['label'], ENT_QUOTES, 'UTF-8') ?> official seal" loading="lazy"
                  decoding="async" data-kd-image-fallback>
                <i class="fas <?= htmlspecialchars($priority['icon'], ENT_QUOTES, 'UTF-8') ?>" aria-hidden="true"
                  hidden></i>
              <?php else: ?>
                <i class="fas <?= htmlspecialchars($priority['icon'], ENT_QUOTES, 'UTF-8') ?>" aria-hidden="true"></i>
              <?php endif; ?>
            </span>
            <strong><?= htmlspecialchars($priority['label'], ENT_QUOTES, 'UTF-8') ?></strong>
            <small><?= htmlspecialchars($priority['subtitle'], ENT_QUOTES, 'UTF-8') ?></small>
            <?php if ($callNumber !== ''): ?>
              <a class="kd-direct-call" href="tel:<?= htmlspecialchars($callNumber, ENT_QUOTES, 'UTF-8') ?>"
                aria-label="Call <?= htmlspecialchars($priority['label'], ENT_QUOTES, 'UTF-8') ?> at <?= htmlspecialchars($displayPhone, ENT_QUOTES, 'UTF-8') ?>">
                <i class="fas fa-phone" aria-hidden="true"></i> <?= htmlspecialchars($displayPhone, ENT_QUOTES, 'UTF-8') ?>
              </a>
            <?php else: ?>
              <span class="kd-direct-unavailable">Number unavailable</span>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
      <a class="kd-emergency-all" href="emergency-contacts"><i class="fas fa-address-book"
          aria-hidden="true"></i><span>View All Emergency Hotlines</span><i class="fas fa-arrow-right"
          aria-hidden="true"></i></a>
    </section>
    <?php include __DIR__ . '/city-live-panel.php'; ?>
  </main>
  <?php include __DIR__ . '/shared-footer.php'; ?>
  <div class="kd-floating-controls" aria-label="Display and assistant controls">
    <!-- Resolution adjuster hidden from the interface; code retained for future use. -->
    <div class="view-switcher" id="viewSwitcher" hidden aria-hidden="true">
      <button type="button" class="view-trigger" id="viewTrigger" title="Viewing options" aria-label="Viewing options"
        aria-haspopup="true" aria-controls="viewModeMenu" aria-expanded="false">
        <i class="fas fa-display" aria-hidden="true"></i><span id="viewLabel" class="view-label">Auto view</span><i
          class="fas fa-chevron-up view-chevron" aria-hidden="true"></i>
      </button>
      <div class="view-menu" id="viewModeMenu" role="group" aria-label="Layout preview mode">
        <span class="view-menu-title">Choose your view</span>
        <button type="button" data-view="auto" class="active" aria-pressed="true"><i class="fas fa-arrows-left-right"
            aria-hidden="true"></i> Auto (responsive)</button>
        <button type="button" data-view="mobile" aria-pressed="false"><i class="fas fa-mobile-screen-button"
            aria-hidden="true"></i> Mobile app view</button>
        <button type="button" data-view="desktop" aria-pressed="false"><i class="fas fa-desktop" aria-hidden="true"></i>
          Desktop view</button>
      </div>
    </div>
    <div class="kd-chat-widget">
      <button type="button" id="kdChatLauncher" title="Ask AI" class="kd-chat-launcher" aria-expanded="false"
        aria-controls="kdChatPanel" aria-label="Ask AI assistant"><i class="fas fa-robot"
          aria-hidden="true"></i><span>Ask</span></button>
      <section id="kdChatPanel" class="kd-chat-panel" aria-label="Koronadal Portal Assistant" hidden>
        <header class="kd-chat-head">
          <div class="kd-chat-head-identity"><span class="kd-chat-avatar"><i class="fas fa-robot"
                aria-hidden="true"></i></span><span><strong>Ask Koronadal</strong><small>Digital service
                assistant</small></span></div>
          <div class="kd-chat-head-actions"><button id="kdChatClear" type="button" title="Clear conversation"
              aria-label="Clear conversation"><i class="fas fa-rotate-left" aria-hidden="true"></i></button><button
              id="kdChatClose" type="button" aria-label="Close chatbot"><i class="fas fa-xmark"
                aria-hidden="true"></i></button></div>
        </header>
        <div id="kdChatMessages" class="kd-chat-messages" role="log" aria-live="polite" aria-relevant="additions text">
        </div>
        <div class="kd-chat-suggestions-title">Suggested topics</div>
        <div class="kd-chat-quick" aria-label="Suggested questions">
          <button type="button" data-kd-chat-question="Apply for business permit"><i class="fas fa-file-signature"
              aria-hidden="true"></i> Business Permits</button>
          <button type="button" data-kd-chat-question="Verify business permit"><i class="fas fa-circle-check"
              aria-hidden="true"></i> Verify Permit</button>
          <button type="button" data-kd-chat-question="How can I register as a citizen?"><i class="fas fa-id-card"
              aria-hidden="true"></i> Citizen Services</button>
          <button type="button" data-kd-chat-question="Find government job"><i class="fas fa-briefcase"
              aria-hidden="true"></i> Job Openings</button>
          <button type="button" data-kd-chat-question="Show barangay boundaries"><i class="fas fa-map-location-dot"
              aria-hidden="true"></i> Barangay Map</button>
          <button type="button" data-kd-chat-question="Online assistance"><i class="fas fa-hand-holding-heart"
              aria-hidden="true"></i> Assistance</button>
        </div>
        <form id="kdChatForm" class="kd-chat-form"><label class="kd-chat-sr" for="kdChatInput">Ask a
            question</label><input id="kdChatInput" name="question" type="text" maxlength="500" autocomplete="off"
            placeholder="Ask about city services..." required><button type="submit" aria-label="Send question"><i
              class="fas fa-paper-plane" aria-hidden="true"></i></button></form>
        <p class="kd-chat-disclaimer">Automated guidance only. Do not share private information.</p>
      </section>
    </div>
  </div>
  <script src="portal-home-1.js?v=1"></script>
  <script src="portal-home-2.js?v=1"></script>

  <script defer src="portal-chat.js?v=20261119-7"></script>
  <script src="portal-home-3.js?v=1"></script>
</body>

</html>