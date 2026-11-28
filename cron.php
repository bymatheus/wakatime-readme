<?php

declare(strict_types=1);

use MplusC\WakatimeReadme\SearchEngine;

require __DIR__ . '/app/SearchEngine.php';

try {
    $username = getenv('WAKATIME_USERNAME') ?: getenv('GITHUB_REPOSITORY_OWNER') ?: '';
    (new SearchEngine($username))->process();
} catch (Throwable $error) {
    fwrite(STDERR, $error->getMessage() . PHP_EOL);
    exit(1);
}
