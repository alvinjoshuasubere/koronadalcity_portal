<?php
$officials = [];
$dataFile = __DIR__ . '/data/officials.json';
if (file_exists($dataFile)) {
    $decoded = json_decode(file_get_contents($dataFile), true);
    if (is_array($decoded)) $officials = $decoded;
}
$mayorData = null;
foreach ($officials as $off) {
    $pos = strtolower($off['position'] ?? '');
    if (strpos($pos, 'mayor') !== false && strpos($pos, 'vice') === false) {
        $mayorData = $off;
        break;
    }
}
function mcInitials($name) {
    $name = preg_replace('/^(Hon\.\s*)/i', '', $name);
    $name = preg_replace('/["\']/', '', $name);
    $parts = preg_split('/\s+/', trim($name));
    $slice = static function ($value, $length) {
        return function_exists('mb_substr') ? mb_substr($value, 0, $length, 'UTF-8') : substr($value, 0, $length);
    };
    $initials = count($parts) >= 2 ? $slice($parts[0], 1) . $slice(end($parts), 1) : $slice($name, 2);
    return function_exists('mb_strtoupper') ? mb_strtoupper($initials, 'UTF-8') : strtoupper($initials);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#122b50">
    <title>Mayor's Corner — Koronadal City</title>
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700;800&family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400;1,600&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

  <link rel="stylesheet" href="city-portal.css?v=20261120-9" />
  <link rel="stylesheet" href="portal-theme.css?v=20261223-3">
</head>
<body class="mc-page">

<!-- Navbar -->
<nav class="nav" id="nav">
    <a href="./" class="nav-brand">
        <img src="Logo.png" alt="Koronadal City">
        <div class="nav-brand-text">
            <strong>City of Koronadal</strong>
            <small>Government Services Portal</small>
        </div>
    </a>
    <div class="mc-nav-links" role="navigation" aria-label="Main navigation">
      <a href="./"><i class="fas fa-house" aria-hidden="true"></i><span>Home</span></a><a href="./#services"><i class="fas fa-grip" aria-hidden="true"></i><span>Services</span></a><a href="mayor-corner" class="active" aria-current="page"><i class="fas fa-landmark" aria-hidden="true"></i><span>Mayor's Corner</span></a><a href="city-officials"><i class="fas fa-users" aria-hidden="true"></i><span>Leadership</span></a><a href="emergency-contacts" class="kd-nav-emergency"><i class="fas fa-phone-volume" aria-hidden="true"></i><span>Emergency</span></a>
    </div>
    <label class="kd-page-select"><i class="fas fa-compass" aria-hidden="true"></i><span class="kd-sr-only">Go to page</span><select aria-label="Go to page" onchange="if(this.value) window.location.href=this.value"><option value="">Go to page</option><option value="./">Home</option><option value="./#services">Online Services</option><option value="mayor-corner" selected>Mayor's Corner</option><option value="city-officials">City Leadership</option><option value="emergency-contacts">Emergency Contacts</option><option value="./#city-info">City &amp; Barangay Info</option></select></label>
</nav>

<!-- Mayor's Corner signature banner -->
<section class="mc-mayor-banner" aria-labelledby="mcBannerHeading">
    <div class="mc-banner-inner">
        <div class="mc-banner-copy">
            <h1 id="mcBannerHeading" class="mc-banner-heading">Mayor's Corner</h1>
            <div class="mc-heart-ornament" aria-hidden="true"><span></span><i class="fas fa-heart"></i><span></span></div>
            <figure class="mc-banner-quote">
                <blockquote>
                    <span class="mc-banner-lead">SERBISYONG <span>TOTOO</span></span>
                    <span class="mc-banner-tagline">PARA SA DIYOS AT PARA SA TAO!</span>
                </blockquote>
                <figcaption>
                    <strong>Mayor Erlinda &quot;Bing&quot; Pabi-Araquil</strong>
                    <span>Mayor of Koronadal City</span>
                </figcaption>
            </figure>
        </div>
        <div class="mc-banner-portrait">
            <span class="mc-portrait-heart" aria-hidden="true"><i class="fas fa-heart"></i></span>
            <span class="mc-portrait-outline" aria-hidden="true"><i class="far fa-heart"></i></span>
            <?php if (is_file(__DIR__ . '/Mayor.png')): ?>
                <img class="mc-mayor-portrait-img" src="Mayor.png" alt="<?= htmlspecialchars($mayorData['name'] ?? 'City Mayor', ENT_QUOTES, 'UTF-8') ?>" fetchpriority="high" onerror="this.hidden=true;this.nextElementSibling.hidden=false">
                <div class="mc-portrait-fallback" hidden><?= htmlspecialchars(mcInitials($mayorData['name'] ?? 'M'), ENT_QUOTES, 'UTF-8') ?></div>
            <?php else: ?>
                <div class="mc-portrait-fallback"><?= htmlspecialchars(mcInitials($mayorData['name'] ?? 'M'), ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Tabs -->
<div class="tabs-section">
    <div class="tabs-nav" id="tabsNav" role="tablist" aria-label="Mayor's Corner sections">
        <button type="button" class="tab-btn active" data-tab="profile" id="mc-tab-profile" role="tab" aria-selected="true" aria-controls="tab-profile" tabindex="0">
            <i class="fas fa-user"></i> <span class="tab-label">Biography</span>
        </button>
        <button type="button" class="tab-btn" data-tab="governance" id="mc-tab-governance" role="tab" aria-selected="false" aria-controls="tab-governance" tabindex="-1">
            <i class="fas fa-shield-halved"></i> <span class="tab-label">Leadership</span>
        </button>
        <button type="button" class="tab-btn" data-tab="agenda" id="mc-tab-agenda" role="tab" aria-selected="false" aria-controls="tab-agenda" tabindex="-1">
            <i class="fas fa-chart-line"></i> <span class="tab-label">Future Plans</span>
        </button>
    </div>

    <div class="tab-panels">

        <!-- ═══ TAB: PROFILE ═══ -->
        <div class="tab-panel active" id="tab-profile" role="tabpanel" aria-labelledby="mc-tab-profile">
            <div class="mc-bio-intro">
                <span class="mc-bio-eyebrow">MEET YOUR CITY MAYOR</span>
                <h2>Biography and Public Service Journey</h2>
                <p>Mayor Erlinda “Bing” Pabi-Araquil brings together experience in broadcast journalism and local government. From her broadcasting career beginning in 1993 to her service as a three-term city councilor and later City Vice Mayor, her work has centered on connecting with communities and addressing the concerns of Koronadaleños.</p>
            </div>

            <div class="formal-section">
                <div class="formal-heading">
                    <div class="formal-heading-text"><span class="hl">Educational</span> Background</div>
                    <div class="formal-heading-line"></div>
                </div>
                <div class="formal-card">
                    <p>A graduate of <strong>Bachelor of Science in Development Communication major in Broadcasting</strong>.</p>
                    <p>A Masters Degree holder in <strong>Master in Development Management and Governance</strong>, and a <strong>Doctor in Public Administration</strong>.</p>
                </div>
            </div>

            <div class="formal-section">
                <div class="formal-heading">
                    <div class="formal-heading-text"><span class="hl">Broadcasting</span> Career</div>
                    <div class="formal-heading-line"></div>
                </div>
                <div class="formal-card">
                    <p>She is a professional Broadcast Journalist for many years now. She started her radio broadcast career in <strong>1993</strong> as News Director and Reporter/Anchor at <strong>RMN Radio Mindanao Network</strong>.</p>
                    <p>She also worked as a reporter/anchor/news director at <strong>Bombo Radyo Philippines</strong> and later as part of <strong>GMA Super Radyo</strong>.</p>
                    <p>She is also more popularly known as <strong>BRIGADA BING</strong> since she is one of the Brigada Group's broadcast icons, having been part of it for more than a decade.</p>
                </div>
            </div>

            <div class="formal-section">
                <div class="formal-heading">
                    <div class="formal-heading-text"><span class="hl">Personal</span> Life</div>
                    <div class="formal-heading-line"></div>
                </div>
                <div class="formal-card">
                    <p>A wife to <strong>Atty. Phinney Araquil</strong> and a loving mother to two bright and pretty daughters, <strong>Kathleen</strong> and <strong>Katrina Charm</strong>.</p>
                </div>
            </div>

            <div class="formal-section">
                <div class="formal-heading">
                    <div class="formal-heading-text"><span class="hl">Public Service</span> Journey</div>
                    <div class="formal-heading-line"></div>
                </div>
                <div class="formal-letter">
                    <p>A defender of the masses, a <strong>three-term Councilor</strong> of the City of Koronadal. Her guiding principle as the former Vice Mayor of the City of Koronadal is&hellip;</p>
                    <p>Mayor Araquil brings with her a wealth of experience in public service and a deep commitment to the welfare of the people of Koronadal. Prior to assuming the role of Mayor, she served as the <strong>City Vice Mayor</strong>, where she demonstrated strong leadership, dedication, and a passion for making a positive difference in the lives of her constituents.</p>
                    <p>Throughout her career, Mayor Araquil has been actively involved in various community initiatives and projects aimed at promoting <strong>social development</strong>, <strong>economic growth</strong>, and <strong>environmental sustainability</strong>. She has been a strong advocate for women's rights, children's welfare, and the empowerment of marginalized sectors of society.</p>
                    <p>As the new Mayor of Koronadal City, Mayor Araquil is committed to building on the progress and achievements of the previous administration and working towards a more prosperous, inclusive, and sustainable future for the city.</p>
                    <p>She has outlined a clear vision and agenda for the city, which includes priorities such as improving infrastructure, enhancing public services, promoting economic development, protecting the environment, and strengthening community engagement.</p>
                    <p>Mayor Araquil is a leader who listens to the voices of the people and is dedicated to working with them to address their needs and concerns. She believes in the power of collaboration and partnership, and she is committed to working with all sectors of society to achieve the shared goals and aspirations of the people of Koronadal City.</p>
                </div>
            </div>

            <div class="formal-quote">
                <div class="formal-quote-text">EPADAYON ANG KANAMI SANG BAGONG KORONADAL&hellip;</div>
                <div class="formal-quote-attr">SERBISYONG TOTOO PARA SA DIYOS AT PARA SA TAO!</div>
            </div>
        </div>

        <!-- ═══ TAB: GOVERNANCE ═══ -->
        <div class="tab-panel" id="tab-governance" role="tabpanel" aria-labelledby="mc-tab-governance" hidden>
            <div class="mc-bio-intro">
                <span class="mc-bio-eyebrow">LEADERSHIP PRINCIPLES</span>
                <h2>A People-Centered Approach to Governance</h2>
                <p>The administration describes its leadership through the EPA framework: Empowered by Faith, People-Centered Governance, and Accountable Governance.</p>
            </div>

            <div class="formal-section">
                <div class="formal-heading">
                    <div class="formal-heading-text">&ldquo;Serbisyong Totoo. <span class="hl">EPAdayon.</span>&rdquo;</div>
                    <div class="formal-heading-line"></div>
                </div>
                <div class="formal-card">
                    <p>&ldquo;Serbisyong Totoo. EPAdayon&rdquo; embodies a leadership brand rooted in integrity, faith, and unwavering commitment to the people. Guided by the principles of <strong><span class="mc-epa-highlight"><span>E</span> <span>P</span> <span>A</span></span>&mdash;Empowered by Faith, People-Centered, Accountable Governance</strong>, it reflects an administration that draws strength from moral conviction, listens and responds to the needs of every sector, and upholds transparency and responsibility in public service.</p>
                    <p>More than a slogan, it is a continuing promise to sustain progress, deepen trust, and ensure that every program, decision, and action genuinely serves the common good&mdash;moving Koronadal forward with purpose and unity.</p>
                </div>
            </div>

            <section class="formal-section mc-governance-section" aria-labelledby="mcPillarsHeading">
                <div class="formal-heading">
                    <h2 id="mcPillarsHeading" class="formal-heading-text">The <span class="hl">Three Pillars</span> of Governance</h2>
                    <div class="formal-heading-line"></div>
                </div>
                <div class="epa-grid">
                    <article class="epa-card epa-e">
                        <div class="epa-letter-box" aria-hidden="true">E</div>
                        <div class="epa-body">
                            <h3><span class="mc-epa-initial">E</span>mpowered by Faith</h3>
                            <p>Every action and decision is anchored on a strong and unwavering faith in God. This serves as the source of strength, guidance, and purpose in all government undertakings. Public service is regarded as a sacred duty, where integrity, moral values, and respect for all creation are always upheld. Faith stands as the firm foundation in facing challenges and ensuring that all endeavors are carried out for the common good and for the greater glory of God.</p>
                        </div>
                    </article>
                    <article class="epa-card epa-p">
                        <div class="epa-letter-box" aria-hidden="true">P</div>
                        <div class="epa-body">
                            <h3><span class="mc-epa-initial">P</span>eople-Centered Governance</h3>
                            <p>The utmost priority is the welfare and well-being of every constituent. All programs, projects, and services are designed and implemented based on the genuine needs and aspirations of the people. Every individual&mdash;regardless of status or standing in society&mdash;is accorded equal opportunity, respect, and attention. The administration constantly listens to the voice of the public and strives to address their concerns, necessities, and dreams. The progress of the city is measured by the tangible improvement in the quality of life of each and every resident.</p>
                        </div>
                    </article>
                    <article class="epa-card epa-a">
                        <div class="epa-letter-box" aria-hidden="true">A</div>
                        <div class="epa-body">
                            <h3><span class="mc-epa-initial">A</span>ccountable Governance</h3>
                            <p>Leadership is exercised with transparency, honesty, and full responsibility for all actions and decisions. Public resources are utilized wisely, efficiently, and solely for purposes that benefit the greater majority. All processes are clear and accessible, allowing the people to monitor and inquire about government transactions at any time. Officials and public servants are always ready to explain their actions and answer inquiries, while errors are promptly corrected to prevent recurrence. The trust given by the people is deeply valued and continuously nurtured through consistent truthfulness, accuracy, and uprightness in all official dealings.</p>
                        </div>
                    </article>
                </div>
            </section>

            <div class="formal-quote">
                <div class="formal-quote-text">Governance Brand: &ldquo;Serbisyong Totoo. EPAdayon.&rdquo;</div>
                <div class="formal-quote-attr">A leadership approach grounded in faith, driven by genuine public service, and committed to inclusive, transparent, and accountable governance&mdash;sustaining progress for a stronger Koronadal.</div>
            </div>
        </div>

        <!-- ═══ TAB: AGENDA ═══ -->
        <div class="tab-panel" id="tab-agenda" role="tabpanel" aria-labelledby="mc-tab-agenda" hidden>
            <div class="mc-bio-intro">
                <span class="mc-bio-eyebrow">MOVING KORONADAL FORWARD</span>
                <h2>Vision and Future Development Priorities</h2>
                <p>The administration's development agenda focuses on five connected sectors: social development, economic opportunities, environmental protection, infrastructure, and accountable governance. These are stated priorities, not announcements of newly approved projects or funding.</p>
            </div>

            <section class="formal-section mc-sectors-section" aria-labelledby="mcSectorsHeading">
                <div class="formal-heading">
                    <h2 id="mcSectorsHeading" class="formal-heading-text">5 Integrated <span class="hl">Development Sectors</span></h2>
                    <div class="formal-heading-line"></div>
                </div>
                <div class="sectors-grid">
                    <article class="sector-card">
                        <div class="sector-icon si-social" aria-hidden="true"><i class="fas fa-heart"></i></div>
                        <h3>Social Development</h3>
                        <p>Strengthening health, education, social welfare, and cultural development while promoting discipline, inclusivity, and empowered communities.</p>
                    </article>
                    <article class="sector-card">
                        <div class="sector-icon si-economic" aria-hidden="true"><i class="fas fa-coins"></i></div>
                        <h3>Economic Development</h3>
                        <p>Advancing inclusive growth through agriculture, MSMEs, and tourism, while fostering productivity, innovation, and sustainable livelihoods.</p>
                    </article>
                    <article class="sector-card">
                        <div class="sector-icon si-environment" aria-hidden="true"><i class="fas fa-leaf"></i></div>
                        <h3>Environmental Sustainability</h3>
                        <p>Promoting climate resilience, environmental protection, and responsible resource management through community participation and shared stewardship.</p>
                    </article>
                    <article class="sector-card">
                        <div class="sector-icon si-infrastructure" aria-hidden="true"><i class="fas fa-road"></i></div>
                        <h3>Infrastructure & Urban Development</h3>
                        <p>Delivering safe, resilient, inclusive, and future-ready infrastructure and public service systems that support long-term urban growth.</p>
                    </article>
                    <article class="sector-card">
                        <div class="sector-icon si-institutional" aria-hidden="true"><i class="fas fa-landmark"></i></div>
                        <h3>Institutional Strengthening & Governance</h3>
                        <p>Enhancing transparency, efficiency, digital governance, and citizen engagement to build trust and improve public service delivery.</p>
                    </article>
                </div>
            </section>

            <div class="formal-section">
                <div class="formal-heading">
                    <div class="formal-heading-text">Strategic <span class="hl">Outcome</span></div>
                    <div class="formal-heading-line"></div>
                </div>
                <div class="outcome-block">
                    <p>A <strong>faith-driven, people-centered, and accountable</strong> City Government of Koronadal that delivers <strong>sustainable, resilient, and inclusive growth</strong>, anchored on genuine public service and transformed citizen behavior&mdash;ensuring that progress is not only achieved, but sustained.</p>
                </div>
            </div>

            <div class="formal-quote">
                <div class="formal-quote-text">Faith guides &rarr; Genuine Service to People &rarr; protected by Accountability</div>
                <div class="formal-quote-attr">The flow of the EPAdayon Governance Framework</div>
            </div>
        </div>

    </div>
</div>

<!-- App Footer -->
<?php include __DIR__ . '/city-live-panel.php'; ?>
<?php include __DIR__ . '/shared-footer.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const nav = document.getElementById('nav');
    const tabs = Array.from(document.querySelectorAll('#tabsNav [role="tab"]'));
    const panels = Array.from(document.querySelectorAll('.tab-panels [role="tabpanel"]'));
    if (nav) {
        window.addEventListener('scroll', function () {
            nav.classList.toggle('scrolled', window.scrollY > 30);
        }, {passive: true});
    }
    function activateTab(tab, focus) {
        if (!tab) return;
        tabs.forEach(function(button) {
            const active = button === tab;
            button.classList.toggle('active', active);
            button.setAttribute('aria-selected', String(active));
            button.tabIndex = active ? 0 : -1;
        });
        panels.forEach(function(panel) {
            const active = panel.id === 'tab-' + tab.dataset.tab;
            panel.classList.toggle('active', active);
            panel.hidden = !active;
        });
        if (focus) tab.focus();
    }
    tabs.forEach(function(tab, index) {
        tab.addEventListener('click', function() { activateTab(tab, false); });
        tab.addEventListener('keydown', function(event) {
            let next = index;
            if (event.key === 'ArrowRight') next = (index + 1) % tabs.length;
            else if (event.key === 'ArrowLeft') next = (index + tabs.length - 1) % tabs.length;
            else if (event.key === 'Home') next = 0;
            else if (event.key === 'End') next = tabs.length - 1;
            else return;
            event.preventDefault();
            activateTab(tabs[next], true);
        });
    });
    activateTab(document.querySelector('#tabsNav .tab-btn.active') || tabs[0], false);
});
</script>
</body>
</html>
