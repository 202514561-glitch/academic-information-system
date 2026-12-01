
@echo off
title Academic Information System
setlocal

echo ==========================================
echo       ACADEMIC INFORMATION SYSTEM
echo ==========================================
echo.

REM FIXED AIS PROJECT DIRECTORY
set "AIS_DIR=E:\Academic-Information-System\AIS"

REM FIXED PHP EXECUTABLE
set "PHP_EXE=C:\php-8.5.11\php.exe"

REM CHECK PROJECT DIRECTORY
if not exist "%AIS_DIR%\server.php" (
    echo ERROR: server.php not found!
    echo Directory: %AIS_DIR%
    pause
    exit /b 1
)

REM CHECK PHP
if not exist "%PHP_EXE%" (
    echo ERROR: PHP executable not found!
    echo PHP: %PHP_EXE%
    pause
    exit /b 1
)

echo PHP Version:
"%PHP_EXE%" -v
echo.

echo Checking port 3000...

REM CHECK IF SERVER IS ALREADY RUNNING
powershell -NoProfile -Command "if (Test-NetConnection 127.0.0.1 -Port 3000 -InformationLevel Quiet) { exit 0 } else { exit 1 }"

if not errorlevel 1 (
    echo AIS server is already running!
    goto OPEN_BROWSER
)

echo Starting AIS PHP Server...
echo.

REM START PHP SERVER IN A SEPARATE WINDOW
start "AIS PHP Server" /D "%AIS_DIR%" cmd /k ""%PHP_EXE%" -S 127.0.0.1:3000 -t "%AIS_DIR%" "%AIS_DIR%\server.php""

echo Waiting for server...
timeout /t 5 /nobreak >nul

:OPEN_BROWSER

REM OPEN BROWSER
echo Opening AIS...
start "" "http://127.0.0.1:3000/"

echo.
echo ==========================================
echo          AIS IS RUNNING
echo ==========================================
echo.
echo Server: http://127.0.0.1:3000/
echo Keep the AIS PHP Server window open.
echo.

pause
endlocal
