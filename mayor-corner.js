/* Accessible progressive-enhancement tabs. */
(function () {
  'use strict';
  function init() {
    const tablist = document.getElementById('tabsNav');
    if (!tablist) return;
    const tabs = Array.from(tablist.querySelectorAll('[role="tab"]'));
    const panels = Array.from(document.querySelectorAll('.tab-panels [role="tabpanel"]'));
    if (!tabs.length || tabs.some(tab => !panels.some(panel => panel.id === tab.getAttribute('aria-controls')))) return;
    function selectedFromHash() {
      return tabs.find(tab => '#' + tab.getAttribute('aria-controls') === window.location.hash);
    }
    function activate(tab, focus, updateHash) {
      if (!tab) return;
      const panelId = tab.getAttribute('aria-controls');
      tabs.forEach(button => {
        const active = button === tab;
        button.classList.toggle('active', active);
        button.setAttribute('aria-selected', String(active));
        button.tabIndex = active ? 0 : -1;
      });
      panels.forEach(panel => {
        const active = panel.id === panelId;
        panel.classList.toggle('active', active);
        panel.hidden = !active;
      });
      if (updateHash) {
        try { window.history.replaceState(null, '', '#' + panelId); } catch (_) {}
      }
      if (focus) tab.focus();
    }
    tabs.forEach((tab, index) => {
      tab.addEventListener('click', () => activate(tab, false, true));
      tab.addEventListener('keydown', event => {
        let next;
        if (event.key === 'ArrowRight') next = (index + 1) % tabs.length;
        else if (event.key === 'ArrowLeft') next = (index + tabs.length - 1) % tabs.length;
        else if (event.key === 'Home') next = 0;
        else if (event.key === 'End') next = tabs.length - 1;
        else return;
        event.preventDefault();
        activate(tabs[next], true, true);
      });
    });
    window.addEventListener('hashchange', () => { const selected = selectedFromHash(); if (selected) activate(selected, false, false); });
    activate(selectedFromHash() || tabs.find(tab => tab.getAttribute('aria-selected') === 'true') || tabs[0], false, false);
    document.body.classList.add('mc-tabs-ready');
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init, {once:true});
  else init();
}());
