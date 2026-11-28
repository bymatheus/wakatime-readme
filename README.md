# WakaTime README

Publique no seu perfil do GitHub um resumo dos **últimos sete dias** de atividade no WakaTime. O gerador é escrito em PHP e combina sua apresentação em Markdown com quatro blocos de métricas: editores, linguagens, sistemas operacionais e categorias. O GitHub Actions atualiza o resultado diariamente.

[Baixar o projeto em ZIP](https://github.com/bymatheus/wakatime-readme/archive/refs/heads/main.zip) · [Ver no perfil do autor](https://github.com/bymatheus)

## Instalação

1. Use o repositório público de perfil do GitHub, com o mesmo nome do seu usuário. Por exemplo, a conta `ana` usa `ana/ana`. O fluxo incluído publica na branch `main`.
2. Configure o [WakaTime](https://wakatime.com/) no seu editor. O gerador consulta a API pública pelo nome de usuário. Confira se o [endpoint de estatísticas](https://wakatime.com/developers#stats) retorna os dados que você quer exibir sem pedir autenticação.
3. Extraia o ZIP em uma pasta separada. Leve para o repositório do seu perfil os diretórios `app/`, `markdown/`, o arquivo `.github/workflows/php.yml` e os arquivos `cron.php`, `composer.json` e `composer.lock`. Se já usa Composer ou tem um workflow com esse nome, incorpore as configurações aos arquivos existentes para preservar seu projeto.
4. Em `cron.php`, troque `@bymatheus` pelo seu usuário **do WakaTime**. Por exemplo, para a usuária `ana`, a linha fica `$search = new SearchEngine('@ana');`.
5. Coloque sua apresentação em `markdown/TOP.md` e seus links de contato em `markdown/BOTTOM.md`. Se já tem um README de perfil, aproveite seu texto nesses dois arquivos antes da primeira execução. O gerador reconstrói o `README.md` da raiz a cada atualização.

## Conferir antes de publicar

Na raiz do repositório, com PHP 8.1 ou superior e Composer instalados, execute:

```sh
composer install
php cron.php
git diff -- README.md
```

Abra o `README.md` gerado para conferir a apresentação, as métricas e o rodapé. Se esse for o primeiro README do seu perfil, o arquivo aparecerá como novo no Git.

## Ativar as atualizações diárias

Envie os arquivos configurados para a `main` e habilite o GitHub Actions no repositório. No arquivo `.github/workflows/php.yml`, adicione `permissions: { contents: write }` ao job `build`, no mesmo nível de `runs-on`, se o token do seu repositório for somente leitura. As regras da `main` precisam permitir o push desse workflow. Para testar a primeira publicação, abra **Actions → PHP Composer → Run workflow** e selecione `main`.

O agendamento em `.github/workflows/php.yml` é `5 21 * * *` (21h05 UTC, 18h05 em São Paulo). Quando o conteúdo muda, a automação publica o novo README. Quando os dados se repetem, ela termina sem criar outro commit.

## Exemplo gerado com os dados do autor

```text
💡 Editor

Claude Code              64 hrs 24 mins      ████████████████████░░░░░     79.02%
Safari                   8 hrs 35 mins       ███░░░░░░░░░░░░░░░░░░░░░░     10.53%
ChatGPT                  4 hrs 15 mins       █░░░░░░░░░░░░░░░░░░░░░░░░      5.22%
Warp                     3 hrs 30 mins       █░░░░░░░░░░░░░░░░░░░░░░░░       4.3%
Spotify                  42 mins             ░░░░░░░░░░░░░░░░░░░░░░░░░      0.87%
Discord                  1 min               ░░░░░░░░░░░░░░░░░░░░░░░░░      0.04%
Notion                   0 secs              ░░░░░░░░░░░░░░░░░░░░░░░░░      0.02%
```
```text
💬 Linguagem

PHP                      33 hrs 6 mins       ██████████░░░░░░░░░░░░░░░     40.61%
Markdown                 24 hrs 57 mins      ████████░░░░░░░░░░░░░░░░░     30.61%
Other                    10 hrs 23 mins      ███░░░░░░░░░░░░░░░░░░░░░░     12.74%
Python                   4 hrs 35 mins       █░░░░░░░░░░░░░░░░░░░░░░░░      5.64%
JSON                     2 hrs 30 mins       █░░░░░░░░░░░░░░░░░░░░░░░░      3.08%
Text                     1 hr 45 mins        █░░░░░░░░░░░░░░░░░░░░░░░░      2.15%
Diff                     1 hr 30 mins        ░░░░░░░░░░░░░░░░░░░░░░░░░      1.85%
Bash                     54 mins             ░░░░░░░░░░░░░░░░░░░░░░░░░      1.12%
CSV                      26 mins             ░░░░░░░░░░░░░░░░░░░░░░░░░      0.53%
YAML                     17 mins             ░░░░░░░░░░░░░░░░░░░░░░░░░      0.36%
XML                      16 mins             ░░░░░░░░░░░░░░░░░░░░░░░░░      0.34%
TypeScript               15 mins             ░░░░░░░░░░░░░░░░░░░░░░░░░      0.31%
HTML                     8 mins              ░░░░░░░░░░░░░░░░░░░░░░░░░      0.17%
Makefile                 4 mins              ░░░░░░░░░░░░░░░░░░░░░░░░░      0.08%
JavaScript               3 mins              ░░░░░░░░░░░░░░░░░░░░░░░░░      0.07%
Nginx configuration file 3 mins              ░░░░░░░░░░░░░░░░░░░░░░░░░      0.07%
Blade Template           2 mins              ░░░░░░░░░░░░░░░░░░░░░░░░░      0.06%
Git Config               2 mins              ░░░░░░░░░░░░░░░░░░░░░░░░░      0.05%
INI                      2 mins              ░░░░░░░░░░░░░░░░░░░░░░░░░      0.04%
Image (svg)              1 min               ░░░░░░░░░░░░░░░░░░░░░░░░░      0.03%
CSS                      1 min               ░░░░░░░░░░░░░░░░░░░░░░░░░      0.02%
Docker                   0 secs              ░░░░░░░░░░░░░░░░░░░░░░░░░      0.02%
NEON                     0 secs              ░░░░░░░░░░░░░░░░░░░░░░░░░      0.01%
SQL                      0 secs              ░░░░░░░░░░░░░░░░░░░░░░░░░      0.01%
Git                      0 secs              ░░░░░░░░░░░░░░░░░░░░░░░░░      0.01%
SCSS                     0 secs              ░░░░░░░░░░░░░░░░░░░░░░░░░         0%
Groff                    0 secs              ░░░░░░░░░░░░░░░░░░░░░░░░░         0%
Batchfile                0 secs              ░░░░░░░░░░░░░░░░░░░░░░░░░         0%
```
```text
💻 Sistema Operacional

Mac                      81 hrs 30 mins      █████████████████████████       100%
```
```text
📦 Categoria

AI Coding                70 hrs 12 mins      ██████████████████████░░░     86.13%
Coding                   5 hrs 41 mins       ██░░░░░░░░░░░░░░░░░░░░░░░      6.97%
Browsing                 3 hrs 42 mins       █░░░░░░░░░░░░░░░░░░░░░░░░      4.54%
Code Reviewing           1 hr 54 mins        █░░░░░░░░░░░░░░░░░░░░░░░░      2.34%
Writing Docs             0 secs              ░░░░░░░░░░░░░░░░░░░░░░░░░      0.02%
```

---

Criado por [Matheus Camargo](https://github.com/bymatheus), com inspiração no [waka-readme de Athul](https://github.com/athul/waka-readme).
