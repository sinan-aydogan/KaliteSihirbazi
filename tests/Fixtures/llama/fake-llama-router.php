<?php

// Router script of the fake llama-server (see fake-llama-server).
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
header('Content-Type: application/json');

if ($path === '/health') {
    echo json_encode(['status' => 'ok']);

    return;
}

if ($path === '/v1/chat/completions') {
    $request = json_decode(file_get_contents('php://input'), true) ?: [];
    echo json_encode([
        'id' => 'chatcmpl-fake',
        'object' => 'chat.completion',
        'created' => time(),
        'model' => $request['model'] ?? getenv('FAKE_LLAMA_MODEL'),
        'choices' => [['index' => 0, 'message' => ['role' => 'assistant', 'content' => 'Sahte motor ('.getenv('FAKE_LLAMA_MODEL').') yanıtı.'], 'finish_reason' => 'stop']],
        'usage' => ['prompt_tokens' => 5, 'completion_tokens' => 7, 'total_tokens' => 12],
    ]);

    return;
}

if ($path === '/v1/embeddings') {
    $request = json_decode(file_get_contents('php://input'), true) ?: [];
    $inputs = (array) ($request['input'] ?? []);
    echo json_encode([
        'object' => 'list',
        'model' => $request['model'] ?? getenv('FAKE_LLAMA_MODEL'),
        'data' => array_map(fn ($text, $index) => ['object' => 'embedding', 'index' => $index, 'embedding' => [(float) strlen((string) $text), 1.0, 0.0]], $inputs, array_keys($inputs)),
        'usage' => ['prompt_tokens' => 3, 'total_tokens' => 3],
    ]);

    return;
}

http_response_code(404);
echo json_encode(['error' => 'Unexpected endpoint']);
