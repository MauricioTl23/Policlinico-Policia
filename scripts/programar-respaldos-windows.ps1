# Run on the office server after the engineer has configured PHP, PostgreSQL and Python.
# Creates a local task; no passwords are placed in arguments or task XML.
param([Parameter(Mandatory=$true)][string]$PythonExe,[string]$TaskName='POLI Salud - Respaldos')
$ErrorActionPreference='Stop'
$ProjectRoot=Split-Path -Parent $PSScriptRoot
$BackupScript=Join-Path $PSScriptRoot 'backup.py'
if(!(Test-Path -LiteralPath $PythonExe) -or !(Test-Path -LiteralPath $BackupScript)){throw 'Revisa las rutas de Python y del proyecto.'}
$Action=New-ScheduledTaskAction -Execute $PythonExe -Argument ('"{0}" run' -f $BackupScript) -WorkingDirectory $ProjectRoot
$Triggers=@(New-ScheduledTaskTrigger -AtStartup)
foreach($Hour in @('08:00','12:00','16:00','18:00')){$Triggers+=New-ScheduledTaskTrigger -Daily -At $Hour}
$Settings=New-ScheduledTaskSettingsSet -StartWhenAvailable -MultipleInstances IgnoreNew -ExecutionTimeLimit (New-TimeSpan -Minutes 45) -AllowStartIfOnBatteries -DontStopIfGoingOnBatteries
# S4U runs without an interactive login. USB/local resources only; not a network-share task.
$Principal=New-ScheduledTaskPrincipal -UserId ([System.Security.Principal.WindowsIdentity]::GetCurrent().Name) -LogonType S4U -RunLevel Limited
if(Get-ScheduledTask -TaskName $TaskName -ErrorAction SilentlyContinue){throw 'La tarea ya existe. Revísala antes de sustituirla.'}
Register-ScheduledTask -TaskName $TaskName -Action $Action -Trigger $Triggers -Settings $Settings -Principal $Principal -Description 'Copia local cifrada de POLI Salud con restauración temporal. La copia al USB se realiza manualmente.' | Out-Null
Write-Output 'Tarea creada. El ingeniero debe ejecutar y verificar el primer respaldo bajo esta cuenta.'
