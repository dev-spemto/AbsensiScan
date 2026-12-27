Add-Type -AssemblyName System.Windows.Forms
Add-Type -AssemblyName System.Drawing

$workDir = "C:\project\AbsensiScan\server"
$url = "http://127.0.0.1:8000/rekap"
Set-Location $workDir

$php = Start-Process -FilePath "php" -ArgumentList "artisan","serve","--host=0.0.0.0","--port=8000" -WorkingDirectory $workDir -WindowStyle Hidden -PassThru

$ready = $false
for ($i = 0; $i -lt 30; $i++) {
    Start-Sleep -Milliseconds 300
    try {
        $r = Invoke-WebRequest -Uri $url -UseBasicParsing -TimeoutSec 1 -ErrorAction Stop
        $ready = $true; break
    } catch {
        if ($_.Exception.Response -and $_.Exception.Response.StatusCode.value__ -in 200,302,401,419) { $ready = $true; break }
    }
}

$chrome = @("C:\Program Files\Google\Chrome\Application\chrome.exe","C:\Program Files (x86)\Google\Chrome\Application\chrome.exe") | Where-Object { Test-Path $_ } | Select-Object -First 1
if ($chrome) {
    Start-Process -FilePath $chrome -ArgumentList "--app=$url"
} else {
    Start-Process $url
}

$notify = New-Object System.Windows.Forms.NotifyIcon
$notify.Icon = [System.Drawing.SystemIcons]::Application
$notify.Text = "AbsensiScan Server (:8000)"
$notify.Visible = $true

$menu = New-Object System.Windows.Forms.ContextMenuStrip
$itemOpen = $menu.Items.Add("Buka Rekap Presensi")
$itemIp   = $menu.Items.Add("Salin IP LAN")
$itemStop = $menu.Items.Add("Stop Server & Keluar")

$itemOpen.Add_Click({
    if ($chrome) { Start-Process -FilePath $chrome -ArgumentList "--app=$url" } else { Start-Process $url }
})

$itemIp.Add_Click({
    $ip = (Get-NetIPAddress -AddressFamily IPv4 | Where-Object {$_.IPAddress -notlike '127.*' -and $_.IPAddress -notlike '169.254.*'} | Select-Object -First 1 -ExpandProperty IPAddress)
    if ($ip) {
        [System.Windows.Forms.Clipboard]::SetText("http://$ip`:8000")
        $notify.BalloonTipTitle = "IP LAN Disalin"
        $notify.BalloonTipText = "http://$ip`:8000"
        $notify.ShowBalloonTip(2000)
    }
})

$itemStop.Add_Click({
    if ($php -and -not $php.HasExited) { Stop-Process -Id $php.Id -Force -ErrorAction SilentlyContinue }
    Get-CimInstance Win32_Process -Filter "Name='php.exe'" -ErrorAction SilentlyContinue | Where-Object { $_.CommandLine -like "*8000*" -or $_.CommandLine -like "*AbsensiScan*" } | ForEach-Object { Stop-Process -Id $_.ProcessId -Force -ErrorAction SilentlyContinue }
    $notify.Visible = $false
    [System.Windows.Forms.Application]::Exit()
})

$notify.ContextMenuStrip = $menu
$notify.BalloonTipTitle = "AbsensiScan Aktif"
$notify.BalloonTipText = if ($ready) { "Server jalan di port 8000. Klik kanan ikon untuk stop." } else { "Server dimulai, cek koneksi jika belum tampil." }
$notify.ShowBalloonTip(2500)

[System.Windows.Forms.Application]::Run()
'@ | Set-Content -Path "C:\project\AbsensiScan\server\tray_server.ps1" -Encoding UTF8

@'
Set shell = CreateObject("WScript.Shell")
shell.Run "powershell.exe -NoProfile -ExecutionPolicy Bypass -WindowStyle Hidden -Sta -File ""C:\project\AbsensiScan\server\tray_server.ps1""", 0, False