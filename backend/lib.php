<?php

/**
 * Shared helpers for the JSON API in backend/quiz/.
 */

const QUESTIONS_FILE = __DIR__ . '/data/questions.json';
const RESULTS_FILE = __DIR__ . '/data/quiz_result.json';

header('Content-Type: application/json; charset=utf-8');

/**
 * Send a JSON response and stop.
 */
function respond(bool $success, string $message, array $extra = [], int $status = 200): void
{
    http_response_code($status);
    echo json_encode(['success' => $success, 'message' => $message] + $extra, JSON_UNESCAPED_UNICODE);
    exit;
}

/**
 * Allow only POST requests and return the decoded JSON body.
 */
function read_post_body(): array
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        respond(false, 'Method not allowed', [], 405);
    }

    $data = json_decode(file_get_contents('php://input'), true);

    if (!is_array($data)) {
        respond(false, 'Invalid input data', [], 400);
    }

    return $data;
}

/**
 * Read a JSON list from disk. A missing, empty or broken file counts as an empty list.
 */
function read_list(string $file): array
{
    if (!is_file($file)) {
        return [];
    }

    $list = json_decode((string) file_get_contents($file), true);

    return is_array($list) ? array_values($list) : [];
}

/**
 * Write a JSON list to disk with an exclusive lock.
 */
function write_list(string $file, array $list): void
{
    $json = json_encode(array_values($list), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

    if ($json === false || file_put_contents($file, $json, LOCK_EX) === false) {
        respond(false, 'Could not save the data file', [], 500);
    }
}

/**
 * Check a positive integer id (ids are Date.now() values, so strings of digits are fine too).
 */
function valid_id($id): bool
{
    return (is_int($id) || (is_string($id) && ctype_digit($id))) && (int) $id > 0;
}

/**
 * Validate and normalise a question payload. Stops with an error message on bad input.
 */
function validate_question(array $data): array
{
    if (!isset($data['id'], $data['quiz'], $data['options'], $data['answer'])) {
        respond(false, 'Invalid input data', [], 422);
    }

    if (!valid_id($data['id'])) {
        respond(false, 'ID must be a positive number', [], 422);
    }

    if (!is_string($data['quiz']) || trim($data['quiz']) === '') {
        respond(false, 'Question text cannot be empty', [], 422);
    }

    if (!is_array($data['options'])) {
        respond(false, 'Options must be an array with at least two items', [], 422);
    }

    $options = [];
    foreach ($data['options'] as $option) {
        if (!is_string($option) && !is_int($option) && !is_float($option)) {
            respond(false, 'Every option must be text', [], 422);
        }
        $option = trim((string) $option);
        if ($option !== '') {
            $options[] = $option;
        }
    }

    if (count($options) < 2) {
        respond(false, 'Options must be an array with at least two items', [], 422);
    }

    if (count(array_unique($options)) !== count($options)) {
        respond(false, 'Options must be different from each other', [], 422);
    }

    $answer = is_scalar($data['answer']) ? trim((string) $data['answer']) : '';

    if (!in_array($answer, $options, true)) {
        respond(false, 'The answer must be one of the options', [], 422);
    }

    return [
        'id' => (int) $data['id'],
        'quiz' => trim($data['quiz']),
        'options' => $options,
        'answer' => $answer,
    ];
}
