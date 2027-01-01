<?php

require __DIR__ . '/../lib.php';

$question = validate_question(read_post_body());
$questions = read_list(QUESTIONS_FILE);

foreach ($questions as $existing) {
    if ((int) ($existing['id'] ?? 0) === $question['id']) {
        respond(false, 'A question with this ID already exists', [], 409);
    }
}

$questions[] = $question;
write_list(QUESTIONS_FILE, $questions);

respond(true, 'Question added successfully', ['data' => $question]);
