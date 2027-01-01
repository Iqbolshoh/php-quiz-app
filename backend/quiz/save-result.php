<?php

require __DIR__ . '/../lib.php';

$data = read_post_body();

foreach (['score', 'total', 'time'] as $field) {
    // 0 is a valid score and a valid time, so check the type, not empty().
    if (!isset($data[$field]) || !is_int($data[$field]) || $data[$field] < 0) {
        respond(false, ucfirst($field) . ' must be a non-negative whole number', [], 422);
    }
}

$score = $data['score'];
$total = $data['total'];
$time = $data['time'];

if ($total === 0) {
    respond(false, 'Total must be a positive number', [], 422);
}

if ($score > $total) {
    respond(false, 'Score cannot be greater than the total', [], 422);
}

$result = [
    'score' => $score,
    'total' => $total,
    // Worked out here so it always matches score and total.
    'percentage' => (int) round($score / $total * 100),
    'time' => $time,
    'timestamp' => date('Y-m-d H:i:s'),
];

$results = read_list(RESULTS_FILE);
$results[] = $result;
write_list(RESULTS_FILE, $results);

respond(true, 'Quiz result saved successfully', ['result' => $result]);
