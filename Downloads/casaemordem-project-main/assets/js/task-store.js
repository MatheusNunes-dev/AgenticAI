// Armazenamento temporário compartilhado entre as duas telas do protótipo.
// Substituir por repositório/API do projeto quando o backend e o login estiverem prontos.
(() => {
  const key = 'casaemordem.demo.tasks.v1';
  const initial = window.casaTarefas || [];
  function read() {
    try { const stored = localStorage.getItem(key); return stored ? JSON.parse(stored) : initial; }
    catch (_) { return initial; }
  }
  function write(tasks) { localStorage.setItem(key, JSON.stringify(tasks)); window.dispatchEvent(new CustomEvent('casa-tasks-updated')); }
  if (!localStorage.getItem(key)) write(initial);
  window.taskStore = {
    all: read,
    update(id, patch) { const tasks=read().map(task=>task.id===Number(id)?{...task,...patch}:task); write(tasks); return tasks.find(task=>task.id===Number(id)); },
    reset() { write(initial); }
  };
})();
