(() => {
  let tasks = window.taskStore ? window.taskStore.all() : (window.casaTarefas || []);
  const taskDialog = document.querySelector('#task-dialog');
  const photoDialog = document.querySelector('#photo-dialog');
  const detail = document.querySelector('#task-detail');
  const statusLabel = s => s === 'Aguardando aprovação' ? 'Aguardando aprovação' : s;
  function syncCards(){
    tasks = window.taskStore ? window.taskStore.all() : tasks;
    const counts=Object.fromEntries(['Pendente','Aguardando aprovação','Concluída','Rejeitada'].map(status=>[status,tasks.filter(task=>task.status===status).length]));
    document.querySelectorAll('.task-card').forEach(card=>{
      const task=tasks.find(item=>item.id===Number(card.dataset.task)); if(!task)return;
      card.dataset.status=task.status; const label=card.querySelector('.status'); label.textContent=task.status; label.className=`status ${task.status==='Concluída'?'done':task.status==='Aguardando aprovação'?'waiting':'pending'}`;
      const bottom=card.querySelector('.task-bottom>span'); bottom.textContent=task.status==='Aguardando aprovação'?'Foto enviada · aguardando revisão':task.status==='Concluída'?'Finalizada com sucesso':task.status==='Rejeitada'?'Ajustes solicitados · envie outra foto':'Toque para ver as instruções';
    });
    document.querySelectorAll('.filter[data-filter]').forEach(button=>{const count=button.querySelector('span');if(count)count.textContent=button.dataset.filter==='Todas'?tasks.length:(counts[button.dataset.filter]||0)});
    const completed=counts['Concluída']||0,total=tasks.length,percent=total?Math.round(completed/total*100):0;
    const completedNode=document.querySelector('.completed-count'),totalNode=document.querySelector('.total-count'),percentNode=document.querySelector('.progress-percent'),track=document.querySelector('.progress-track i'),totalLabel=document.querySelector('.task-total');
    if(completedNode)completedNode.textContent=completed;if(totalNode)totalNode.textContent=total;if(percentNode)percentNode.textContent=`${percent}%`;if(track)track.style.width=`${percent}%`;if(totalLabel)totalLabel.textContent=`${total} tarefas`;
  }
  syncCards(); window.addEventListener('casa-tasks-updated',syncCards);
  document.querySelectorAll('.filter').forEach(button => button.addEventListener('click', () => {
    document.querySelectorAll('.filter').forEach(item => item.classList.toggle('active', item === button));
    let visible = 0;
    document.querySelectorAll('.task-card').forEach(card => {
      const show = button.dataset.filter === 'Todas' || card.dataset.status === button.dataset.filter;
      card.hidden = !show;
      if (show) visible++;
    });
    document.querySelector('.empty-state').hidden = visible !== 0;
  }));
  let activeTask = null;
  function openTask(id) {
    const task = (window.taskStore?window.taskStore.all():tasks).find(item => item.id === Number(id));
    if (!task) return;
    activeTask = task;
    detail.innerHTML = `<div class="dialog-kicker">DETALHES DA TAREFA</div><div class="detail-icon">${task.icone}</div><h2 class="detail-title">${task.titulo}</h2><p class="detail-meta">${task.comodo} · Prazo ${task.prazo} · ${statusLabel(task.status)}</p><p class="detail-description">${task.descricao}</p>${task.status === 'Rejeitada' ? `<p class="detail-description" style="background:#fff5f3;color:#a95750"><b>Orientação do administrador:</b> ${task.motivoRejeicao||'Revise a tarefa e envie outra foto.'}</p>` : ''}<h3 class="detail-heading">Passo a passo</h3><ul class="steps">${task.passos.map(step => `<li>${step}</li>`).join('')}</ul>${task.status === 'Pendente' || task.status === 'Rejeitada' ? '<button class="button primary open-upload">Enviar foto da tarefa</button>' : task.status === 'Aguardando aprovação' ? '<p class="detail-description">Sua foto foi enviada. Aguarde a revisão do administrador.</p>' : '<p class="detail-description">Tarefa concluída. Bom trabalho!</p>'}`;
    taskDialog.showModal();
  }
  document.querySelectorAll('.task-card').forEach(card => {
    card.addEventListener('click', () => openTask(card.dataset.task));
    card.addEventListener('keydown', event => { if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); openTask(card.dataset.task); } });
  });
  document.querySelectorAll('.close').forEach(button => button.addEventListener('click', () => button.closest('dialog').close()));
  taskDialog.addEventListener('click', event => { if (event.target === taskDialog) taskDialog.close(); if (event.target.closest('.open-upload')) { taskDialog.close(); photoDialog.showModal(); } });
  photoDialog.addEventListener('click', event => { if (event.target === photoDialog) photoDialog.close(); });
  const input = document.querySelector('#photo-input');
  const preview = document.querySelector('.photo-preview');
  const send = document.querySelector('.send-photo');
  const demoPhotoButton = document.querySelector('.demo-photo');
  const demoPhoto = 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent('<svg xmlns="http://www.w3.org/2000/svg" width="640" height="480"><rect width="640" height="480" fill="#dce4d7"/><text x="320" y="245" text-anchor="middle" font-family="sans-serif" font-size="28" fill="#526bb4">Foto de comprovação</text></svg>');
  let usingDemoPhoto = false;
  if (location.hostname === 'localhost' || location.hostname === '127.0.0.1') demoPhotoButton.hidden = false;
  demoPhotoButton.addEventListener('click', () => { usingDemoPhoto=true; input.value=''; preview.src=demoPhoto; preview.hidden=false; send.disabled=false; });
  input.addEventListener('change', () => {
    if (!input.files || !input.files[0]) return;
    if (input.files[0].size > 1500000) { input.value=''; const toast=document.createElement('div');toast.className='toast';toast.textContent='Escolha uma foto de até 1,5 MB para esta demonstração.';document.body.append(toast);setTimeout(()=>toast.remove(),3000);return; }
    usingDemoPhoto=false; preview.src = URL.createObjectURL(input.files[0]); preview.hidden = false; send.disabled = false;
  });
  send.addEventListener('click', () => {
    if (!activeTask || (!usingDemoPhoto && !input.files?.[0])) return;
    if (usingDemoPhoto) {
      const updated=window.taskStore?.update(activeTask.id,{status:'Aguardando aprovação',foto:demoPhoto,enviada:new Date().toLocaleString('pt-BR'),motivoRejeicao:''});
      if(updated)activeTask=updated;
      photoDialog.close();preview.hidden=true;send.disabled=true;usingDemoPhoto=false;
      const toast=document.createElement('div');toast.className='toast';toast.textContent='Foto de demonstração enviada para revisão.';document.body.append(toast);setTimeout(()=>toast.remove(),3000);return;
    }
    const reader = new FileReader();
    reader.onload = () => {
      const updated = window.taskStore?.update(activeTask.id, { status: 'Aguardando aprovação', foto: reader.result, enviada: new Date().toLocaleString('pt-BR'), motivoRejeicao: '' });
      if (updated) activeTask = updated;
      photoDialog.close(); input.value = ''; preview.hidden = true; send.disabled = true;
      const toast = document.createElement('div'); toast.className = 'toast'; toast.textContent = 'Foto enviada para a fila de revisão do administrador.'; document.body.append(toast); setTimeout(() => toast.remove(), 3000);
    };
    reader.readAsDataURL(input.files[0]);
  });
})();
