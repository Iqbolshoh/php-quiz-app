<?php

require __DIR__ . '/../lib.php';

echo json_encode(read_list(QUESTIONS_FILE), JSON_UNESCAPED_UNICODE);
