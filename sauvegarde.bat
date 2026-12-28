@echo off
setlocal
rem === A ADAPTER ===
set "MYSQL_BIN=C:\xampp\mysql\bin"
set "DB=nd_company_grh"
set "DBUSER=root"
set "DEST=%USERPROFILE%\Sauvegardes_GRH"
rem Si la base a un mot de passe : definir la variable Windows MYSQL_PWD
rem =================
cd /d "%~dp0"
for /f %%i in ('powershell -NoProfile -Command "Get-Date -Format yyyy-MM-dd_HH-mm-ss"') do set "DATE_HEURE=%%i"
set "DOSSIER=%DEST%\%DATE_HEURE%"
mkdir "%DOSSIER%" || goto erreur

"%MYSQL_BIN%\mysqldump.exe" -u %DBUSER% --single-transaction --routines --result-file="%DOSSIER%\base.sql" %DB% || goto erreur
robocopy "storage\app" "%DOSSIER%\fichiers" /E /NFL /NDL /NJH /NJS >nul
if errorlevel 8 goto erreur
copy /y ".env" "%DOSSIER%\env.txt" >nul || goto erreur

echo Sauvegarde reussie : %DOSSIER%
if /i not "%~1"=="auto" pause
exit /b 0

:erreur
echo ECHEC de la sauvegarde.
if /i not "%~1"=="auto" pause
exit /b 1
