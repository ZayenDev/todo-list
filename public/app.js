"use strict";

const API = "api.php";

const form = document.getElementById("addForm");
const input = document.getElementById("taskInput");
const list = document.getElementById("taskList");
const template = document.getElementById("taskTemplate");
const empty = document.getElementById("empty");
const counter = document.getElementById("counter");
const error = document.getElementById("error");
const themeToggle = document.getElementById("themeToggle");

let tasks = [];

/* Переключение темы: тёмная по умолчанию, выбор сохраняется */
const THEME_KEY = "todo-theme";
const savedTheme = localStorage.getItem(THEME_KEY) || "dark";
document.documentElement.dataset.theme = savedTheme;
themeToggle.setAttribute("aria-label", savedTheme === "dark" ? "Включить светлую тему" : "Включить тёмную тему");

themeToggle.addEventListener("click", () => {
  const next = document.documentElement.dataset.theme === "dark" ? "light" : "dark";
  document.documentElement.dataset.theme = next;
  localStorage.setItem(THEME_KEY, next);
  themeToggle.setAttribute("aria-label", next === "dark" ? "Включить светлую тему" : "Включить тёмную тему");
});

async function api(method, body) {
  const res = await fetch(API, {
    method,
    headers: { "Content-Type": "application/json" },
    body: body ? JSON.stringify(body) : undefined,
  });
  if (!res.ok) {
    let msg = "Ошибка сервера (" + res.status + ")";
    try {
      const data = await res.json();
      if (data.error) msg = data.error;
    } catch (_) { /* игнорируем невалидный JSON */ }
    throw new Error(msg);
  }
  return res.json();
}

function showError(msg) {
  error.textContent = msg;
  error.hidden = false;
  clearTimeout(showError._t);
  showError._t = setTimeout(() => (error.hidden = true), 4000);
}

function render() {
  list.innerHTML = "";
  const active = tasks.filter((t) => !t.done).length;
  const done = tasks.length - active;
  counter.textContent = done > 0
    ? `Всего: ${tasks.length} · Выполнено: ${done} · Осталось: ${active}`
    : tasks.length > 0
      ? `Всего: ${tasks.length} · Ничего не выполнено`
      : "Задач нет";

  empty.hidden = tasks.length > 0;

  for (const task of tasks) {
    const node = template.content.firstElementChild.cloneNode(true);
    const checkbox = node.querySelector(".task__checkbox");
    const text = node.querySelector(".task__text");
    const del = node.querySelector(".task__delete");

    checkbox.checked = task.done;
    text.textContent = task.text;
    if (task.done) node.classList.add("task--done");

    checkbox.addEventListener("change", () => toggleTask(task.id));
    del.addEventListener("click", () => removeTask(task.id));

    list.appendChild(node);
  }
}

async function load() {
  try {
    const data = await api("GET");
    tasks = data.tasks || [];
    render();
  } catch (e) {
    showError("Не удалось загрузить задачи: " + e.message);
    tasks = [];
    render();
  }
}

async function addTask(text) {
  try {
    const data = await api("POST", { action: "create", text });
    tasks.push(data.task);
    render();
  } catch (e) {
    showError("Не удалось добавить задачу: " + e.message);
  }
}

async function toggleTask(id) {
  try {
    const data = await api("POST", { action: "toggle", id });
    const task = tasks.find((t) => t.id === id);
    if (task) task.done = data.task.done;
    render();
  } catch (e) {
    showError("Не удалось обновить задачу: " + e.message);
    load();
  }
}

async function removeTask(id) {
  try {
    await api("POST", { action: "delete", id });
    tasks = tasks.filter((t) => t.id !== id);
    render();
  } catch (e) {
    showError("Не удалось удалить задачу: " + e.message);
    load();
  }
}

form.addEventListener("submit", (event) => {
  event.preventDefault();
  const text = input.value.trim();
  if (!text) return;
  input.value = "";
  addTask(text);
});

load();
