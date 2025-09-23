# Gestión de Ramas - MetaAdsAnalyzer Backend

## Estructura de Ramas

- **`main`**: Rama principal con código estable
- **`pruebas`**: Rama para pruebas que mantiene el historial de cambios desde main

## Flujo de Trabajo

### Opción 1: Merge (Conserva historial completo)
```powershell
.\sync-to-pruebas.ps1
```

Este script:
1. Se cambia a la rama `main`
2. Obtiene los últimos cambios del repositorio remoto
3. Se cambia a la rama `pruebas`
4. Hace merge de los cambios de `main`
5. Sube los cambios a `origin/pruebas`

### Opción 2: Rebase (Historial lineal)
```powershell
.\rebase-to-pruebas.ps1
```

Este script:
1. Se cambia a la rama `main`
2. Obtiene los últimos cambios del repositorio remoto
3. Se cambia a la rama `pruebas`
4. Hace rebase con `main` (historial más limpio)
5. Sube los cambios a `origin/pruebas` con force-with-lease

## Comandos Manuales

### Para sincronizar manualmente (merge):
```bash
git checkout main
git pull origin main
git checkout pruebas
git merge main
git push origin pruebas
```

### Para sincronizar manualmente (rebase):
```bash
git checkout main
git pull origin main
git checkout pruebas
git rebase main
git push --force-with-lease origin pruebas
```

## Verificar el Historial

Para ver el historial de commits:
```bash
git log --oneline --graph --all
```

Para ver las diferencias entre ramas:
```bash
git diff main..pruebas
```

## Notas Importantes

- **Merge**: Conserva todo el historial, incluyendo los puntos de merge
- **Rebase**: Crea un historial lineal, pero requiere force push
- Siempre haz backup antes de hacer rebase si tienes cambios importantes
- Los scripts están diseñados para ser ejecutados desde la raíz del proyecto