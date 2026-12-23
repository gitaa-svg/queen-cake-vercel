# Ekspor database lokal Queen Cake (XAMPP) untuk dipindah ke MySQL cloud.
# Jalankan di PowerShell dari root project.

$ErrorActionPreference = "Stop"

$dbHost = "127.0.0.1"
$dbPort = "3306"
$dbName = "queen_cake"
$dbUser = "root"
$dbPass = "" # isi jika root pakai password

$mysqldump = "C:\xampp\mysql\bin\mysqldump.exe"
if (-not (Test-Path $mysqldump)) {
    $mysqldump = "mysqldump"
}

$stamp = Get-Date -Format "yyyyMMdd_HHmmss"
$outFile = Join-Path $PSScriptRoot "queen_cake_dump_$stamp.sql"

$args = @(
    "--host=$dbHost",
    "--port=$dbPort",
    "--user=$dbUser",
    "--routines",
    "--triggers",
    "--single-transaction",
    "--default-character-set=utf8mb4",
    "--result-file=$outFile",
    $dbName
)

if ($dbPass -ne "") {
    $args = @("--password=$dbPass") + $args
}

& $mysqldump @args
Write-Host "Dump selesai: $outFile"
Write-Host "Import ke MySQL cloud (contoh): mysql --ssl-mode=REQUIRED -h <HOST> -P <PORT> -u <USER> -p <DB> < $outFile"
