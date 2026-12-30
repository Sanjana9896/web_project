param([switch]$NoBrowser)
$ErrorActionPreference = 'Stop'
$project = Split-Path -Parent $PSScriptRoot
$htdocs = Split-Path -Parent $project
$xampp = Split-Path -Parent $htdocs
if ((Split-Path -Leaf $htdocs) -ne 'htdocs' -or !(Test-Path -LiteralPath (Join-Path $xampp 'xampp-control.exe'))) {
    throw 'Open the MediCare folder inside XAMPP htdocs in VS Code.'
}
$mysql = Join-Path $xampp 'mysql\bin\mysql.exe'
$mysqlServer = Join-Path $xampp 'mysql\bin\mysqld.exe'
$apache = Join-Path $xampp 'apache\bin\httpd.exe'
$port = 3307
$env:MEDICARE_DB_PORT = [string]$port
$dbUser = if ($env:MEDICARE_DB_USER) { $env:MEDICARE_DB_USER } else { 'root' }
$clientOptions = @('--no-defaults', '--host=127.0.0.1', "--port=$port", "--user=$dbUser", '--default-character-set=utf8mb4')
$previousPassword = $env:MYSQL_PWD
if ($env:MEDICARE_DB_PASSWORD) { $env:MYSQL_PWD = $env:MEDICARE_DB_PASSWORD }
$OutputEncoding = New-Object System.Text.UTF8Encoding($false)

function Test-MediCarePort([int]$number) {
    $client = [Net.Sockets.TcpClient]::new()
    try {
        $connection = $client.ConnectAsync('127.0.0.1', $number)
        return ($connection.Wait(1000) -and $client.Connected)
    } catch {
        return $false
    } finally {
        $client.Dispose()
    }
}
function Read-MediCareQuery([string]$query) {
    $result = & $mysql @clientOptions --batch --skip-column-names "--execute=$query"
    if ($LASTEXITCODE -ne 0) { throw 'Cannot connect to MariaDB. Check the XAMPP database settings.' }
    return [string]$result
}
function Import-MediCareSql([string]$file) {
    Get-Content -LiteralPath $file -Encoding UTF8 -Raw | & $mysql @clientOptions
    if ($LASTEXITCODE -ne 0) { throw "Database setup failed: $file" }
}
try {
    if (!(Test-MediCarePort $port)) {
        $config = Join-Path $xampp 'mysql\bin\my.ini'
        Start-Process -FilePath $mysqlServer -ArgumentList @("--defaults-file=`"$config`"", '--standalone', '--max_allowed_packet=16M', "--port=$port") -WorkingDirectory $xampp -WindowStyle Hidden
    }
    for ($i = 0; $i -lt 30 -and !(Test-MediCarePort $port); $i++) { Start-Sleep -Milliseconds 500 }
    if (!(Test-MediCarePort $port)) { throw 'MariaDB did not start on port 3307.' }
    $base = Read-MediCareQuery "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='medicare_pharmacy' AND table_name IN ('accounts','recovery_requests','staff','customers','prescriptions')"
    if ($base -ne '5') { Import-MediCareSql (Join-Path $project 'database\medicare_pharmacy.sql') }
    $delivery = Read-MediCareQuery "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='medicare_pharmacy' AND table_name IN ('remember_tokens','delivery_orders','project_migrations')"
    if ($delivery -ne '3') { Import-MediCareSql (Join-Path $project 'database\merged_schema.sql') }
    $sales = Read-MediCareQuery "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='medicare_pharmacy' AND table_name IN ('sales_medicines','sales_orders','sales_order_items','sales_order_events')"
    $role = Read-MediCareQuery "SELECT COUNT(*) FROM information_schema.columns WHERE table_schema='medicare_pharmacy' AND table_name='accounts' AND column_name='role' AND column_type LIKE '%salesperson%'"
    if ($sales -ne '4' -or $role -ne '1') { Import-MediCareSql (Join-Path $project 'database\s_sales_schema.sql') }
    $env:MEDICARE_DB_HOST = '127.0.0.1'
    & (Join-Path $xampp 'php\php.exe') (Join-Path $project 'database\d_import_delivery.php')
    if ($LASTEXITCODE -ne 0) { throw 'Delivery setup failed.' }
    if (!(Test-MediCarePort 80)) {
        Start-Process -FilePath $apache -WorkingDirectory $xampp -WindowStyle Hidden
    }
    $url = 'http://localhost/' + [uri]::EscapeDataString((Split-Path -Leaf $project)) + '/'
    $ready = $false
    for ($i = 0; $i -lt 30; $i++) {
        try {
            $response = Invoke-WebRequest -Uri $url -UseBasicParsing -TimeoutSec 2
            if ($response.StatusCode -eq 200) { $ready = $true; break }
        } catch {}
        Start-Sleep -Milliseconds 500
    }
    if (!$ready) { throw 'MediCare did not respond. Check Apache and MariaDB in XAMPP.' }
    Write-Output "MediCare is running at $url"
    if (!$NoBrowser) { Start-Process $url }
} finally {
    $env:MYSQL_PWD = $previousPassword
}
