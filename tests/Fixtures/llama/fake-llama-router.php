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

http_response_code(404);
echo json_encode(['error' => 'Unexpected endpoint']);
