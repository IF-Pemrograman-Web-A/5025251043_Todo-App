<?php
require_once __DIR__ . "/env.php";

$apiKey = env("TODO_API_KEY");
if ($apiKey === null) {
    throw new RuntimeException("TODO_API_KEY belum diatur di .env.");
}
define("API_KEY", $apiKey);
