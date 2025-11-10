
<div class="card">
  <h2>Kanban</h2>
  <div style="margin:10px 0;">
    <button class="btn" onclick="createTask()">+ Задача</button>
  </div>
  <div class="kanban">
    <div class="col" data-status="backlog"><strong>Backlog</strong><div class="list" id="col-backlog"></div></div>
    <div class="col" data-status="in_progress"><strong>In Progress</strong><div class="list" id="col-in_progress"></div></div>
    <div class="col" data-status="review"><strong>Review</strong><div class="list" id="col-review"></div></div>
    <div class="col" data-status="done"><strong>Done</strong><div class="list" id="col-done"></div></div>
  </div>
</div>
<script>
let tasks=[];
function render(){
  ['backlog','in_progress','review','done'].forEach(s=>document.getElementById('col-'+s).innerHTML='');
  for(const t of tasks){
    const el=document.createElement('div');
    el.className='task'; el.draggable=true; el.dataset.id=t.id;
    el.innerHTML = '<strong>'+t.title+'</strong><div class="small">'+(t.priority||'')+'</div>';
    el.addEventListener('dragstart',e=>{ e.dataTransfer.setData('text/plain', t.id); });
    document.getElementById('col-'+t.status).appendChild(el);
  }
}
async function load(){ const j=await api('/api/tasks'); tasks=j.data||[]; render(); }
async function createTask(){
  const title=prompt('Название задачи?','Новая задача'); if(!title) return;
  const j=await api('/api/tasks','POST',{title, status:'backlog', priority:'normal'});
  tasks.push(j.data); render();
}
document.querySelectorAll('.col').forEach(col=>{
  col.addEventListener('dragover',e=>e.preventDefault());
  col.addEventListener('drop', async e=>{
    e.preventDefault(); const id=e.dataTransfer.getData('text/plain');
    const newStatus=col.dataset.status;
    const j=await api('/api/tasks/'+id,'PATCH',{status:newStatus});
    const idx=tasks.findIndex(x=>x.id===id); if(idx>=0){ tasks[idx]=j.data; render(); }
  });
});
load();
</script>
