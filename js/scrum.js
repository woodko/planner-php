document.addEventListener('DOMContentLoaded', () => {
  const columns = document.querySelectorAll('.scrum-column');

  // DRAG & INLINE
  const makeDraggable = (task) => {
    task.setAttribute('draggable', true);
    task.addEventListener('dragstart', e => {
      e.dataTransfer.setData('text/plain', task.dataset.id);
    });

    const titleEl = task.querySelector('.task-title');
    titleEl.addEventListener('dblclick', () => {
      const old = titleEl.textContent.trim();
      const input = document.createElement('input');
      input.value = old;
      input.classList.add('form-control');
      titleEl.replaceWith(input);
      input.focus();

      input.addEventListener('blur', () => {
        const val = input.value.trim();
        input.replaceWith(titleEl);
        titleEl.textContent = old;
        if (val && val !== old) {
          fetch('update_title.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({
              task_id: task.dataset.id,
              title: val
            })
          })
          .then(r => r.json())
          .then(json => {
            if (json.success) titleEl.textContent = val;
            else alert(json.error || 'Ошибка обновления');
          })
          .catch(() => alert('Ошибка сети'));
        }
      });
    });
  };

  document.querySelectorAll('.task').forEach(makeDraggable);

  // DROP
  columns.forEach(col => {
    col.addEventListener('dragover', e => {
      e.preventDefault();
      col.classList.add('drag-over');
    });
    col.addEventListener('dragleave', () => col.classList.remove('drag-over'));
    col.addEventListener('drop', e => {
      e.preventDefault();
      col.classList.remove('drag-over');
      const id = e.dataTransfer.getData('text/plain');
      const task = document.querySelector(`.task[data-id="${id}"]`);
      if (!task) return;
      col.querySelector('.tasks').appendChild(task);

      fetch('update_status.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({
          task_id: id,
          status: col.dataset.status
        })
      })
      .then(r => r.json())
      .then(json => {
        if (!json.success) alert(json.error || 'Ошибка статуса');
      })
      .catch(() => alert('Ошибка сети'));
    });
  });

  // ДОБАВЛЕНИЕ
  const form = document.querySelector('#add-task-form');
  if (form) {
    form.addEventListener('submit', e => {
      e.preventDefault();
      const title = form.querySelector('[name=title]').value.trim();
      const start_date = form.querySelector('[name=start_date]').value;
      const due_date = form.querySelector('[name=due_date]').value;

      if (!title) return alert('Введите название задачи');

      fetch('add_board.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ title, start_date, due_date })
      })
      .then(r => r.json())
      .then(json => {
        if (json.success) {
          const task = document.createElement('div');
          task.className = 'task';
          task.dataset.id = json.id;
          task.innerHTML = `
            <div class="task-title" contenteditable="true">${title}</div>
            <div class="task-actions">
              <a href="delete.php?id=${json.id}" onclick="return confirm('Удалить задачу?');">
                <i class="fa-solid fa-trash"></i>
              </a>
            </div>
          `;
          makeDraggable(task);
          document.querySelector('.scrum-column[data-status="todo"] .tasks').prepend(task);
          form.reset();
        } else {
          alert(json.error || 'Ошибка создания');
        }
      })
      .catch(() => alert('Ошибка сети'));
    });
  }
});
