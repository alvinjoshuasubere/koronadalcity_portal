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
  <meta name="theme-color" content="#122b50" />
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
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />

<link rel="stylesheet" href="city-portal.css?v=20261119-17" />
  <link rel="stylesheet" href="civic-redesign.css?v=20261223-5" />
</head>

<body class="portal-home-page civic-v2">
  <div class="kd-utility">
    <div class="kd-utility-inner"><span class="kd-utility-name"><i class="fas fa-landmark"></i> CITY GOVERNMENT OF
        KORONADAL</span>
      <div class="kd-header-clock" role="group" aria-label="Current Philippine date and time"><time id="kdLiveDate"
          class="kd-header-date">Loading date</time><span class="kd-clock-separator" aria-hidden="true">·</span><time
          id="kdLiveTime" class="kd-header-time">--:-- --</time></div>
    </div>
  </div>
  <header class="portal-header" id="portalHeader">
    <div class="header-inner"><a class="brand" href="#home"><img src="Logo.png"
          alt="City of Koronadal official seal"><span><strong>Koronadal Digital Gateway</strong><small>City of Koronadal
            Online Services</small></span></a>
      <nav class="desktop-nav" id="desktopNav" aria-label="Main navigation"><a href="#home" class="active"
          aria-current="page"><i class="fas fa-house" aria-hidden="true"></i><span>Home</span></a><a href="#services"><i
            class="fas fa-grip" aria-hidden="true"></i><span>Services</span></a><a href="mayor-corner"><i
            class="fas fa-landmark" aria-hidden="true"></i><span>Mayor's Corner</span></a><a href="city-officials"><i
            class="fas fa-users" aria-hidden="true"></i><span>Leadership</span></a><a class="kd-nav-emergency"
          href="emergency-contacts"><i class="fas fa-phone-volume" aria-hidden="true"></i><span>Emergency</span></a>
      </nav>
      <label class="kd-page-select"><i class="fas fa-compass" aria-hidden="true"></i><span class="kd-sr-only">Go to
          page</span><select aria-label="Go to page" onchange="if(this.value) window.location.href=this.value">
          <option value="" selected>Go to page</option>
          <option value="./">Home</option>
          <option value="./#services">Online Services</option>
          <option value="mayor-corner">Mayor's Corner</option>
          <option value="city-officials">City Leadership</option>
          <option value="emergency-contacts">Emergency Contacts</option>
          <option value="./#city-info">City &amp; Barangay Info</option>
        </select></label>
      <div class="header-actions"><button class="menu-btn" id="menuBtn" type="button" aria-label="Toggle navigation"
          aria-controls="desktopNav" aria-expanded="false"><i class="fas fa-bars"></i></button></div>
    </div>
  </header>
  <main class="portal-shell" id="home">
    <section class="civic-hero" aria-labelledby="gatewayHeading">
      <div class="civic-hero-inner">
        <div class="civic-hero-copy">
          <p class="civic-welcome civic-desktop-text">Welcome to</p>
          <h1 id="gatewayHeading"><span class="civic-desktop-text">Koronadal Digital Gateway</span><span class="civic-mobile-text">Maayong Adlaw, Koronadaleño!</span></h1>
          <p class="civic-lead"><span class="civic-desktop-text">Access your city government services online, anytime and anywhere.</span><span class="civic-mobile-text">How can we help you today?</span></p>
          <div class="civic-search" role="search">
            <input id="serviceSearch" type="search" aria-label="Search city services" placeholder="Search city services..." autocomplete="off">
            <button id="clearSearch" type="button" aria-label="Clear search"><i class="fas fa-xmark" aria-hidden="true"></i></button>
            <button id="submitSearch" type="button" aria-label="Search"><i class="fas fa-magnifying-glass" aria-hidden="true"></i><span>Search</span></button>
          </div>
        </div>
        <div class="civic-hero-art civic-hall-feature">
          <div class="hall-model-title">Koronadal City Hall</div>
          <div class="hall-viewport" role="img" aria-label="Stylized three-dimensional illustration of Koronadal City Hall">
            <div class="hall-scale" aria-hidden="true">
              <div class="hall-world" id="civicHallModel">
                <div class="hall-orbit"></div>
                <div class="hall-block hall-foundation"><div class="hall-face hall-front"></div><div class="hall-face hall-back"></div><div class="hall-face hall-left"></div><div class="hall-face hall-right"></div><div class="hall-face hall-roof"></div><div class="hall-face hall-bottom"></div></div>
                <div class="hall-block hall-wing hall-wing-west"><div class="hall-face hall-front"><div class="hall-window-grid"><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span></div></div><div class="hall-face hall-back"></div><div class="hall-face hall-left"></div><div class="hall-face hall-right"></div><div class="hall-face hall-roof"></div><div class="hall-face hall-bottom"></div></div>
                <div class="hall-block hall-wing hall-wing-east"><div class="hall-face hall-front"><div class="hall-window-grid"><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span></div></div><div class="hall-face hall-back"></div><div class="hall-face hall-left"></div><div class="hall-face hall-right"></div><div class="hall-face hall-roof"></div><div class="hall-face hall-bottom"></div></div>
                <div class="hall-block hall-center"><div class="hall-face hall-front"><div class="hall-center-upper"><img src="Logo.png" alt="" width="29" height="29" decoding="async"></div><div class="hall-center-glass"><span></span><span></span><span></span><span></span></div></div><div class="hall-face hall-back"></div><div class="hall-face hall-left"></div><div class="hall-face hall-right"></div><div class="hall-face hall-roof"></div><div class="hall-face hall-bottom"></div></div>
                <div class="hall-block hall-canopy"><div class="hall-face hall-front"></div><div class="hall-face hall-back"></div><div class="hall-face hall-left"></div><div class="hall-face hall-right"></div><div class="hall-face hall-roof"></div><div class="hall-face hall-bottom"></div></div>
                <div class="hall-block hall-entry-step hall-step-upper"><div class="hall-face hall-front"></div><div class="hall-face hall-back"></div><div class="hall-face hall-left"></div><div class="hall-face hall-right"></div><div class="hall-face hall-roof"></div><div class="hall-face hall-bottom"></div></div>
                <div class="hall-block hall-entry-step hall-step-lower"><div class="hall-face hall-front"></div><div class="hall-face hall-back"></div><div class="hall-face hall-left"></div><div class="hall-face hall-right"></div><div class="hall-face hall-roof"></div><div class="hall-face hall-bottom"></div></div>
                <div class="hall-flagpole"><span class="hall-flag"><span></span></span></div>
              </div>
            </div>
          </div>
          <div class="hall-controls" id="civicHallControls" hidden>
            <label for="civicHallAngle">Rotate model</label>
            <input type="range" id="civicHallAngle" min="-35" max="35" step="1" value="-22" aria-label="Rotate City Hall model">
            <button type="button" id="civicHallReset" aria-label="Reset City Hall angle" title="Reset rotation"><i class="fas fa-rotate-left" aria-hidden="true"></i></button>
          </div>
        </div>
      </div>
    </section>
    <section class="civic-quick-panel" aria-labelledby="civicQuickHeading">
      <div class="civic-section-top">
        <h2 id="civicQuickHeading"><span class="civic-desktop-text">Featured Services</span><span class="civic-mobile-text">Popular Services</span></h2>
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
          <a class="civic-shortcut" href="emergency-contacts">
            <span class="civic-shortcut-icon"><i class="fas fa-phone-volume" aria-hidden="true"></i></span>
            <span class="civic-shortcut-label">Emergency</span><span class="civic-shortcut-description">Find emergency contact numbers</span>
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
        <img src="Mayor.png" alt="City Mayor of Koronadal" loading="lazy" decoding="async">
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
                  decoding="async" onerror="this.hidden=true;this.nextElementSibling.hidden=false">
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
          aria-hidden="true"></i><span>View all emergency contacts</span><i class="fas fa-arrow-right"
          aria-hidden="true"></i></a>
    </section>
    <?php include __DIR__ . '/city-live-panel.php'; ?>
  </main>
  <?php include __DIR__ . '/shared-footer.php'; ?>
  <nav class="bottom-nav civic-app-nav" aria-label="Portal navigation">
    <a href="#home" class="active civic-app-tab" aria-current="location" aria-label="Home">
      <i class="fas fa-house" aria-hidden="true"></i><span>Home</span>
    </a>
    <a href="city-officials" class="civic-app-tab" aria-label="City leadership">
      <i class="fas fa-users" aria-hidden="true"></i><span>Officials</span>
    </a>
    <a href="#services" class="civic-app-tab" aria-label="Services">
      <i class="fas fa-grip" aria-hidden="true"></i><span>Services</span>
    </a>
    <a href="https://koronadal.gov.ph/" target="_blank" rel="noopener noreferrer" class="civic-app-tab" aria-label="City information">
      <i class="fas fa-city" aria-hidden="true"></i><span>City</span>
    </a>
    <a href="emergency-contacts" class="civic-app-tab" aria-label="Emergency contacts">
      <i class="fas fa-phone-volume" aria-hidden="true"></i><span>Help</span>
    </a>
  </nav>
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
  <script>
    (function () {
      var body = document.body;
      var menuBtn = document.getElementById('menuBtn');
      menuBtn.onclick = function () { body.classList.toggle('header-collapsed'); var expanded = body.classList.contains('header-collapsed'); menuBtn.setAttribute('aria-expanded', String(expanded)); menuBtn.querySelector('i').className = expanded ? 'fas fa-xmark' : 'fas fa-bars' };
      var search = document.getElementById('serviceSearch'), empty = document.getElementById('searchEmpty');
      search.oninput = function () {
        var q = search.value.toLowerCase().trim().replace(/\s+/g, ' ');
        var terms = q ? q.split(' ').filter(Boolean) : [];
        var n = 0;
        document.querySelectorAll('#serviceGrid .service-card').forEach(function (card) {
          var haystack = (card.textContent + ' ' + (card.dataset.search || '')).toLowerCase();
          var matched = !terms.length || terms.every(function (term) { return haystack.includes(term); });
          card.hidden = !matched;
          card.classList.toggle('kd-service-search-match', !!terms.length && matched);
          if (matched) n++;
        });
        document.getElementById('serviceGrid').classList.toggle('kd-search-active', !!terms.length);
        empty.classList.toggle('show', !!terms.length && n === 0);
      };
      document.getElementById('clearSearch').onclick = function () { search.value = ''; search.oninput(); search.focus() };
      document.getElementById('submitSearch').onclick = function () { search.oninput(); document.getElementById('services').scrollIntoView({ behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth', block: 'start' }) };
      search.addEventListener('keydown', function (event) { if (event.key === 'Enter') { event.preventDefault(); document.getElementById('submitSearch').click() } });
      document.querySelectorAll('a[href^="#"]').forEach(function (a) { a.onclick = function (e) { var hash = a.getAttribute('href'); if (!hash || hash === '#') return; var t = document.getElementById(hash.slice(1)); if (t) { e.preventDefault(); t.scrollIntoView({ behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth', block: 'start' }); if (body.classList.contains('header-collapsed')) menuBtn.click() } } });
      // Track the section under the viewport focus line during manual or smooth scrolling.
      var sectionIds = ['services', 'emergency', 'leadership', 'city-info'];
      var sectionLinks = {
        services: '#services', emergency: 'emergency-contacts',
        leadership: 'city-officials', 'city-info': 'https://koronadal.gov.ph/'
      };
      function syncActiveNavigation() {
        var focusY = Math.min(window.innerHeight * 0.35, 220);
        var currentId = 'home';
        sectionIds.forEach(function (id) {
          var section = document.getElementById(id);
          if (!section) return;
          var bounds = section.getBoundingClientRect();
          if (bounds.top <= focusY && bounds.bottom > focusY) currentId = id;
        });
        var activeHref = currentId === 'home' ? '#home' : sectionLinks[currentId];
        document.querySelectorAll('.bottom-nav a').forEach(function (link) {
          var active = link.getAttribute('href') === activeHref;
          link.classList.toggle('active', active);
          if (active) link.setAttribute('aria-current', 'location');
          else link.removeAttribute('aria-current');
        });
        document.querySelectorAll('.desktop-nav a').forEach(function (link) {
          link.classList.toggle('active', link.getAttribute('href') === '#' + currentId);
        });
      }
      var navScrollQueued = false;
      function queueNavigationSync() {
        if (navScrollQueued) return;
        navScrollQueued = true;
        requestAnimationFrame(function () {
          navScrollQueued = false;
          syncActiveNavigation();
        });
      }
      window.addEventListener('scroll', queueNavigationSync, { passive: true });
      window.addEventListener('resize', queueNavigationSync, { passive: true });
      syncActiveNavigation();

      // Auto follows screen size. Manual modes persist across reloads and device widths.
      var switcher = document.getElementById('viewSwitcher');
      var trigger = document.getElementById('viewTrigger');
      var label = document.getElementById('viewLabel');
      var controls = Array.from(switcher.querySelectorAll('[data-view]'));
      function setMenu(open) {
        switcher.classList.toggle('open', open);
        trigger.setAttribute('aria-expanded', String(open));
      }
      function setView(mode) {
        if (!['auto', 'mobile', 'desktop'].includes(mode)) mode = 'auto';
        body.classList.remove('force-mobile', 'force-desktop', 'header-collapsed');
        menuBtn.setAttribute('aria-expanded', 'false');
        menuBtn.querySelector('i').className = 'fas fa-bars';
        if (mode !== 'auto') body.classList.add('force-' + mode);
        label.textContent = mode.charAt(0).toUpperCase() + mode.slice(1) + ' view';
        trigger.setAttribute('aria-label', 'Layout: ' + mode + '. Open view options');
        controls.forEach(function (button) {
          var chosen = button.dataset.view === mode;
          button.classList.toggle('active', chosen);
          button.setAttribute('aria-pressed', String(chosen));
        });
        try { localStorage.setItem('kdc-view', mode) } catch (e) { }
        setMenu(false);
      }
      trigger.addEventListener('click', function () { setMenu(!switcher.classList.contains('open')) });
      controls.forEach(function (button) { button.addEventListener('click', function () { setView(button.dataset.view) }) });
      document.addEventListener('click', function (e) { if (!switcher.contains(e.target)) setMenu(false) });
      document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && switcher.classList.contains('open')) { setMenu(false); trigger.focus() } });
      var savedMode = 'auto';
      try { savedMode = localStorage.getItem('kdc-view') || 'auto' } catch (e) { }
      // Resolution adjuster is commented out of the visual design. Always use responsive auto mode.
      setView('auto');

    })();
  </script>
  <script>
    (function () {
      var dateEl = document.getElementById('kdLiveDate');
      var timeEl = document.getElementById('kdLiveTime');
      if (!dateEl || !timeEl) return;
      var timezone = 'Asia/Manila';
      var formatDate = new Intl.DateTimeFormat('en-PH', {
        timeZone: timezone, weekday: 'short', month: 'short', day: 'numeric', year: 'numeric'
      });
      var formatTime = new Intl.DateTimeFormat('en-PH', {
        timeZone: timezone, hour: 'numeric', minute: '2-digit', hour12: true
      });
      function updateClock() {
        var now = new Date();
        dateEl.textContent = formatDate.format(now);
        timeEl.textContent = formatTime.format(now);
        dateEl.setAttribute('datetime', now.toISOString());
        timeEl.setAttribute('datetime', now.toISOString());
      }
      updateClock();
      var interval = setInterval(updateClock, 15000);
      document.addEventListener('visibilitychange', function () {
        if (!document.hidden) updateClock();
      });
      window.addEventListener('pagehide', function () { clearInterval(interval); }, { once: true });
    })();
  </script>

  <script defer src="portal-chat.js?v=20261119-7"></script>
  <script>
    (function () {
      var model = document.getElementById('civicHallModel');
      var controls = document.getElementById('civicHallControls');
      var slider = document.getElementById('civicHallAngle');
      var reset = document.getElementById('civicHallReset');
      if (model && controls && slider && reset) {
        function rotateHall() {
          model.style.setProperty('--hall-angle', slider.value + 'deg');
          slider.setAttribute('aria-valuetext', slider.value + ' degrees');
        }
        slider.addEventListener('input', rotateHall);
        reset.addEventListener('click', function () {
          slider.value = '-22';
          rotateHall();
        });
        rotateHall();
        controls.hidden = false;
      }
      if (!window.matchMedia || !window.matchMedia('(hover: hover) and (pointer: fine) and (prefers-reduced-motion: no-preference)').matches) return;
      document.querySelectorAll('#serviceGrid .service-card:not([aria-disabled="true"])').forEach(function (card) {
        var bounds;
        card.addEventListener('pointerenter', function () { bounds = card.getBoundingClientRect(); });
        card.addEventListener('pointermove', function (event) {
          if (event.pointerType !== 'mouse' || !bounds || !bounds.width || !bounds.height) return;
          var x = Math.max(0, Math.min(1, (event.clientX - bounds.left) / bounds.width));
          var y = Math.max(0, Math.min(1, (event.clientY - bounds.top) / bounds.height));
          card.style.setProperty('--service-spot-x', (x * 100).toFixed(1) + '%');
          card.style.setProperty('--service-spot-y', (y * 100).toFixed(1) + '%');
          card.style.setProperty('--service-tilt-x', ((.5 - y) * 5).toFixed(2) + 'deg');
          card.style.setProperty('--service-tilt-y', ((x - .5) * 5).toFixed(2) + 'deg');
          card.classList.add('civic-tilt-active');
        });
        function resetCard() {
          bounds = null;
          card.classList.remove('civic-tilt-active');
          ['--service-spot-x','--service-spot-y','--service-tilt-x','--service-tilt-y'].forEach(function (name) { card.style.removeProperty(name); });
        }
        card.addEventListener('pointerleave', resetCard);
        card.addEventListener('pointercancel', resetCard);
      });
    })();
  </script>
</body>

</html>