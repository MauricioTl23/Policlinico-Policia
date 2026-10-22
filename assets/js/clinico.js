(() => {
  'use strict';
  const toggle = document.querySelector('.nav-toggle');
  const sidebar = document.querySelector('.app-sidebar');
  const scrim = document.querySelector('[data-close-nav]');
  const close = document.querySelector('.sidebar-close');
  const setNav = (open) => {
    document.body.classList.toggle('nav-open', open);
    if (toggle) { toggle.setAttribute('aria-expanded', String(open)); toggle.setAttribute('aria-label', open ? 'Cerrar menú' : 'Abrir menú'); }
    if (window.innerWidth <= 1024 && sidebar) sidebar.inert = !open;
    if(open && close) close.focus();
  };
  if (toggle) toggle.addEventListener('click', () => setNav(!document.body.classList.contains('nav-open')));
  if (scrim) scrim.addEventListener('click', () => setNav(false));
  if(close)close.addEventListener('click',()=>{setNav(false);toggle.focus();});
  document.addEventListener('submit',event=>{const form=event.target.closest&&event.target.closest('form[data-confirmar]');if(form&&!window.confirm(form.dataset.confirmar))event.preventDefault();});
  document.querySelectorAll('[data-dismiss-feedback]').forEach(button=>button.addEventListener('click',()=>button.closest('.feedback-message').remove()));
  document.addEventListener('keydown', e => { if (e.key === 'Escape' && document.body.classList.contains('nav-open')) { setNav(false); toggle.focus(); } });
  if (sidebar) sidebar.addEventListener('keydown', e => {
    if (e.key !== 'Tab' || window.innerWidth > 1024 || !document.body.classList.contains('nav-open')) return;
    const items = [...sidebar.querySelectorAll('a[href], summary, button')].filter(x => x.getClientRects().length);
    const first = items[0], last = items[items.length - 1];
    if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
    else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
  });
  window.addEventListener('resize', () => { if (window.innerWidth > 1024) { if(sidebar) sidebar.inert=false; setNav(false); } else if(sidebar) sidebar.inert=!document.body.classList.contains('nav-open'); });
  setNav(false);
  document.querySelectorAll('.modal').forEach(modal=>{
    const title=modal.querySelector('.modal-title');
    if(title&&modal.id){title.id=modal.id+'-title';modal.setAttribute('aria-labelledby',title.id);}
  });
  document.querySelectorAll('a[data-toggle="modal"]:not([href])').forEach(button=>{
    button.setAttribute('role','button');button.tabIndex=0;
    button.addEventListener('keydown',event=>{if(event.key==='Enter'||event.key===' '){event.preventDefault();button.click();}});
  });

  // Keep the full directory as the starting point; today's visits are a separate view.
  const directory = document.querySelector('.directory-card');
  const daily = document.querySelector('.workspace-content > .card');
  if (directory && daily && directory !== daily) {
    const tabs=document.createElement('div');tabs.className='patient-tabs';tabs.setAttribute('role','tablist');tabs.setAttribute('aria-label','Vistas de pacientes');
    daily.id='today-visits';directory.setAttribute('role','tabpanel');daily.setAttribute('role','tabpanel');
    const count=daily.querySelectorAll('tbody tr').length;
    const names=['Directorio de pacientes','Atenciones de hoy'];
    const panels=[directory,daily];
    const buttons=panels.map((panel,index)=>{
      const button=document.createElement('button');button.type='button';button.id='patient-tab-'+index;button.setAttribute('role','tab');button.setAttribute('aria-controls',panel.id);panel.setAttribute('aria-labelledby',button.id);
      button.innerHTML='<i class="fas fa-'+(index?'stethoscope':'address-book')+'" aria-hidden="true"></i>'+names[index]+(index?'<span class="tab-count">'+count+'</span>':'');
      button.addEventListener('click',()=>select(index));tabs.append(button);return button;
    });
    const select=index=>{panels.forEach((panel,i)=>{panel.hidden=i!==index;buttons[i].setAttribute('aria-selected',String(i===index));buttons[i].tabIndex=i===index?0:-1;});if(window.jQuery&&jQuery.fn.DataTable){jQuery(panels[index]).find('table.dataTable').each(function(){jQuery(this).DataTable().columns.adjust();});}};
    tabs.addEventListener('keydown',e=>{if(['ArrowLeft','ArrowRight','Home','End'].includes(e.key)){e.preventDefault();const index=e.key==='Home'?0:e.key==='End'?1:buttons.indexOf(document.activeElement)===0?1:0;select(index);buttons[index].focus();}});
    const jump=document.querySelector('.list-jump');if(jump)jump.replaceWith(tabs);else directory.before(tabs);
    select(0);
  }

  // Associate existing clinical fields with their visible labels.
  document.querySelectorAll('form .form-group').forEach(group => {
    const label = group.querySelector('label');
    const input = group.querySelector('input:not([type="hidden"]), select, textarea');
    if (label && input && input.id && !label.getAttribute('for')) label.htmlFor = input.id;
    if (label && input && input.required) label.classList.add('field-required');
  });
  // Wrap large clinical tables so they scroll within the page on small screens.
  document.querySelectorAll('.workspace-content table').forEach(table => {
    if (!table.closest('.table-scroll')) { const wrap=document.createElement('div');wrap.className='table-scroll';table.before(wrap);wrap.append(table); }
  });
  if (!window.jQuery || !jQuery.fn.DataTable) return;
  const language = {sProcessing:'Cargando…',sLengthMenu:'Mostrar _MENU_',sZeroRecords:'No encontramos coincidencias. Prueba con otro nombre o CI.',sEmptyTable:'No hay registros para mostrar.',sInfo:'_START_–_END_ de _TOTAL_ registros',sInfoEmpty:'Sin registros',sInfoFiltered:'(de _MAX_ en total)',sSearch:'Buscar:',sSearchPlaceholder:'Nombre, CI o historial…',sLoadingRecords:'Cargando registros…',oPaginate:{sFirst:'Primera',sLast:'Última',sNext:'Siguiente',sPrevious:'Anterior'},oAria:{sSortAscending:': ordenar de menor a mayor',sSortDescending:': ordenar de mayor a menor'}};
  const baseUrl=(document.querySelector('meta[name="poli-base-url"]')||{}).content||'/';
  const iniciar=(table,id)=>{
    if (!table || jQuery.fn.DataTable.isDataTable(table)) return;
    const servidor=table.dataset.tabla;
    const opciones={language:id==='tabla-usuarios'?{...language,sSearchPlaceholder:'Nombre, CI, correo o rol…'}:language,pageLength:10,lengthMenu:[10,25,50],autoWidth:false,order:[],dom:'<"table-toolbar"lf>r<"table-data-scroll"t><"table-bottom"ip>'};
    if (servidor) {
      // Listas grandes: el servidor busca, ordena y pagina; el navegador solo recibe la página visible.
      Object.assign(opciones,{serverSide:true,processing:true,searchDelay:350,deferRender:true,
        ajax:{url:baseUrl+'Paciente/tabla/'+encodeURIComponent(servidor),type:'POST'},
        columnDefs:[{orderable:false,targets:-1}]});
    }
    const dt=jQuery(table).DataTable(opciones);
    const scroller=table.closest('.table-data-scroll');
    if(scroller){scroller.tabIndex=0;scroller.setAttribute('role','region');scroller.setAttribute('aria-label',(id==='tabla-usuarios'?'Tabla de usuarios':'Tabla de pacientes')+'; desplázate horizontalmente para ver todas las columnas');}
    const search=document.querySelector('#'+id+'_filter input');
    if (search) { search.setAttribute('aria-label','Buscar en '+(table.closest('.card')?.querySelector('.card-title')?.textContent.trim() || 'la tabla')); }
    jQuery(table).closest('.card').find('[data-clear-search]').on('click',()=>dt.search('').draw());
  };
  jQuery(() => {
    ['example','example2','example3','example4','tabla-usuarios'].forEach(id => {
      const table=document.getElementById(id);
      // Las listas dentro de una ventana se cargan al abrirla, no al entrar a la página.
      if (table && table.dataset.tabla && table.closest('.modal')) return;
      iniciar(table,id);
    });
    jQuery('.modal').on('shown.bs.modal',function(){
      jQuery(this).find('table[data-tabla]').each(function(){iniciar(this,this.id);});
      jQuery(this).find('table.dataTable').each(function(){jQuery(this).DataTable().columns.adjust();});
      const field=this.querySelector('input:not([type="hidden"]),select,textarea');if(field)field.focus();
    });
  });
})();
