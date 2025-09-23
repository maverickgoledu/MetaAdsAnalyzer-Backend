# Script para sincronizar cambios de main a pruebas
# Uso: .\sync-to-pruebas.ps1

Write-Host "🔄 Sincronizando cambios de main a pruebas..." -ForegroundColor Yellow

# Asegurarse de estar en la rama main
Write-Host "📋 Cambiando a rama main..." -ForegroundColor Blue
git checkout main

# Obtener los últimos cambios del remoto
Write-Host "📥 Obteniendo últimos cambios de origin/main..." -ForegroundColor Blue
git pull origin main

# Cambiar a la rama pruebas
Write-Host "📋 Cambiando a rama pruebas..." -ForegroundColor Blue
git checkout pruebas

# Sincronizar con main (merge)
Write-Host "🔀 Sincronizando cambios desde main..." -ForegroundColor Blue
git merge main

# Subir los cambios a origin/pruebas
Write-Host "📤 Subiendo cambios a origin/pruebas..." -ForegroundColor Blue
git push origin pruebas

Write-Host "✅ Sincronización completada! La rama pruebas ahora contiene todos los cambios de main." -ForegroundColor Green
Write-Host "💡 Para ver el historial: git log --oneline --graph" -ForegroundColor Cyan