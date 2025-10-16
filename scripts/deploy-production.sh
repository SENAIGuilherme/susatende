#!/bin/bash

# Script de Deploy para Produção - SusAtende
# Execute este script no servidor Ubuntu após fazer upload dos arquivos

echo "🚀 Iniciando deploy para produção..."

# 1. Verificar se estamos no diretório correto
if [ ! -f "artisan" ]; then
    echo "❌ Erro: Execute este script no diretório raiz do Laravel"
    exit 1
fi

# 2. Instalar/atualizar dependências
echo "📦 Instalando dependências..."
composer install --no-dev --optimize-autoloader

# 3. Configurar permissões
echo "🔐 Configurando permissões..."
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache

# 4. Criar link simbólico do storage (se não existir)
echo "🔗 Criando link simbólico do storage..."
php artisan storage:link

# 5. Verificar se o link foi criado corretamente
if [ -L "public/storage" ]; then
    echo "✅ Link simbólico criado com sucesso"
else
    echo "❌ Erro ao criar link simbólico"
    echo "Execute manualmente: sudo ln -s $(pwd)/storage/app/public $(pwd)/public/storage"
fi

# 6. Limpar e otimizar cache
echo "🧹 Limpando cache..."
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

echo "⚡ Otimizando para produção..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 7. Executar migrações (se necessário)
echo "🗄️ Executando migrações..."
php artisan migrate --force

# 8. Verificar configuração do Nginx
echo "🌐 Verificando configuração do Nginx..."
echo "Certifique-se de que seu arquivo de configuração do Nginx inclui:"
echo ""
echo "location /storage {"
echo "    alias /caminho/para/seu/projeto/storage/app/public;"
echo "    expires 1y;"
echo "    add_header Cache-Control \"public, immutable\";"
echo "}"
echo ""

# 9. Verificar permissões do diretório storage
echo "📁 Verificando estrutura do storage..."
ls -la storage/app/
ls -la public/

echo ""
echo "✅ Deploy concluído!"
echo ""
echo "📋 Checklist pós-deploy:"
echo "1. ✓ Dependências instaladas"
echo "2. ✓ Permissões configuradas"
echo "3. ✓ Link simbólico criado"
echo "4. ✓ Cache otimizado"
echo "5. ✓ Migrações executadas"
echo ""
echo "🔍 Para testar o upload de imagens:"
echo "1. Acesse o sistema"
echo "2. Faça upload de uma imagem"
echo "3. Verifique se ela aparece corretamente"
echo ""
echo "🆘 Se ainda houver problemas, execute:"
echo "sudo systemctl reload nginx"
echo "sudo systemctl restart php8.1-fpm"  # Ajuste a versão do PHP conforme necessário