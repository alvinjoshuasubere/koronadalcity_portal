(function () {
      var body = document.body;
      // Visual-only alignment: the continuous welcome artwork extends exactly
      // to the top of the standalone header, even when its height changes.
      var welcomeHeader = document.getElementById('portalHeader');
      var welcomeHero = document.querySelector('.portal-shell > .civic-hero');
      function alignWelcomeBackdrop() {
        if (!welcomeHeader || !welcomeHero) return;
        var headerHeight = Math.ceil(welcomeHeader.getBoundingClientRect().height);
        welcomeHero.style.setProperty('--kd-home-header-height', headerHeight + 'px');
        body.style.setProperty('--kd-home-nav-offset', (headerHeight + 8) + 'px');
      }
      alignWelcomeBackdrop();
      window.addEventListener('resize', alignWelcomeBackdrop, { passive: true });
      if (welcomeHeader && typeof ResizeObserver === 'function') {
        var welcomeBackdropObserver = new ResizeObserver(alignWelcomeBackdrop);
        welcomeBackdropObserver.observe(welcomeHeader);
      }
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
      document.querySelectorAll('a[href^="#"]').forEach(function (a) { a.onclick = function (e) { var hash = a.getAttribute('href'); if (!hash || hash === '#') return; var t = document.getElementById(hash.slice(1)); if (t) { e.preventDefault(); t.scrollIntoView({ behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth', block: 'start' }); } } });
      // Exactly one current link in each navigation group. Update visual state and
      // aria-current together so the initial Home state never remains highlighted.
      var sectionIds = ['city-info', 'services', 'leadership', 'emergency'];
      var sectionLinks = {
        'city-info': '#home',
        services: '#services', leadership: 'city-officials',
        emergency: 'emergency-contacts'
      };
      function setCurrentNavLink(nav, href) {
        if (!nav) return;
        var links = Array.from(nav.querySelectorAll('a[href]'));
        var current = links.find(function (link) { return link.getAttribute('href') === href; })
          || links.find(function (link) { return link.getAttribute('href') === '#home'; })
          || links[0];
        links.forEach(function (link) {
          var active = link === current;
          link.classList.toggle('active', active);
          if (active) link.setAttribute('aria-current', 'location');
          else link.removeAttribute('aria-current');
        });
      }
      function syncActiveNavigation() {
        var header = document.getElementById('portalHeader');
        var headerBottom = header ? header.getBoundingClientRect().bottom : 0;
        var focusY = Math.min(window.innerHeight - 1, Math.max(headerBottom + 12, Math.min(window.innerHeight * 0.35, 220)));
        var currentId = 'home', closestTop = -Infinity;
        sectionIds.forEach(function (id) {
          var section = document.getElementById(id);
          if (!section) return;
          var top = section.getBoundingClientRect().top;
          if (top <= focusY && top >= closestTop) {
            currentId = id;
            closestTop = top;
          }
        });
        var activeHref = sectionLinks[currentId] || '#home';
        setCurrentNavLink(document.getElementById('desktopNav'), activeHref);
        setCurrentNavLink(document.querySelector('.kd-mobile-nav'), activeHref);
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
      window.addEventListener('hashchange', queueNavigationSync);
      window.addEventListener('pageshow', queueNavigationSync);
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
