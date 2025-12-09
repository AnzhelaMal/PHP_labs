<?php
header('Content-Type: application/json; charset=utf-8');

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!$data || !isset($data['mode'])) {
    echo json_encode(['success'=>false,'error'=>'bad payload']);
    exit;
}

$mode = $data['mode'];         
$side = $data['side'] ?? '';
$step = (int)($data['step'] ?? 0);
$tClient = $data['tClient'] ?? date('c');


if ($mode === 'direct') {
    $file = __DIR__ . '/events_server.jsonl';

    $lastId = 0;
    if (file_exists($file)) {
        $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines) {
            $last = json_decode(end($lines), true);
            if (isset($last['id'])) $lastId = (int)$last['id'];
        }
    }
    $event = [
        'id'      => $lastId + 1,
        'side'    => $side,
        'step'    => $step,
        'tClient' => $tClient,
        'tServer' => date('c')
    ];
    file_put_contents($file, json_encode($event, JSON_UNESCAPED_UNICODE) . PHP_EOL, FILE_APPEND);
    echo json_encode(['success'=>true,'event'=>$event], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($mode === 'batch' && isset($data['events']) && is_array($data['events'])) {
    $file = __DIR__ . '/events_batch.jsonl';
    $id = 0;
    if (file_exists($file)) {
        $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines) {
            $last = json_decode(end($lines), true);
            if (isset($last['id'])) $id = (int)$last['id'];
        }
    }

    $saved = [];
    foreach ($data['events'] as $ev) {
        $id++;
        $row = [
            'id'      => $id,
            'side'    => $ev['side']   ?? '',
            'step'    => (int)($ev['step'] ?? 0),
            'tClient' => $ev['tClient'] ?? date('c'),
            'tServer' => date('c')
        ];
        $saved[] = $row;
        file_put_contents($file, json_encode($row, JSON_UNESCAPED_UNICODE) . PHP_EOL, FILE_APPEND);
    }

    echo json_encode(['success'=>true,'saved'=>count($saved)], JSON_UNESCAPED_UNICODE);
    exit;
}

echo json_encode(['success'=>false,'error'=>'unknown mode'], JSON_UNESCAPED_UNICODE);
