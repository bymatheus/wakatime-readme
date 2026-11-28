# WakaTime README

Mostre no seu perfil do GitHub como você distribuiu seu tempo entre editores, linguagens, sistemas operacionais e categorias nos últimos sete dias. Você escolhe onde as métricas aparecem e continua editando o restante do README normalmente.

[Ver no perfil de Matheus](https://github.com/bymatheus) · [Baixar o projeto](https://github.com/bymatheus/wakatime-readme/archive/refs/heads/main.zip)

## Instalação

1. Abra seu repositório público de perfil (por exemplo, `ana/ana`). Em `README.md`, adicione os dois comentários abaixo no ponto em que as métricas devem aparecer. Mantenha somente um par.
2. Copie [o workflow de perfil](examples/perfil.yml) para `.github/workflows/wakatime.yml` no seu repositório. Ele usa a versão do gerador em `main`. Para escolher quando atualizar a Action, substitua `@main` pelo SHA do commit desejado.
3. Se seu nome no WakaTime for diferente do seu usuário no GitHub, crie a variável de repositório `WAKATIME_USERNAME` em **Settings → Secrets and variables → Actions → Variables**. Use um perfil com [estatísticas públicas do WakaTime](https://wakatime.com/settings/profile).
4. Envie as alterações à branch padrão. Em **Actions → Métricas do WakaTime → Run workflow**, selecione essa branch para a primeira execução. Depois, o workflow roda diariamente às 21h05 UTC (18h05 em São Paulo).

<pre><code>&lt;!-- wakatime:start --&gt;
&lt;!-- wakatime:end --&gt;</code></pre>

O workflow publica apenas o `README.md` quando o conteúdo muda. A branch padrão precisa aceitar o push do workflow. Em caso de falha na API, o último README publicado é preservado.

## Baixar e rodar localmente

Com PHP 8.1 ou superior e a extensão cURL, extraia o ZIP e entre na pasta que contém `cron.php`. Para pré-visualizar um perfil existente, execute a partir da pasta do **perfil de destino**, com os marcadores já inseridos:

```sh
WAKATIME_USERNAME=ana php /caminho/para/wakatime-readme/cron.php
git diff -- README.md
```

Para quem já usa `markdown/TOP.md` e `markdown/BOTTOM.md`, os dois arquivos continuam servindo de cabeçalho e rodapé quando o README não contém marcadores. O comando `composer semanal-update` também continua disponível para gerar e publicar na branch atual. Para apenas gerar o arquivo, use `php cron.php`.

## Experimentar neste repositório

Em **Actions → Prévia do WakaTime → Run workflow**, informe o usuário desejado. O resumo da execução exibe os dados consultados. Esta demonstração é manual e tem acesso de leitura. O exemplo abaixo é ilustrativo.

<!-- wakatime:start -->

```text
💬 Linguagens

PHP                       6 h              ███████████████████░░░░░░    75%
JavaScript                2 h              ██████░░░░░░░░░░░░░░░░░░░    25%
```

<!-- wakatime:end -->

Criado por [Matheus Camargo](https://github.com/bymatheus), com inspiração no [waka-readme de Athul](https://github.com/athul/waka-readme).
