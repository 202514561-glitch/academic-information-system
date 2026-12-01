
@echo off
title Academic Information System Launcher
setlocal

echo ==========================================
echo       ACADEMIC INFORMATION SYSTEM
echo ==========================================
echo.

REM Get AIS directory automatically
set "AIS_DIR=%~dp0"
cd /d "%AIS_DIR%"

REM Find PHP executable
if exist "%AIS_DIR%tools\php\php.exe" (
    set "PHP_EXE=%AIS_DIR%tools\php\php.exe"
    goto PHP_FOUND
)

if exist "%AIS_DIR%php\php.exe" (
    set "PHP_EXE=%AIS_DIR%php\php.exe"
    goto PHP_FOUND
)

if exist "C:\php-8.5.11\php.exe" (
    set "PHP_EXE=C:\php-8.5.11\php.exe"
    goto PHP_FOUND
)

where php.exe >nul 2>&1
if not errorlevel 1 (
    for /f "delims=" %%I in ('where php.exe') do (
        set "PHP_EXE=%%I"
        goto PHP_FOUND
    )
)

echo ERROR: PHP was not found!
pause
exit /b 1

:PHP_FOUND

echo PHP FOUND:
echo %PHP_EXE%
echo.

REM Check server.php
if not exist "%AIS_DIR%server.php" (
    echo ERROR: server.php was not found!
    pause
    exit /b 1
)

REM Check if port 3000 is already occupied
powershell -NoProfile -Command "if (Test-NetConnection 127.0.0.1 -Port 3000 -InformationLevel Quiet) { exit 0 } else { exit 1 }"

if not errorlevel 1 (
    echo AIS server is already running on port 3000.
    goto OPEN_BROWSER
)

echo Starting AIS PHP Server...

REM Open server in a separate CMD window and keep it open
start "AIS PHP Server" /D "%AIS_DIR%" cmd /k ""%PHP_EXE%" -S 127.0.0.1:3000 -t "%AIS_DIR%" "%AIS_DIR%server.php""

echo Waiting for PHP server...

timeout /t 3 /nobreak >nul

:OPEN_BROWSER

echo Opening AIS in your browser...
start "" "http://127.0.0.1:3000/"

echo.
echo ==========================================
echo          AIS LAUNCHER FINISHED
echo ==========================================
echo.
echo PHP Server: 127.0.0.1:3000
echo Keep the AIS PHP Server window open.
echo.
pause

endlocal
