@echo off
setlocal
rem === A ADAPTER (comme dans sauvegarde.bat) ===
set "MYSQL_BIN=C:\xampp\mysql\bin"
set "DB=nd_company_grh"
set "DBUSER=root"
rem =============================================
cd /d "%~dp0"
set "SOURCE=%~1"
if "%SOURCE%"=="" set /p "SOURCE=Dossier de la sauvegarde a restaurer : "
if not exist "%SOURCE%\base.sql" (echo base.sql introuvable. & pause & exit /b 1)

echo ATTENTION : la base %DB% sera REMPLACEE par cette sauvegarde.
set /p "REPONSE=Tapez OUI pour continuer : "
if /i not "%REPONSE%"=="OUI" exit /b 0

echo Sauvegarde de securite de l'etat actuel...
call "%~dp0sauvegarde.bat" auto || (echo Restauration annulee. & pause & exit /b 1)

"%MYSQL_BIN%\mysql.exe" -u %DBUSER% -e "DROP DATABASE IF EXISTS %DB%; CREATE DATABASE %DB% CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" || goto erreur
"%MYSQL_BIN%\mysql.exe" -u %DBUSER% --default-character-set=utf8mb4 %DB% < "%SOURCE%\base.sql" || goto erreur
robocopy "%SOURCE%\fichiers" "storage\app" /E /NFL /NDL /NJH /NJS >nul
if errorlevel 8 goto erreur

echo Restauration terminee. Le fichier env.txt n'est pas restaure automatiquement.
pause
exit /b 0

:erreur
echo ECHEC de la restauration. Utilisez la sauvegarde de securite faite a l'instant.
pause
exit /b 1
