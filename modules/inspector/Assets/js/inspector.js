// Inspector main: toggling, tabs, panel orchestration
(function(){
  function qs(sel, ctx=document) { return ctx.querySelector(sel); }
  function qsa(sel, ctx=document) { return Array.from((ctx||document).querySelectorAll(sel)); }

  // Create a global stub API immediately so callers can use it before DOM ready
  if (!window.AIStudioInspector) {
    window.AIStudioInspector = {
      _queue: [],
      _isEnabled: false,
      enable: function(){ this._queue.push(['enable', Array.from(arguments)]); },
      disable: function(){ this._queue.push(['disable', Array.from(arguments)]); },
      collectForAI: function(){ return null; },
      getSelected: function(){ return null; },
      get isEnabled(){ return !!this._isEnabled; }
    };
  }

  function initInspector(){
    const root = qs('#inspector-root');
    if (!root) return false;

    const toggle = qs('#inspector-toggle', root);
    const panel = qs('#inspector-panel', root);
    const tabs = qsa('.inspector-tabs button', root);
    const panels = qsa('.panel', root);

    function setPanel(name){
      panels.forEach(p=>p.classList.toggle('is-active', p.dataset.panel===name));
      tabs.forEach(t=>t.classList.toggle('is-active', t.dataset.tab===name));
    }

    tabs.forEach(t=>t.addEventListener('click', ()=> setPanel(t.dataset.tab)));
    // internal state
    let overlay = null, tooltip = null, selectedEl = null;
    let selecting = false;

    function createOverlay(){
      if (!overlay) {
        overlay = document.createElement('div'); overlay.className='inspector-overlay';
        document.body.appendChild(overlay);
      }
      if (!tooltip) {
        tooltip = document.createElement('div'); tooltip.className='inspector-tooltip';
        document.body.appendChild(tooltip);
      }
    }

    function removeOverlay(){
      if (overlay && overlay.parentElement) overlay.parentElement.removeChild(overlay);
      overlay = null;
      if (tooltip && tooltip.parentElement) tooltip.parentElement.removeChild(tooltip);
      tooltip = null;
    }

    function updateOverlayFor(el){
      if(!el || !overlay) return;
      const r = el.getBoundingClientRect();
      overlay.style.left = (r.left + window.scrollX) + 'px';
      overlay.style.top = (r.top + window.scrollY) + 'px';
      overlay.style.width = Math.max(2, r.width) + 'px';
      overlay.style.height = Math.max(2, r.height) + 'px';
      tooltip.textContent = el.tagName.toLowerCase() + (el.id? ('#'+el.id):'') + (el.className? (' .'+el.className.split(' ').join('.')):'') + ' — ' + Math.round(r.width) + '×' + Math.round(r.height);
      tooltip.style.left = (r.left + window.scrollX) + 'px';
      tooltip.style.top = (r.top + window.scrollY - 26) + 'px';
    }

    function onHover(e){ if(!overlay) createOverlay(); updateOverlayFor(e.target); }
    function onClick(e){ try{ e.preventDefault(); e.stopPropagation(); }catch(_){ } selectedEl = e.target; renderSelection(selectedEl); }

    function initSelection(){
      if (selecting) return;
      document.addEventListener('mouseover', onHover, true);
      document.addEventListener('click', onClick, true);
      createOverlay();
      selecting = true;
    }

    function teardownSelection(){
      if (!selecting && !overlay && !tooltip) return;
      document.removeEventListener('mouseover', onHover, true);
      document.removeEventListener('click', onClick, true);
      try { document.removeEventListener('mouseover', onHover, true); } catch(_){}
      try { document.removeEventListener('click', onClick, true); } catch(_){}
      selectedEl = null;
      selecting = false;
      removeOverlay();
    }

    function renderSelection(el){
      if(!el) return;
      const info = qs('[data-panel="info"]', root);
      const htmlPanel = qs('[data-panel="html"]', root);
      const cssPanel = qs('[data-panel="css"]', root);
      const computedPanel = qs('[data-panel="computed"]', root);
      const attrsPanel = qs('[data-panel="attrs"]', root);
      const eventsPanel = qs('[data-panel="events"]', root);
      const parentsPanel = qs('[data-panel="parents"]', root);
      const childrenPanel = qs('[data-panel="children"]', root);

      info.innerHTML = '<strong>'+el.tagName.toLowerCase()+'</strong> ' + (el.id?('#'+el.id):'') + ' <em>'+ (el.className || '') +'</em>';
      htmlPanel.textContent = el.outerHTML;
      cssPanel.textContent = el.getAttribute('style') || '';
      const cs = window.getComputedStyle(el);
      let comp = {};
      ['width','height','margin','padding','zIndex','position','top','left','display'].forEach(k=> comp[k]=cs.getPropertyValue(k));
      computedPanel.textContent = JSON.stringify(comp, null, 2);
      let attrs = {};
      for(let a of el.attributes){ attrs[a.name]=a.value; }
      attrsPanel.textContent = JSON.stringify(attrs, null, 2);
      let evs = {};
      for(let a of el.attributes){ if(a.name.startsWith('on')) evs[a.name]=a.value; }
      eventsPanel.textContent = JSON.stringify(evs, null, 2);
      let p = el.parentElement; let chain = [];
      while(p){ chain.push(p.tagName.toLowerCase() + (p.id?('#'+p.id):'')); p=p.parentElement; }
      parentsPanel.textContent = chain.join(' > ');
      childrenPanel.textContent = Array.from(el.children).map(c=>c.tagName.toLowerCase()+(c.id?('#'+c.id):'')).join(', ');

      setPanel('info');
      updateOverlayFor(el);
    }

    // build the real API and replace the stub
    (function exposeAPI(){
      let isEnabled = false;
      const api = {
        enable: function(){ if (isEnabled) return; panel.setAttribute('aria-hidden','false'); initSelection(); isEnabled = true; },
        disable: function(){ if (!isEnabled) return; panel.setAttribute('aria-hidden','true'); teardownSelection(); isEnabled = false; },
        getSelected: function(){ return selectedEl; },
        collectForAI: function(){
          if(!selectedEl) return null;
          const el = selectedEl;
          const rect = el.getBoundingClientRect();
          const computed = window.getComputedStyle(el);
          const styles = {};
          ['width','height','margin','padding','z-index','position','top','left','display','background-color','color','font-size'].forEach(k=>{
            try{ styles[k] = computed.getPropertyValue(k); }catch(e){ styles[k]=null; }
          });
          const attrs = Array.from(el.attributes).reduce((acc,a)=>{acc[a.name]=a.value;return acc;},{});
          return {
            tag: el.tagName.toLowerCase(),
            id: el.id || null,
            classes: el.className ? el.className.split(/\s+/).filter(Boolean) : [],
            text: el.textContent ? el.textContent.trim() : '',
            attributes: attrs,
            styles: styles,
            dimensions: { width: Math.round(rect.width), height: Math.round(rect.height) },
            position: { top: Math.round(rect.top + window.scrollY), left: Math.round(rect.left + window.scrollX) }
          };
        },
        get isEnabled(){ return isEnabled; }
      };

      // replay queued calls from stub
      try{
        const stub = window.AIStudioInspector || { _queue: [] };
        if (Array.isArray(stub._queue)){
          stub._queue.forEach(item=>{
            const name = item[0];
            const args = item[1] || [];
            if (typeof api[name] === 'function') api[name].apply(api, args);
          });
        }
      }catch(e){ /* defensive */ }

      // replace global API with real one
      window.AIStudioInspector = api;
    })();

    // wire the toggle button to keep UI in sync
    toggle.addEventListener('click', ()=>{
      const hidden = panel.getAttribute('aria-hidden')==='true';
      if (hidden) window.AIStudioInspector.enable(); else window.AIStudioInspector.disable();
    });

    return true;
  }

  if (!initInspector()){ document.addEventListener('DOMContentLoaded', function(){ initInspector(); }, {once:true}); }

})();
