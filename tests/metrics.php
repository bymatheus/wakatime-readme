<?php

declare(strict_types=1);

use MplusC\WakatimeReadme\SearchEngine;

require ($argv[1] ?? dirname(__DIR__) . '/app/SearchEngine.php');

function check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

function rejects(callable $operation, string $expected): void
{
    try {
        $operation();
    } catch (Throwable $error) {
        check(str_contains($error->getMessage(), $expected), $error->getMessage());
        return;
    }
    throw new RuntimeException("Falha esperada: $expected");
}

$initial = getcwd();
$dir = sys_get_temp_dir() . '/wakatime-' . bin2hex(random_bytes(8));
mkdir($dir);
chdir($dir);

try {
    $generator = new SearchEngine('@exemplo');
    $start = '<!-- wakatime:start -->';
    $end = '<!-- wakatime:end -->';
    $row = ['name' => 'PHP', 'text' => '2 hrs', 'percent' => 100];
    $partial = json_encode(['data' => ['languages' => [$row], 'categories' => []]], JSON_THROW_ON_ERROR);

    $prefix = "# Perfil\n\n$start";
    $suffix = "$end\n\nUm rodapé escrito à mão.\n";
    file_put_contents('README.md', "$prefix\n$suffix");
    $generator->updateFromJson($partial);
    $written = file_get_contents('README.md');
    check(str_starts_with($written, $prefix) && str_ends_with($written, $suffix), 'Texto externo alterado');
    check(str_contains($written, 'PHP') && substr_count($written, '```text') === 2, 'Grupos independentes');
    check(str_contains($written, 'Sem atividade'), 'Grupo vazio');
    touch('README.md', 1000000000);
    $generator->updateFromJson($partial);
    clearstatcache();
    check(filemtime('README.md') === 1000000000, 'Entrada idêntica regravou o arquivo');

    rejects(fn() => $generator->updateFromJson('{'), 'Syntax');
    rejects(fn() => $generator->updateFromJson('{"data":{}}'), 'nenhum grupo');
    rejects(fn() => $generator->updateFromJson('{"data":{"languages":[{}]}}'), 'Métrica inválida');
    check(file_get_contents('README.md') === $written, 'Resposta inválida alterou o README');
    foreach ([$start, "$end\n$start", "$start\n$start\n$end"] as $invalid) {
        file_put_contents('README.md', $invalid);
        rejects(fn() => $generator->updateFromJson($partial), 'marcadores');
        check(file_get_contents('README.md') === $invalid, 'Marcadores inválidos alteraram o README');
    }

    mkdir('markdown');
    file_put_contents('markdown/TOP.md', "Início\n");
    file_put_contents('markdown/BOTTOM.md', "\nRodapé\n");
    unlink('README.md');
    $data = array_fill_keys(['editors', 'languages', 'operating_systems', 'categories'], [$row]);
    $generator->updateFromJson(json_encode(['data' => $data], JSON_THROW_ON_ERROR));
    $legacy = file_get_contents('README.md');
    check(str_starts_with($legacy, "Início\n") && str_ends_with($legacy, "\nRodapé\n"), 'Templates');
    check(substr_count($legacy, '```text') === 4, 'Quatro grupos');
    echo "Geração, idempotência, preservação e compatibilidade verificadas.\n";
} finally {
    foreach (['README.md', 'markdown/TOP.md', 'markdown/BOTTOM.md'] as $path) {
        if (is_file($path)) {
            unlink($path);
        }
    }
    if (is_dir('markdown')) {
        rmdir('markdown');
    }
    chdir($initial);
    rmdir($dir);
}
