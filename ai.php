<?php
    header('Content-Type: application/json');
    $prompt = isset($_POST['prompt']) ? $_POST['prompt'] : '';

    $data = [
        'ok' => true,
        'message' => '',
        'ai_response' => ''
    ];

    if (empty($prompt)) {
        $data['ok'] = false;
        $data['message'] = 'Prompt is empty';
        echo json_encode($data);
        exit();
    }

    require __DIR__ . '/vendor/autoload.php';
    include_once 'gemini.php';

    $dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
    $dotenv->load();

    $gemini_key = $_ENV['GEMINI_API_KEY'];
    $model = 'gemini-2.5-flash';

    $AI = new gemini($model, $gemini_key);

    $response = $AI->chat($prompt);

    $data['message'] = 'Successfully';
    $data['ai_response'] = $response;
    echo json_encode($data);
?>