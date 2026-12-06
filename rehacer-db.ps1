# Recrea la base de desarrollo de este proyecto. BORRA sus datos actuales.
# Ejecutar desde PowerShell: .\rehacer-db.ps1
[CmdletBinding()]
param()

$ErrorActionPreference = 'Stop'
Push-Location -LiteralPath $PSScriptRoot
try {
    if (-not (Test-Path -LiteralPath (Join-Path $PSScriptRoot 'esquema_db.sql'))) {
        throw 'No se encuentra esquema_db.sql. No se ha modificado la base.'
    }

    # Comprobar Docker y Compose antes de detener servicios o borrar el volumen.
    & docker compose config --quiet
    if ($LASTEXITCODE -ne 0) { throw 'La configuracion de Docker Compose no es valida.' }
    & docker info --format '{{.ServerVersion}}'
    if ($LASTEXITCODE -ne 0) { throw 'No se puede acceder a Docker. Inicia Docker Desktop y vuelve a ejecutar el script.' }

    Write-Warning 'Se borraran todos los datos de la base Docker de este proyecto y se importara esquema_db.sql.'
    & docker compose down --volumes
    if ($LASTEXITCODE -ne 0) { throw 'No se pudo eliminar el volumen anterior.' }

    # MySQL importa el esquema montado al crear el volumen nuevo.
    & docker compose up -d --build --wait --wait-timeout 240
    if ($LASTEXITCODE -ne 0) {
        & docker compose logs --tail 80 db app
        throw 'La reconstruccion fallo. Revisa los errores anteriores.'
    }

    Write-Host 'Base reconstruida. Entra en /login con usuario admin y clave admin.' -ForegroundColor Green
    & docker compose port app 80
} finally {
    Pop-Location
}
