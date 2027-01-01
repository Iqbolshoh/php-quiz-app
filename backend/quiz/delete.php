<?php

require __DIR__ . '/../lib.php';

$data = read_post_body();

if (!isset($data['id']) || !valid_id($data['id'])) {
    respond(false, 'ID must be a positive number', [], 422);
}

$id = (int) $data['id'];
$questions = read_list(QUESTIONS_FILE);

foreach ($questions as $key => $existing) {
    if ((int) ($existing['id'] ?? 0) === $id) {
        unset($questions[$key]);
        write_list(QUESTIONS_FILE, $questions);

        respond(true, 'Question deleted successfully');
    }
}

respond(false, 'Question not found', [], 404);
