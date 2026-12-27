Add-Type -AssemblyName System.Windows.Forms
Add-Type -AssemblyName System.Drawing

$workDir = if ($PSScriptRoot) { $PSScriptRoot } else { Split-Path -Parent $MyInvocation.MyCommand.Path }
if (-not $workDir) { $workDir = "C:\project\AbsensiScan\server" }

$url = "http://127.0.0.1:8000/rekap"
Set-Location $workDir

$phpExe = @(
    (Join-Path $workDir "php\php.exe"),
    "C:\php\php.exe",
    "C:\xampp\php\php.exe",
    "C:\laragon\bin\php\current\php.exe"
) | Where-Object { Test-Path $_ } | Select-Object -First 1
if (-not $phpExe) { $phpExe = "php" }

$chromeExe = @(
    "C:\Program Files\Google\Chrome\Application\chrome.exe",
    "C:\Program Files (x86)\Google\Chrome\Application\chrome.exe",
    "C:\Program Files\Microsoft\Edge\Application\msedge.exe"
) | Where-Object { Test-Path $_ } | Select-Object -First 1

function Open-RekapUrl {
    param([string]$TargetUrl, [string]$BrowserExe)
    if ($BrowserExe) {
        Start-Process -FilePath $BrowserExe -ArgumentList "--app=$TargetUrl"
    } else {
        Start-Process $TargetUrl
    }
}

$php = Start-Process -FilePath $phpExe -ArgumentList "artisan","serve","--host=0.0.0.0","--port=8000" -WorkingDirectory $workDir -WindowStyle Hidden -PassThru

$ready = $false
for ($i = 0; $i -lt 30; $i++) {
    Start-Sleep -Milliseconds 300
    try {
        $null = Invoke-WebRequest -Uri $url -UseBasicParsing -TimeoutSec 1 -ErrorAction Stop
        $ready = $true; break
    } catch {
        if ($_.Exception.Response -and $_.Exception.Response.StatusCode.value__ -in 200,302,401,419) { $ready = $true; break }
    }
}

Open-RekapUrl -TargetUrl $url -BrowserExe $chromeExe

$notify = New-Object System.Windows.Forms.NotifyIcon
$notify.Icon = [System.Drawing.SystemIcons]::Application
$notify.Text = "AbsensiScan Server (:8000)"
$notify.Visible = $true

$menu = New-Object System.Windows.Forms.ContextMenuStrip
$itemOpen = $menu.Items.Add("Buka Rekap Presensi")
$itemIp   = $menu.Items.Add("Salin IP LAN")
$itemStop = $menu.Items.Add("Stop Server & Keluar")

$itemOpen.Add_Click({
    Open-RekapUrl -TargetUrl $url -BrowserExe $chromeExe
})

$itemIp.Add_Click({
    $ip = (Get-NetIPAddress -AddressFamily IPv4 | Where-Object { $_.IPAddress -notlike '127.*' -and $_.IPAddress -notlike '169.254.*' } | Select-Object -First 1 -ExpandProperty IPAddress)
    if ($ip) {
        [System.Windows.Forms.Clipboard]::SetText("http://$ip`:8000")
        $notify.BalloonTipTitle = "IP LAN Disalin"
        $notify.BalloonTipText = "http://$ip`:8000"
        $notify.ShowBalloonTip(2000)
    }
})

$itemStop.Add_Click({
    if ($php -and -not $php.HasExited) { Stop-Process -Id $php.Id -Force -ErrorAction SilentlyContinue }
    Get-CimInstance Win32_Process -Filter "Name='php.exe'" -ErrorAction SilentlyContinue |
        Where-Object { $_.CommandLine -like "*8000*" -or $_.CommandLine -like "*AbsensiScan*" } |
        ForEach-Object { Stop-Process -Id $_.ProcessId -Force -ErrorAction SilentlyContinue }
    $notify.Visible = $false
    $notify.Dispose()
    [System.Windows.Forms.Application]::Exit()
})

$notify.ContextMenuStrip = $menu
$notify.BalloonTipTitle = "AbsensiScan Aktif"
$notify.BalloonTipText = if ($ready) { "Server jalan di port 8000. Klik kanan ikon untuk stop." } else { "Server dimulai, cek koneksi jika belum tampil." }
$notify.ShowBalloonTip(2500)

[System.Windows.Forms.Application]::Run()