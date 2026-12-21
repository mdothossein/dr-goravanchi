/* Admin panel — plain JS, no dependencies (from Charminja). */
(function () {
  'use strict';
  const csrf = document.querySelector('meta[name=csrf-token]')?.content;
  const $ = (s, el = document) => el.querySelector(s);
  const $$ = (s, el = document) => Array.from(el.querySelectorAll(s));

  // side menu on mobile
  $('.menu-btn')?.addEventListener('click', () => $('.side')?.classList.toggle('open'));
  $('.side-bg')?.addEventListener('click', () => $('.side')?.classList.remove('open'));
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') $('.side')?.classList.remove('open'); });

  // confirm before delete
  document.addEventListener('submit', (e) => {
    const msg = e.target.dataset.confirm;
    if (msg && !confirm(msg)) e.preventDefault();
  });

  // ---------- drag-and-drop upload (media page) ----------
  $$('.drop').forEach((drop) => {
    const input = $('input[type=file]', drop.closest('form'));
    drop.addEventListener('click', () => input.click());
    drop.addEventListener('dragover', (e) => { e.preventDefault(); drop.classList.add('over'); });
    drop.addEventListener('dragleave', () => drop.classList.remove('over'));
    drop.addEventListener('drop', (e) => {
      e.preventDefault(); drop.classList.remove('over');
      input.files = e.dataTransfer.files;
      input.form.submit();
    });
    input.addEventListener('change', () => input.files.length && input.form.submit());
  });

  // ---------- URL picker: media library or any pasted address ----------
  const modal = $('#media-modal');
  let active = null;
  let nextUrl = null;

  function preview(picker, url) {
    const prev = $('.prev', picker);
    prev.innerHTML = '';
    if (!url) { prev.textContent = picker.dataset.kind === 'video' ? 'بدون ویدیو' : 'بدون تصویر'; return; }
    const el = document.createElement(/\.mp4(\?|$)/i.test(url) || picker.dataset.kind === 'video' ? 'video' : 'img');
    el.src = url;
    if (el.tagName === 'VIDEO') { el.muted = true; el.preload = 'metadata'; } else { el.alt = ''; }
    prev.appendChild(el);
  }

  function tile(m) {
    const d = document.createElement('div');
    d.className = 'media-item';
    const isVideo = (m.mime || '').startsWith('video/');
    d.innerHTML = (isVideo ? '<video muted preload="metadata"></video>' : '<img loading="lazy" alt="">') + '<button type="button" class="pick" aria-label="انتخاب"></button>';
    const media = $(isVideo ? 'video' : 'img', d);
    media.src = isVideo ? m.url : m.thumb;
    $('.pick', d).addEventListener('click', () => choose(m));
    return d;
  }

  async function load(url, reset) {
    const grid = $('#media-modal-grid');
    if (reset) grid.innerHTML = '';
    const res = await fetch(url, { headers: { Accept: 'application/json' } });
    const json = await res.json();
    json.data.forEach((m) => grid.appendChild(tile(m)));
    nextUrl = json.next;
    $('#media-modal-more').hidden = !nextUrl;
  }

  function choose(m) {
    if (!active) return;
    const input = $('input[type=text]', active);
    input.value = m.url;
    preview(active, m.url);
    modal.close();
  }

  document.addEventListener('click', (e) => {
    const open = e.target.closest('[data-open]');
    if (open && open.closest('[data-url-picker]')) {
      active = open.closest('[data-url-picker]');
      modal.showModal();
      load(modal.dataset.url, true);
      return;
    }
    const clear = e.target.closest('[data-clear]');
    if (clear && clear.closest('[data-url-picker]')) {
      const p = clear.closest('[data-url-picker]');
      $('input[type=text]', p).value = '';
      preview(p, '');
    }
  });

  // a pasted address updates the preview
  document.addEventListener('change', (e) => {
    const p = e.target.closest('[data-url-picker]');
    if (p && e.target.matches('input[type=text]')) preview(p, e.target.value.trim());
  });

  $('#media-modal-more')?.addEventListener('click', () => nextUrl && load(nextUrl, false));
  $('#media-modal-close')?.addEventListener('click', () => modal.close());

  // upload straight from the picker
  $('#media-modal-upload')?.addEventListener('change', async (e) => {
    const fd = new FormData();
    Array.from(e.target.files).forEach((f) => fd.append('files[]', f));
    const res = await fetch(modal.dataset.upload, {
      method: 'POST', body: fd,
      headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
    });
    if (!res.ok) { alert('آپلود انجام نشد. نوع یا حجم فایل را چک کن.'); return; }
    const json = await res.json();
    if (json.data.length === 1) choose(json.data[0]);
    else load(modal.dataset.url, true);
    e.target.value = '';
  });

  // ---------- repeater rows ----------
  $$('[data-repeater]').forEach((rep) => {
    const list = $('[data-rows]', rep);
    const tpl = $(':scope > template', rep);
    const prefix = rep.dataset.repeater || 'items';

    function renumber() {
      $$(':scope > .rep-row', list).forEach((row, i) => {
        $$('[data-name]', row).forEach((inp) => { inp.name = `${prefix}[${i}][${inp.dataset.name}]`; });
      });
    }
    function bind(row) {
      $('[data-del]', row)?.addEventListener('click', () => { row.remove(); renumber(); });
      $('[data-up]', row)?.addEventListener('click', () => {
        if (row.previousElementSibling) list.insertBefore(row, row.previousElementSibling);
        renumber();
      });
      $('[data-down]', row)?.addEventListener('click', () => {
        if (row.nextElementSibling) list.insertBefore(row.nextElementSibling, row);
        renumber();
      });
    }
    $$(':scope > .rep-row', list).forEach(bind);
    $(':scope > div > [data-add]', rep)?.addEventListener('click', () => {
      const row = tpl.content.firstElementChild.cloneNode(true);
      list.appendChild(row); bind(row); renumber();
      $('input, textarea', row)?.focus();
    });
    renumber();
  });
})();
