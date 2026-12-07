<?php
function loadEnv($path)
{
    if (!is_readable($path)) {
        return;
    }
    foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim(ltrim($line, "\xEF\xBB\xBF"));
        if ($line === "" || $line[0] === "#" || strpos($line, "=") === false) {
            continue;
        }
        [$name, $value] = explode("=", $line, 2);
        $name = trim($name);
        $value = trim($value);
        if (strlen($value) >= 2 && ($value[0] === '"' || $value[0] === "'") && substr($value, -1) === $value[0]) {
            $value = substr($value, 1, -1);
        }
        if (getenv($name) === false && !isset($_ENV[$name])) {
            if (function_exists("putenv")) {
                @putenv("$name=$value");
            }
            $_ENV[$name] = $value;
        }
    }
}

function env($name, $default = null)
{
    $value = getenv($name);
    if ($value === false || $value === "") {
        $value = $_ENV[$name] ?? $_SERVER[$name] ?? null;
    }
    return ($value === null || $value === false || $value === "") ? $default : $value;
}

loadEnv(__DIR__ . "/.env");
