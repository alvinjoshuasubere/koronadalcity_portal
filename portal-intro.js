/* Only the first portal entry in a browser tab/session shows the welcome. */
(function () {
  'use strict';
  var key = 'kd-portal-welcome-seen-v1';
  try { if (sessionStorage.getItem(key) === '1') return; } catch (_) {}
  var root = document.documentElement;
  root.classList.add('kd-intro-active');
  var started = false, finished = false, observer;
  var timer = window.setTimeout(dismiss, 4500);
  function dismiss() {
    if (finished) return;
    finished = true;
    if (observer) observer.disconnect();
    window.clearTimeout(timer);
    root.classList.add('kd-intro-leaving');
    window.setTimeout(function () {
      root.classList.remove('kd-intro-active', 'kd-intro-leaving');
      var overlay = document.getElementById('kdPortalIntro');
      if (overlay) overlay.setAttribute('aria-hidden', 'true');
    }, 320);
  }
  function start() {
    if (started || finished || !document.getElementById('kdPortalIntro')) return;
    started = true;
    if (observer) observer.disconnect();
    try { sessionStorage.setItem(key, '1'); } catch (_) {}
    window.clearTimeout(timer);
    timer = window.setTimeout(dismiss, 2300);
  }
  if (typeof MutationObserver === 'function') {
    observer = new MutationObserver(start);
    observer.observe(root, {childList:true,subtree:true});
  }
  document.addEventListener('DOMContentLoaded', start, {once:true});
  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape' && started) dismiss();
  });
  start();
}());
