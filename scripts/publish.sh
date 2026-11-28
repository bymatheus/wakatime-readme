#!/usr/bin/env bash
set -euo pipefail

branch=$(git symbolic-ref --quiet --short HEAD)
git add -- README.md
if git diff --cached --quiet HEAD -- README.md; then
  exit 0
fi

git -c user.name='github-actions[bot]' \
    -c user.email='41898282+github-actions[bot]@users.noreply.github.com' \
    commit --only -m 'Atualiza métricas do README' -- README.md
git push origin "HEAD:refs/heads/$branch"
