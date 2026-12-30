#!/usr/bin/env bash
# Publica o site no servidor Hostinger:
#   git push -> npm run build -> zip de public/build -> upload -> unzip no servidor
#
# Uso:  ./deploy/publicar.sh
#
# Credenciais SSH: variáveis de ambiente ou arquivo deploy/.env (gitignored):
#   SSH_USER=u354874033
#   SSH_HOST=seu-servidor.exemplo.com
#   SSH_PORT=65002
set -euo pipefail
cd "$(dirname "$0")/.."

if [ -f deploy/.env ]; then
    set -a
    # shellcheck disable=SC1091
    . deploy/.env
    set +a
fi

SSH_USER="${SSH_USER:-}"
SSH_HOST="${SSH_HOST:-}"
SSH_PORT="${SSH_PORT:-65002}"
REMOTE_DIR="${REMOTE_DIR:-domains/costurart.com.br}"
APP_DIR="$REMOTE_DIR/costurart"

if [ -z "$SSH_USER" ] || [ -z "$SSH_HOST" ]; then
    echo "Configure SSH_USER e SSH_HOST em deploy/.env (veja deploy/.env.example)"
    exit 1
fi

echo "==> Verificando working tree"
if [ -n "$(git status --porcelain)" ]; then
    echo "Existem alterações não commitadas. Commite antes de publicar:"
    git status --short
    exit 1
fi

echo "==> git push"
git push

echo "==> npm run build"
npm run build

echo "==> Gerando build.zip"
python3 - <<'PY'
import shutil, os
os.chdir('public')
shutil.make_archive('../build', 'zip', '.', 'build')
PY

echo "==> Enviando build.zip para o servidor"
scp -P "$SSH_PORT" build.zip "$SSH_USER@$SSH_HOST:$REMOTE_DIR/build.zip"

echo "==> Instalando assets no servidor"
ssh -p "$SSH_PORT" "$SSH_USER@$SSH_HOST" "
    set -e
    cd ~/$REMOTE_DIR
    unzip -o -q build.zip -d $APP_DIR/public/
    rm -rf public_html/build
    cp -r $APP_DIR/public/build public_html/
    rm -f build.zip
    echo 'Assets atualizados com sucesso.'
"

rm -f build.zip
echo ""
echo "Pronto! Teste com Ctrl+F5 em https://costurart.com.br"
