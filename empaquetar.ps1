# Empaqueta el proyecto como version 1.1 (codigo + imagenes)
$version = "1.1"
$nombre = "juego-loteria-v$version.zip"
$origen = $PSScriptRoot
$destino = Join-Path $origen $nombre

$archivos = @(
    "index.php", "controller.php", "model.php", "view.php", "config.php",
    "style.css", "juego.sql", "composer.json", "phpunit.xml"
)

if (Test-Path $destino) { Remove-Item $destino -Force }

Compress-Archive -Path @(
    ($archivos | ForEach-Object { Join-Path $origen $_ })
    (Join-Path $origen "imagenes")
    (Join-Path $origen "tests")
) -DestinationPath $destino -Force

Write-Host "Paquete creado: $destino"
