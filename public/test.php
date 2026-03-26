<?php

echo json_encode([
    'status' => 'ok',
    'message' => 'Server is running',
    'php_version' => phpversion()
]);
