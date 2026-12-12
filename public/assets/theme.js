// Wunschliste – Darstellung: automatisch nach System, per Knopf fest auf Hell oder Dunkel.
// Läuft synchron im <head>, damit die gespeicherte Wahl vor dem ersten Zeichnen greift.
(() => {
  'use strict';

  const KEY = 'wunschliste-theme';
  const MODES = ['auto', 'light', 'dark'];
  const LABELS = { auto: 'Automatisch', light: 'Hell', dark: 'Dunkel' };
  const ICONS = { auto: 'theme-auto', light: 'sun', dark: 'moon' };
  const root = document.documentElement;

  const read = () => {
    try {
      const v = localStorage.getItem(KEY);
      return MODES.includes(v) ? v : 'auto';
    } catch (e) {
      return 'auto';
    }
  };
  const save = (mode) => {
    try {
      if (mode === 'auto') localStorage.removeItem(KEY);
      else localStorage.setItem(KEY, mode);
    } catch (e) { /* ohne Speicher gilt die Wahl nur bis zum Neuladen */ }
  };

  const apply = (mode) => {
    if (mode === 'auto') delete root.dataset.theme;
    else root.dataset.theme = mode;
  };

  let mode = read();
  apply(mode);

  document.addEventListener('DOMContentLoaded', () => {
    const button = document.querySelector('[data-theme-toggle]');
    if (!button) return;
    const use = button.querySelector('use');

    const render = () => {
      const next = MODES[(MODES.indexOf(mode) + 1) % MODES.length];
      const text = `Darstellung: ${LABELS[mode]} (wechseln zu ${LABELS[next]})`;
      button.title = text;
      button.setAttribute('aria-label', text);
      if (use) use.setAttribute('href', use.getAttribute('href').replace(/#.*$/, '#' + ICONS[mode]));
      // Farbe der Browserleiste: bei fester Wahl beide Einträge auf dieselbe Farbe setzen.
      document.querySelectorAll('meta[name="theme-color"]').forEach((meta) => {
        meta.content = mode === 'auto' ? meta.dataset.color : meta.dataset[mode];
      });
    };

    button.hidden = false;
    render();
    button.addEventListener('click', () => {
      mode = MODES[(MODES.indexOf(mode) + 1) % MODES.length];
      apply(mode);
      save(mode);
      render();
    });
  });
})();
