<?php

declare(strict_types=1);

namespace MplusC\WakatimeReadme;

use RuntimeException;
use UnexpectedValueException;

class SearchEngine
{
    private const SECTIONS = [
        'editors' => '💡 Editores',
        'languages' => '💬 Linguagens',
        'operating_systems' => '💻 Sistemas operacionais',
        'categories' => '📦 Categorias',
    ];

    private const START = '<!-- wakatime:start -->';
    private const END = '<!-- wakatime:end -->';

    public function __construct(
        private string $username,
        private string $range = 'last_7_days',
        private string $baseUrl = 'https://wakatime.com/api/v1/users'
    ) {}

    public function process(): void
    {
        $user = ltrim(trim($this->username), '@');
        if ($user === '') {
            throw new RuntimeException('Configure WAKATIME_USERNAME com seu usuário do WakaTime.');
        }
        $url = rtrim($this->baseUrl, '/') . '/@' . rawurlencode($user) . '/stats/' . rawurlencode($this->range);
        $request = curl_init($url);
        curl_setopt_array($request, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => 20,
            CURLOPT_HTTPHEADER => ['Accept: application/json'],
            CURLOPT_USERAGENT => 'wakatime-readme',
        ]);
        $json = curl_exec($request);
        if ($json === false) {
            throw new RuntimeException('Falha ao consultar o WakaTime: ' . curl_error($request));
        }
        $status = curl_getinfo($request, CURLINFO_RESPONSE_CODE);
        if ($status !== 200) {
            throw new RuntimeException("WakaTime retornou HTTP $status. Confira o usuário e a visibilidade das estatísticas.");
        }
        $this->updateFromJson($json);
    }

    public function updateFromJson(string $json): void
    {
        $metrics = $this->formatMetrics($json);
        $current = is_file('README.md') ? $this->read('README.md') : '';
        $next = $this->composeReadme($current, $metrics);
        if ($current === $next) {
            echo "Métricas sem alterações.\n";
            return;
        }
        $this->writeReadme($next);
        echo "README atualizado.\n";
    }

    private function formatMetrics(string $json): string
    {
        $response = json_decode($json, true, flags: JSON_THROW_ON_ERROR);
        $blocks = [];
        foreach (self::SECTIONS as $key => $label) {
            $rows = $response['data'][$key] ?? null;
            if ($rows === null) {
                continue;
            }
            if (!is_array($rows) || !array_is_list($rows)) {
                throw new UnexpectedValueException("Formato inesperado no grupo $key.");
            }
            $lines = [$label, ''];
            foreach ($rows as $row) {
                $percent = $row['percent'] ?? null;
                if (!is_string($row['name'] ?? null) || !is_string($row['text'] ?? null)
                    || !is_numeric($percent) || $percent < 0 || $percent > 100) {
                    throw new UnexpectedValueException("Métrica inválida no grupo $key.");
                }
                $blocksFilled = (int) round($percent / 4);
                $bar = str_repeat('█', $blocksFilled) . str_repeat('░', 25 - $blocksFilled);
                $name = preg_replace('/[[:cntrl:]`]+/u', ' ', $row['name']);
                $time = preg_replace('/[[:cntrl:]`]+/u', ' ', $row['text']);
                $lines[] = sprintf('%-25s %-16s %s %6s%%', $name, $time, $bar, $percent);
            }
            if (!$rows) {
                $lines[] = 'Sem atividade no período.';
            }
            $blocks[] = "```text\n" . implode("\n", $lines) . "\n```";
        }
        if (!$blocks) {
            throw new UnexpectedValueException('O WakaTime não retornou nenhum grupo de métricas disponível.');
        }

        return implode("\n\n", $blocks);
    }

    private function composeReadme(string $current, string $metrics): string
    {
        // Reconheça apenas comentários em suas próprias linhas.
        $pattern = '/^(<!-- wakatime:(?:start|end) -->)(?=\r?$)/m';
        preg_match_all($pattern, $current, $matches, PREG_OFFSET_CAPTURE);
        $markers = $matches[0];
        if ($markers) {
            if (count($markers) !== 2 || $markers[0][0] !== self::START || $markers[1][0] !== self::END) {
                throw new RuntimeException('Confira o par de marcadores wakatime:start e wakatime:end no README.');
            }
            $start = $markers[0][1] + strlen(self::START);
            $end = $markers[1][1];
            $eol = substr($current, $start, 2) === "\r\n" ? "\r\n" : "\n";
            $insert = str_replace("\n", $eol, "\n\n$metrics\n\n");
            return substr($current, 0, $start) . $insert . substr($current, $end);
        }
        if (!is_file('markdown/TOP.md') || !is_file('markdown/BOTTOM.md')) {
            throw new RuntimeException('Adicione os marcadores ao README ou forneça markdown/TOP.md e markdown/BOTTOM.md.');
        }
        return rtrim($this->read('markdown/TOP.md')) . "\n\n$metrics\n" . $this->read('markdown/BOTTOM.md');
    }

    private function writeReadme(string $next): void
    {
        // Mesmo diretório para que a troca do arquivo seja atômica.
        $temp = tempnam('.', '.wakatime-');
        if ($temp === false) {
            throw new RuntimeException('Falha ao criar o arquivo temporário.');
        }
        try {
            if (file_put_contents($temp, $next) !== strlen($next)
                || !chmod($temp, is_file('README.md') ? fileperms('README.md') & 0777 : 0644)
                || !rename($temp, 'README.md')) {
                throw new RuntimeException('Falha ao gravar o README.');
            }
        } finally {
            if (file_exists($temp)) {
                unlink($temp);
            }
        }
    }

    private function read(string $path): string
    {
        $text = file_get_contents($path);
        if ($text === false) {
            throw new RuntimeException("Falha ao ler $path.");
        }
        return $text;
    }
}
