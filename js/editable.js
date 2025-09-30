(() => {
  const PAGE_NS = location.pathname.replace(/\/+/g, '/'); 
  const LS_PREFIX = 'bn:edit:';

  // 1) Проставляємо стабільні дата еіди на видимих елементах 
  const selectable = Array.from(document.querySelectorAll('body *')).filter(el => {
    if (!(el.offsetWidth || el.offsetHeight || el.getClientRects().length)) return false; 
    const tag = el.tagName.toLowerCase();
    if (['script','style','link','meta','head','html','body','iframe','svg','path','button','input','textarea','select'].includes(tag)) return false;
    if (el.closest('.sidebar') || el.closest('.hamburger')) return false;
    return true;
  });

  selectable.forEach((el, i) => {
    if (!el.dataset.eid) el.dataset.eid = String(i+1);
  });

  // 2) Відновлення з локалспейса
  const tStartApply = performance.now();
  let appliedCount = 0;

  selectable.forEach(el => {
    const key = LS_PREFIX + PAGE_NS + ':' + el.dataset.eid;
    const saved = localStorage.getItem(key);
    if (saved !== null) {
      try {
        const payload = JSON.parse(saved);
        if (payload.t === 'html') {
          el.innerHTML = payload.v;
          appliedCount++;
        }
      } catch {}
    }
  });
  const tEndApply = performance.now();

  // 3) Інлайн-редактор по кліку
  let editor;
  function openEditor(target){
    const rect = target.getBoundingClientRect();
    const cur = target.innerText.trim();

    if (!editor){
      editor = document.createElement('div');
      editor.style.position = 'fixed';
      editor.style.zIndex = '9999';
      editor.style.background = '#fff';
      editor.style.border = '1px solid #cbd5e1';
      editor.style.borderRadius = '10px';
      editor.style.boxShadow = '0 8px 24px rgba(0,0,0,.12)';
      editor.style.padding = '10px';
      editor.style.width = 'min(520px, 90vw)';
      editor.innerHTML = `
        <div style="font:14px system-ui; margin-bottom:6px; color:#334155">Редагувати вміст</div>
        <textarea rows="4" style="width:100%;font:14px system-ui; padding:8px; border:1px solid #e2e8f0; border-radius:8px;"></textarea>
        <div style="display:flex; gap:8px; margin-top:8px; justify-content:flex-end">
          <button data-act="cancel" style="padding:8px 12px;border:1px solid #e2e8f0;border-radius:8px;background:#f8fafc;cursor:pointer">Скасувати</button>
          <button data-act="save" style="padding:8px 12px;border:1px solid #cbd5ff;border-radius:8px;background:#eef2ff;cursor:pointer;font-weight:600">Зберегти</button>
        </div>
      `;
      document.body.appendChild(editor);
      editor.addEventListener('click', (e)=>{
        const btn = e.target.closest('button');
        if(!btn) return;
        if (btn.dataset.act === 'cancel') closeEditor();
        if (btn.dataset.act === 'save') saveEditor();
      });
    }

    // Позиція біля елемента
    editor.style.left = Math.min(rect.left, window.innerWidth - editor.offsetWidth - 16) + 'px';
    editor.style.top  = Math.max(10, rect.top + window.scrollY - editor.offsetHeight - 10) + 'px';
    const ta = editor.querySelector('textarea');
    ta.value = cur;
    editor.dataset.targetEid = target.dataset.eid;
    editor.style.display = 'block';
    ta.focus();

    function saveEditor(){
      const eid = editor.dataset.targetEid;
      const el = document.querySelector(`[data-eid="${CSS.escape(eid)}"]`);
      if (!el) return;
      const html = ta.value.replace(/\n/g, '<br>'); // дозволимо переносами формувати прості абзаци
      el.innerHTML = html;

      const key = LS_PREFIX + PAGE_NS + ':' + eid;
      localStorage.setItem(key, JSON.stringify({ t:'html', v: html }));
      closeEditor();
    }
    function closeEditor(){
      editor.style.display = 'none';
    }
  }

  document.addEventListener('click', (e)=>{
    // Клік по будь-якому видимому елементу -> редактор
    const target = e.target.closest('[data-eid]');
    if (target) {
      e.preventDefault();
      openEditor(target);
    }
  }, true);

  // 4) Підсумкові часи (сервер + застосування localStorage)
  const serverMs = (typeof window.__serverGenMs === 'number') ? window.__serverGenMs : 0;
  const applyMs  = Math.round(tEndApply - tStartApply);
  const totalMs  = serverMs + applyMs;

  // Вивід у футер, якщо є .badge.y (не ламаємо макет)
  try {
    const badgeY = document.querySelector('.badge.y');
    if (badgeY) {
      const span = document.createElement('span');
      span.style.marginLeft = '8px';
      span.style.fontSize = '12px';
      span.style.opacity = '0.75';
      span.textContent = `• server ${serverMs} ms + storage ${applyMs} ms = ${totalMs} ms`;
      badgeY.appendChild(span);
    } else {
      console.log(`[BookNest] server=${serverMs}ms, storage=${applyMs}ms, total=${totalMs}ms`);
    }
  } catch {}
})();
