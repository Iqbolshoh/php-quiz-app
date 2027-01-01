<?php

require __DIR__ . '/../lib.php';

$question = validate_question(read_post_body());
$questions = read_list(QUESTIONS_FILE);

foreach ($questions as $key => $existing) {
    if ((int) ($existing['id'] ?? 0) === $question['id']) {
        $questions[$key] = $question;
        write_list(QUESTIONS_FILE, $questions);

        respond(true, 'Question updated successfully', ['data' => $question]);
    }
}

respond(false, 'Question not found', [], 404);
