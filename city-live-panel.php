<?php
/* Shared city map and live weather panel. Coordinates: Koronadal City Hall. */
?>
<section class="kd-live-section" id="live-city-data" aria-labelledby="kdLiveTitle">
  <div class="kd-live-intro">
    <div><span class="kd-live-eyebrow"><i class="fas fa-satellite-dish" aria-hidden="true"></i> KORONADAL CITY INFORMATION</span>
      <h2 id="kdLiveTitle">Koronadal Weather</h2>
      <p>See current conditions and the five-day forecast for Koronadal City.</p>
    </div>
    <span class="kd-live-locality"><i class="fas fa-location-dot" aria-hidden="true"></i> Koronadal, South Cotabato</span>
  </div>
  <div class="kd-live-grid kd-live-weather-only">
    <article class="kd-live-card kd-weather-card" aria-label="Koronadal weather forecast">
      <div class="kd-live-card-head"><div><span class="kd-card-overline">LIVE WEATHER</span><h3>Koronadal Forecast</h3></div><i class="fas fa-cloud-sun" aria-hidden="true"></i></div>
      <div class="kd-current-weather">
        <div class="kd-temp" data-weather-temp aria-live="polite">--°C</div>
        <div class="kd-weather-description"><strong data-weather-status>Loading weather...</strong><span data-weather-updated>Local time (Asia/Manila)</span></div>
      </div>
      <div class="kd-weather-details">
        <div><i class="fas fa-droplet" aria-hidden="true"></i><span>Humidity</span><strong data-weather-humidity>--%</strong></div>
        <div><i class="fas fa-wind" aria-hidden="true"></i><span>Wind</span><strong data-weather-wind>-- km/h</strong></div>
      </div>
      <div class="kd-forecast-heading">5-Day Forecast</div>
      <div class="kd-forecast" data-weather-forecast aria-label="Five-day weather forecast"><span class="kd-weather-loading">Loading forecast...</span></div>
      <p class="kd-weather-source">Forecast by <a href="https://open-meteo.com/" target="_blank" rel="noopener noreferrer">Open-Meteo</a>. Local forecast, refreshed automatically. <a href="https://www.accuweather.com/en/ph/koronadal-city/266053/daily-weather-forecast/266053" target="_blank" rel="noopener noreferrer">Alternative forecast</a>.</p>
    </article>

  </div>
</section>
<script src="city-live-panel.js?v=1"></script>

<?php include __DIR__ . '/barangay-map.php'; ?>
