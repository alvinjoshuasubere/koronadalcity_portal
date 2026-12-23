/* Interactive perspective on the supplied illustration; not a 360-degree model. */
(function () {
  'use strict';
  var stage = document.querySelector('[data-tour-preview]');
  if (!stage) return;
  var viewport = stage.querySelector('.civic-tour-viewport');
  var controls = stage.querySelector('.civic-tour-controls');
  if (!viewport || !controls) return;
  var motion = window.matchMedia ? window.matchMedia('(prefers-reduced-motion: reduce)') : { matches: false };
  var yaw = 0, pitch = 0, drag = null, locked = false;
  var clamp = function (value, min, max) { return Math.max(min, Math.min(max, value)); };

  function setPose(nextYaw, nextPitch, spotX, spotY) {
    yaw = clamp(nextYaw, -11, 11);
    pitch = clamp(nextPitch, -7, 7);
    stage.style.setProperty('--tour-yaw', yaw.toFixed(2) + 'deg');
    stage.style.setProperty('--tour-pitch', pitch.toFixed(2) + 'deg');
    // Preserve the whole facade at rest; zoom in slightly only while tilting.
    var angle = Math.max(Math.abs(yaw) / 11, Math.abs(pitch) / 7);
    stage.style.setProperty('--tour-zoom', (1 + angle * 0.075).toFixed(3));
    stage.style.setProperty('--tour-pan-x', (-yaw * 0.7).toFixed(2) + 'px');
    stage.style.setProperty('--tour-pan-y', (pitch * 0.7).toFixed(2) + 'px');
    stage.style.setProperty('--tour-spot-x', clamp(spotX === undefined ? 50 : spotX, 0, 100) + '%');
    stage.style.setProperty('--tour-spot-y', clamp(spotY === undefined ? 50 : spotY, 0, 100) + '%');
  }
  function reset() {
    locked = false;
    stage.classList.remove('is-tracking');
    setPose(0, 0);
  }
  function changeAngle(deltaYaw, deltaPitch) {
    locked = true;
    stage.classList.remove('is-tracking');
    setPose(yaw + deltaYaw, pitch + deltaPitch);
  }
  function finishDrag(event) {
    if (!drag || event.pointerId !== drag.id) return;
    drag = null;
    stage.classList.remove('is-dragging', 'is-tracking');
    if (viewport.hasPointerCapture && viewport.hasPointerCapture(event.pointerId)) {
      viewport.releasePointerCapture(event.pointerId);
    }
  }

  viewport.addEventListener('pointerdown', function (event) {
    if (event.isPrimary === false || event.button !== 0 || drag) return;
    locked = true;
    drag = { id: event.pointerId, x: event.clientX, y: event.clientY, yaw: yaw, pitch: pitch };
    stage.classList.add('is-dragging');
    if (viewport.setPointerCapture) {
      try { viewport.setPointerCapture(event.pointerId); } catch (_) { /* Native scroll may cancel the pointer. */ }
    }
  });
  viewport.addEventListener('pointermove', function (event) {
    var bounds = viewport.getBoundingClientRect();
    if (!bounds.width || !bounds.height) return;
    var x = clamp((event.clientX - bounds.left) / bounds.width, 0, 1);
    var y = clamp((event.clientY - bounds.top) / bounds.height, 0, 1);
    if (drag && drag.id === event.pointerId) {
      setPose(drag.yaw + (event.clientX - drag.x) * 38 / bounds.width,
              drag.pitch - (event.clientY - drag.y) * 24 / bounds.height, x * 100, y * 100);
    } else if (!drag && !locked && !motion.matches && event.pointerType === 'mouse') {
      stage.classList.add('is-tracking');
      setPose((x - 0.5) * 15, (0.5 - y) * 9, x * 100, y * 100);
    }
  });
  viewport.addEventListener('pointerup', finishDrag);
  viewport.addEventListener('pointercancel', finishDrag);
  viewport.addEventListener('lostpointercapture', finishDrag);
  viewport.addEventListener('pointerleave', function () {
    if (!drag && !locked) reset();
  });

  viewport.addEventListener('keydown', function (event) {
    if (event.key === 'ArrowLeft') changeAngle(-5, 0);
    else if (event.key === 'ArrowRight') changeAngle(5, 0);
    else if (event.key === 'ArrowUp') changeAngle(0, 4);
    else if (event.key === 'ArrowDown') changeAngle(0, -4);
    else if (event.key === 'Home' || event.key === 'Escape') reset();
    else return;
    event.preventDefault();
  });
  controls.querySelectorAll('[data-tour-action]').forEach(function (button) {
    button.addEventListener('click', function () {
      var action = button.getAttribute('data-tour-action');
      if (action === 'left') changeAngle(-5, 0);
      else if (action === 'right') changeAngle(5, 0);
      else if (action === 'reset') reset();
    });
  });
  // Only expose controls once all handlers are ready. Without JS the photo and
  // the tour link still work as a normal static card.
  viewport.tabIndex = 0;
  viewport.setAttribute('role', 'group');
  viewport.setAttribute('aria-label', 'City Hall image preview. Drag or use arrow keys to tilt. Press Home to reset.');
  stage.classList.add('is-enhanced');
  controls.hidden = false;
})();
