#define MyAppName "AbsensiScan Server (SPEMTO)"
#define MyAppVersion "1.0.0"
#define MyAppPublisher "SMP Muhammadiyah Tonjong"
#define MyAppExeName "launch_tray.vbs"
#define SourceDir "C:\project\AbsensiScan\server"
[Setup]
AppId={{8E6B3A9D-5F2C-4A1E-9C7B-2D4E6F8A0B1C}
AppName={#MyAppName}
AppVersion={#MyAppVersion}
AppVerName={#MyAppName} {#MyAppVersion}
AppPublisher={#MyAppPublisher}
DefaultDirName={autopf}\AbsensiScan\server
DefaultGroupName=AbsensiScan Server
AllowNoIcons=yes
OutputDir=C:\project\AbsensiScan\dist
OutputBaseFilename=AbsensiScan-Server-Setup-v{#MyAppVersion}
Compression=lzma2/ultra64
SolidCompression=yes
ArchitecturesAllowed=x64compatible
ArchitecturesInstallIn64BitMode=x64compatible
PrivilegesRequired=admin
DisableProgramGroupPage=yes
UninstallDisplayName={#MyAppName}
UninstallDisplayIcon={sys}\wscript.exe,{#MyAppExeName}
WizardStyle=modern
[Languages]
Name: "english"; MessagesFile: "compiler:Default.isl"
[Tasks]
Name: "desktopicon"; Description: "Buat shortcut di Desktop"; GroupDescription: "Shortcut tambahan:"
Name: "startupicon"; Description: "Jalankan otomatis saat login Windows (Tray)"; GroupDescription: "Otomatisasi:"; Flags: unchecked
[Files]
Source: "{#SourceDir}\launch_tray.vbs"; DestDir: "{app}"; Flags: ignoreversion
Source: "{#SourceDir}\tray_server.ps1"; DestDir: "{app}"; Flags: ignoreversion
Source: "{#SourceDir}\start_server_lan.bat"; DestDir: "{app}"; Flags: ignoreversion skipifsourcedoesntexist
Source: "{#SourceDir}\start_server_lan.txt"; DestDir: "{app}"; Flags: ignoreversion skipifsourcedoesntexist
Source: "{#SourceDir}\*"; DestDir: "{app}"; Flags: ignoreversion recursesubdirs createallsubdirs; Excludes: ".git\*,.github\*,installer\*,dist\*,*.bak,*.log,node_modules\*,storage\logs\*,storage\framework\cache\data\*,storage\framework\sessions\*,storage\framework\views\*,bootstrap\cache\*.php,database\*.sqlite-journal"
Source: "{#SourceDir}\.env.example"; DestDir: "{app}"; DestName: ".env"; Flags: onlyifdoesntexist skipifsourcedoesntexist
[Dirs]
Name: "{app}\storage\framework\cache\data"; Permissions: users-modify
Name: "{app}\storage\framework\sessions"; Permissions: users-modify
Name: "{app}\storage\framework\views"; Permissions: users-modify
Name: "{app}\storage\logs"; Permissions: users-modify
Name: "{app}\bootstrap\cache"; Permissions: users-modify
Name: "{app}\database"; Permissions: users-modify
[Icons]
Name: "{group}\{#MyAppName}"; Filename: "{sys}\wscript.exe"; Parameters: """{app}\{#MyAppExeName}"""; WorkingDir: "{app}"
Name: "{autodesktop}\{#MyAppName}"; Filename: "{sys}\wscript.exe"; Parameters: """{app}\{#MyAppExeName}"""; WorkingDir: "{app}"; Tasks: desktopicon
Name: "{userstartup}\{#MyAppName}"; Filename: "{sys}\wscript.exe"; Parameters: """{app}\{#MyAppExeName}"""; WorkingDir: "{app}"; Tasks: startupicon
[Run]
Filename: "{sys}\wscript.exe"; Parameters: """{app}\{#MyAppExeName}"""; WorkingDir: "{app}"; Description: "Jalankan {#MyAppName}"; Flags: nowait postinstall skipifsilent
