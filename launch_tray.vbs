Set shell = CreateObject("WScript.Shell")
shell.Run "powershell.exe -NoProfile -ExecutionPolicy Bypass -WindowStyle Hidden -Sta -File ""C:\project\AbsensiScan\server\tray_server.ps1""", 0, False
