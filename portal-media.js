(function () {
  'use strict';
  function useFallback(img) {
    if (!(img instanceof HTMLImageElement) || !img.hasAttribute('data-kd-image-fallback')) return;
    const fallback = img.nextElementSibling;
    if (!fallback) return;
    img.hidden = true;
    fallback.hidden = false;
  }
  document.addEventListener('error', event => useFallback(event.target), true);
  document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('img[data-kd-image-fallback]').forEach(img => {
      if (img.complete && img.naturalWidth === 0) useFallback(img);
    });
  }, {once:true});
}());
