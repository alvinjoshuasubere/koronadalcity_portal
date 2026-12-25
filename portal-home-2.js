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
