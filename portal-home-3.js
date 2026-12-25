(function () {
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
