{{--
  Searchable dropdown for long <select> lists (Position, Department / Unit / School: about 200 options each).
  SearchSelect.enhance(select, { t, toggleClass }) puts a button and a panel with a search box in front of the select.
  The select stays in the form, so its value is still what is submitted and validated; it is only hidden from view.
  Colours: each page sets --ss-bg, --ss-ink, --ss-line, --ss-accent, --ss-mut (fallbacks below).
  Used by resources/views/ssm-service-desk/form.blade.php and index.blade.php.
--}}
<style>
  .ss-wrap { position: relative; }
  .ss-wrap > select.ss-native { position: absolute; left: 0; bottom: 0; width: 100%; height: 1px; opacity: 0; pointer-events: none; }
  .ss-toggle { display: flex; align-items: center; width: 100%; text-align: left; cursor: pointer; }
  .ss-toggle .ss-text { flex: 1; min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
  .ss-toggle.ss-empty .ss-text { color: var(--ss-mut, #7b8aa3); }
  .ss-panel { position: absolute; z-index: 50; left: 0; right: 0; top: calc(100% + 4px); display: none;
    background: var(--ss-bg, #fff); color: var(--ss-ink, #1d2433); border: 1px solid var(--ss-line, #d6dbe6);
    border-radius: 8px; box-shadow: 0 12px 32px rgba(0, 0, 0, .18); padding: 8px; }
  .ss-wrap.ss-open .ss-panel { display: block; }
  .ss-search { width: 100%; border: 1px solid var(--ss-line, #d6dbe6); border-radius: 6px; padding: 8px 10px 8px 32px;
    font-size: 14px; background: transparent; color: inherit; outline: none;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%238a8fa3'%3e%3cpath d='M11.7 10.3a6.5 6.5 0 1 0-1.4 1.4l3.5 3.5a1 1 0 0 0 1.4-1.4l-3.5-3.5zM6.5 11a4.5 4.5 0 1 1 0-9 4.5 4.5 0 0 1 0 9z'/%3e%3c/svg%3e");
    background-repeat: no-repeat; background-position: 10px center; background-size: 14px; }
  .ss-search:focus { border-color: var(--ss-accent, #3b2fb0); }
  .ss-list { list-style: none; margin: 6px 0 0; padding: 0; max-height: 260px; overflow-y: auto; }
  .ss-list li { padding: 7px 10px; border-radius: 6px; font-size: 14px; cursor: pointer; }
  .ss-list li.ss-active { background: var(--ss-accent, #3b2fb0); color: #fff; }
  .ss-list li[aria-selected="true"] { font-weight: 600; }
  .ss-list li.ss-none { color: var(--ss-mut, #7b8aa3); cursor: default; background: none; }
  .ss-list mark { background: none; color: inherit; padding: 0; text-decoration: underline; text-underline-offset: 2px; }
</style>
<script>
window.SearchSelect = (function () {
  const fold = (s) => String(s).normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase();

  function enhance(select, opts) {
    if (!select || select.dataset.ssDone) return null;
    select.dataset.ssDone = '1';
    const t = (opts && opts.t) || ((s) => s);
    const wrap = document.createElement('div');
    wrap.className = 'ss-wrap';
    select.parentNode.insertBefore(wrap, select);

    const toggle = document.createElement('button');
    toggle.type = 'button';
    toggle.className = 'ss-toggle ' + ((opts && opts.toggleClass) || '');
    toggle.setAttribute('aria-haspopup', 'listbox');
    toggle.setAttribute('aria-expanded', 'false');
    const text = document.createElement('span');
    text.className = 'ss-text';
    toggle.appendChild(text);
    // The label of the field now points at the button
    if (select.id) {
      const lbl = document.querySelector('label[for="' + CSS.escape(select.id) + '"]');
      if (lbl) { toggle.id = select.id + '_ss'; lbl.htmlFor = toggle.id; }
    }

    const panel = document.createElement('div');
    panel.className = 'ss-panel';
    const search = document.createElement('input');
    search.type = 'text';
    search.className = 'ss-search';
    search.autocomplete = 'off';
    const list = document.createElement('ul');
    list.className = 'ss-list';
    list.setAttribute('role', 'listbox');
    panel.append(search, list);

    select.classList.add('ss-native');
    select.tabIndex = -1;
    select.setAttribute('aria-hidden', 'true');
    // The select goes first: page scripts that check a field's first input/select must find it, not the search box
    wrap.append(select, toggle, panel);

    const options = () => Array.from(select.options).filter((o) => o.value !== '');
    let shown = [], active = -1;

    function label() {
      const o = select.options[select.selectedIndex];
      const empty = !o || o.value === '';
      text.textContent = empty ? (select.options[0] ? select.options[0].textContent : '') : o.textContent;
      toggle.classList.toggle('ss-empty', empty);
      search.placeholder = t('Type to search');
    }

    function draw() {
      const q = fold(search.value.trim());
      shown = options().filter((o) => !q || fold(o.textContent).includes(q));
      list.innerHTML = '';
      if (!shown.length) {
        const li = document.createElement('li');
        li.className = 'ss-none';
        li.textContent = t('No matches');
        list.appendChild(li);
      }
      shown.forEach((o, i) => {
        const li = document.createElement('li');
        li.setAttribute('role', 'option');
        li.setAttribute('aria-selected', o.selected && o.value !== '' ? 'true' : 'false');
        const s = o.textContent, at = q ? fold(s).indexOf(q) : -1;
        if (at >= 0) {
          const m = document.createElement('mark');
          m.textContent = s.slice(at, at + q.length);
          li.append(s.slice(0, at), m, s.slice(at + q.length));
        } else {
          li.textContent = s;
        }
        li.addEventListener('mousedown', (e) => { e.preventDefault(); pick(i); });
        li.addEventListener('mousemove', () => highlight(i));
        list.appendChild(li);
      });
      highlight(Math.max(0, shown.findIndex((o) => o.selected)));
    }

    function highlight(i) {
      const items = list.querySelectorAll('li[role="option"]');
      items.forEach((li) => li.classList.remove('ss-active'));
      active = items.length ? Math.min(Math.max(i, 0), items.length - 1) : -1;
      if (active >= 0) { items[active].classList.add('ss-active'); items[active].scrollIntoView({ block: 'nearest' }); }
    }

    function open() {
      if (wrap.classList.contains('ss-open')) return;
      wrap.classList.add('ss-open');
      toggle.setAttribute('aria-expanded', 'true');
      search.value = '';
      draw();
      search.focus();
    }

    function close(focusToggle) {
      wrap.classList.remove('ss-open');
      toggle.setAttribute('aria-expanded', 'false');
      if (focusToggle) toggle.focus();
    }

    function pick(i) {
      const o = shown[i];
      if (!o) return;
      select.value = o.value;
      select.dispatchEvent(new Event('input', { bubbles: true }));
      select.dispatchEvent(new Event('change', { bubbles: true }));
      label();
      close(true);
    }

    toggle.addEventListener('click', () => (wrap.classList.contains('ss-open') ? close(true) : open()));
    toggle.addEventListener('keydown', (e) => {
      if (e.key === 'ArrowDown' || e.key === 'Enter' || e.key === ' ') { e.preventDefault(); open(); }
      else if (e.key.length === 1 && !e.ctrlKey && !e.metaKey && !e.altKey) { open(); search.value = e.key; draw(); e.preventDefault(); }
    });
    search.addEventListener('input', draw);
    search.addEventListener('keydown', (e) => {
      if (e.key === 'ArrowDown') { e.preventDefault(); highlight(active + 1); }
      else if (e.key === 'ArrowUp') { e.preventDefault(); highlight(active - 1); }
      else if (e.key === 'Enter') { e.preventDefault(); pick(active); }
      else if (e.key === 'Escape') { e.preventDefault(); close(true); }
      else if (e.key === 'Tab') { close(false); }
    });
    const outside = (e) => {
      if (!wrap.isConnected) { document.removeEventListener('mousedown', outside); return; } // form was redrawn
      if (!wrap.contains(e.target)) close(false);
    };
    document.addEventListener('mousedown', outside);
    // Browser "required" check and page scripts that focus the select land on the button instead
    select.addEventListener('focus', () => toggle.focus());
    select.addEventListener('invalid', () => toggle.focus());
    select.addEventListener('change', label);

    label();
    return { refresh: label };
  }

  return { enhance };
})();
</script>
