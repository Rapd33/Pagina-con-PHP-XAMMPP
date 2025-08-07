<?php
function loadEnv($file)
{
  if (!file_exists($file)) return;

  $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
  foreach ($lines as $line) {
    if (str_starts_with(trim($line), '#')) continue;

    list($key, $value) = explode('=', $line, 2);
    $_ENV[trim($key)] = trim($value);
  }
}

// Carga las variables
loadEnv(__DIR__ . '/.env');