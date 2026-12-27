#define MyAppName "AbsensiScan Server (SPEMTO)"
#define MyAppVersion "1.0.0"
#define MyAppPublisher "SMP Muhammadiyah Tonjong"
#define MyAppExeName "launch_tray.vbs"
#define SourceDir "C:\project\AbsensiScan\server"
[Setup]
AppId={{8E6B3A9D-5F2C-4A1E-9C7B-2D4E6F8A0B1C}
AppName={#MyAppName}
AppVersion={#MyAppVersion}
DefaultDirName={autopf}\AbsensiScan\server
OutputDir=C:\project\AbsensiScan\dist
OutputBaseFilename=AbsensiScan-Server-Setup-v{#MyAppVersion}
PrivilegesRequired=admin
[Files]
Source: "{#SourceDir}\launch_tray.vbs"; DestDir: "{app}"; Flags: ignoreversion
Source: "{#SourceDir}\tray_server.ps1"; DestDir: "{app}"; Flags: ignoreversion
[Run]
Filename: "{sys}\wscript.exe"; Parameters: """{app}\{#MyAppExeName}"""; WorkingDir: "{app}"; Flags: nowait postinstall skipifsilent
