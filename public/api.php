<?php
declare(strict_types=1);

/**
 * To-Do List — JSON API
 * Хранение: data/tasks.json (создаётся автоматически)
 */

$dataDir  = dirname(__DIR__) . '/data';
$dataFile = $dataDir . '/tasks.json';

if (!is_dir($dataDir)) {
    mkdir($dataDir, 0775, true);
}
if (!file_exists($dataFile)) {
    file_put_contents($dataFile, json_encode([]), LOCK_EX);
}

header('Content-Type: application/json; charset=utf-8');

function loadTasks(string $file): array
{
    $raw = file_get_contents($file);
    if ($raw === false) {
        return [];
    }
    $tasks = json_decode($raw, true);
    return is_array($tasks) ? $tasks : [];
}

function saveTasks(string $file, array $tasks): void
{
    $handle = fopen($file, 'c');
    if ($handle === false) {
        http_response_code(500);
        echo json_encode(['error' => 'Не удалось открыть файл хранилища']);
        exit;
    }
    if (!flock($handle, LOCK_EX)) {
        fclose($handle);
        http_response_code(500);
        echo json_encode(['error' => 'Хранилище занято, попробуйте ещё раз']);
        exit;
    }
    ftruncate($handle, 0);
    fwrite($handle, json_encode($tasks, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
    fflush($handle);
    flock($handle, LOCK_UN);
    fclose($handle);
}

function send(array $payload, int $code = 200): void
{
    http_response_code($code);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$tasks  = loadTasks($dataFile);

if ($method === 'GET') {
    send(['tasks' => $tasks]);
}

if ($method === 'POST') {
    $input  = json_decode(file_get_contents('php://input') ?: '', true);
    $action = is_array($input) ? ($input['action'] ?? '') : '';

    switch ($action) {
        case 'create':
            $text = trim((string)($input['text'] ?? ''));
            if ($text === '') {
                send(['error' => 'Текст задачи пустой'], 400);
            }
            if (mb_strlen($text) > 300) {
                send(['error' => 'Максимум 300 символов'], 400);
            }
            $task = [
                'id'        => bin2hex(random_bytes(8)),
                'text'      => $text,
                'done'      => false,
                'createdAt' => date('c'),
            ];
            $tasks[] = $task;
            saveTasks($dataFile, $tasks);
            send(['task' => $task], 201);

        case 'toggle':
            $id = (string)($input['id'] ?? '');
            foreach ($tasks as &$task) {
                if ($task['id'] === $id) {
                    $task['done'] = !$task['done'];
                    saveTasks($dataFile, $tasks);
                    send(['task' => $task]);
                }
            }
            unset($task);
            send(['error' => 'Задача не найдена'], 404);

        case 'delete':
            $id      = (string)($input['id'] ?? '');
            $filtered = array_values(array_filter($tasks, fn($t) => $t['id'] !== $id));
            if (count($filtered) === count($tasks)) {
                send(['error' => 'Задача не найдена'], 404);
            }
            saveTasks($dataFile, $filtered);
            send(['ok' => true]);

        default:
            send(['error' => 'Неизвестное действие'], 400);
    }
}

send(['error' => 'Метод не поддерживается'], 405);
