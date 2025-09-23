# Script para rebase de main a pruebas (historial lineal)
# Uso: .\rebase-to-pruebas.ps1

Write-Host "🔄 Haciendo rebase de main a pruebas..." -ForegroundColor Yellow

# Asegurarse de estar en la rama main
Write-Host "📋 Cambiando a rama main..." -ForegroundColor Blue
git checkout main

# Obtener los últimos cambios del remoto
Write-Host "📥 Obteniendo últimos cambios de origin/main..." -ForegroundColor Blue
git pull origin main

# Cambiar a la rama pruebas
Write-Host "📋 Cambiando a rama pruebas..." -ForegroundColor Blue
git checkout pruebas

# Hacer rebase con main
Write-Host "🔀 Haciendo rebase desde main..." -ForegroundColor Blue
git rebase main

# Subir los cambios a origin/pruebas (force push necesario después de rebase)
Write-Host "📤 Subiendo cambios a origin/pruebas..." -ForegroundColor Blue
git push --force-with-lease origin pruebas

Write-Host "✅ Rebase completado! La rama pruebas ahora tiene un historial lineal con main." -ForegroundColor Green
Write-Host "💡 Para ver el historial: git log --oneline --graph" -ForegroundColor Cyan
Write-Host "⚠️ Nota: Se usó force-with-lease para el push después del rebase." -ForegroundColor Yellow