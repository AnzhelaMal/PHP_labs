<?php
// accordion_api.php
header('Content-Type: application/json; charset=utf-8');

$file = __DIR__ . '/accordion_data.json';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (!file_exists($file)) {
        echo json_encode([
            'title' => 'Мій Accordion',
            'items' => []
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $data = json_decode(file_get_contents($file), true);
    if (!is_array($data)) {
        $data = ['title' => 'Мій Accordion', 'items' => []];
    }
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);

    if (!is_array($input) || !isset($input['items']) || !is_array($input['items'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Bad format']);
        exit;
    }

    $title = trim($input['title'] ?? 'Мій Accordion');
    $items = [];

    foreach ($input['items'] as $item) {
        $items[] = [
            'header' => mb_substr(trim($item['header'] ?? ''), 0, 200),
            'body'   => mb_substr(trim($item['body'] ?? ''), 0, 2000),
        ];
    }

    $data = ['title' => $title, 'items' => $items];
    file_put_contents($file, json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

    echo json_encode(['status' => 'ok']);
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Method not allowed']);
