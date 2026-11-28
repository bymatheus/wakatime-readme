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
