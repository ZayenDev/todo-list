<!DOCTYPE html>
<html lang="ru" data-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Список задач</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>
<main class="app">
  <header class="app__header">
    <div class="app__header-row">
      <h1 class="app__title">Список задач</h1>
      <button class="theme-toggle" id="themeToggle" type="button" aria-label="Переключить тему">
        <span class="theme-toggle__icon theme-toggle__icon--sun" aria-hidden="true">☀</span>
        <span class="theme-toggle__icon theme-toggle__icon--moon" aria-hidden="true">☾</span>
        <span class="theme-toggle__thumb" aria-hidden="true"></span>
      </button>
    </div>
    <p class="app__subtitle" id="counter">Загрузка…</p>
  </header>

  <form class="add-form" id="addForm" autocomplete="off">
    <input
      class="add-form__input"
      type="text"
      id="taskInput"
      maxlength="300"
      placeholder="Что нужно сделать?"
      aria-label="Новая задача"
      required>
    <button class="add-form__btn" type="submit" aria-label="Добавить задачу">Добавить</button>
  </form>

  <p class="error" id="error" role="alert" hidden></p>

  <ul class="tasks" id="taskList" aria-live="polite"></ul>

  <template id="taskTemplate">
    <li class="task">
      <label class="task__label">
        <input class="task__checkbox" type="checkbox">
        <span class="task__box" aria-hidden="true"></span>
        <span class="task__text"></span>
      </label>
      <button class="task__delete" type="button" aria-label="Удалить задачу">✕</button>
    </li>
  </template>

  <div class="empty" id="empty" hidden>
    <p class="empty__icon" aria-hidden="true">✓</p>
    <p>Задач пока нет — добавьте первую!</p>
  </div>
</main>
<script src="app.js"></script>
</body>
</html>
