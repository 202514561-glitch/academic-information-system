
@echo off
title Academic Information System

echo ==========================================
echo       ACADEMIC INFORMATION SYSTEM
echo ==========================================
echo.

REM Get the AIS folder automatically
set "AIS_DIR=%~dp0"

cd /d "%AIS_DIR%"

REM Find PHP inside the AIS folder first
if exist "%AIS_DIR%tools\php\php.exe" (
    set "PHP_EXE=%AIS_DIR%tools\php\php.exe"
    goto PHP_FOUND
)

if exist "%AIS_DIR%php\php.exe" (
    set "PHP_EXE=%AIS_DIR%php\php.exe"
    goto PHP_FOUND
)

REM Find PHP installed in Windows PATH
where php.exe >nul 2>&1
if not errorlevel 1 (
    for /f "delims=" %%I in ('where php.exe') do (
        set "PHP_EXE=%%I"
        goto PHP_FOUND
    )
)

REM Fallback for your current computer
if exist "C:\php-8.5.11\php.exe" (
    set "PHP_EXE=C:\php-8.5.11\php.exe"
    goto PHP_FOUND
)

echo ERROR: PHP was not found!
echo.
echo Please install PHP or place php.exe inside:
echo AIS\tools\php\
echo.
pause
exit /b 1

:PHP_FOUND

echo PHP Found:
echo %PHP_EXE%
echo.
echo Starting AIS Server...

start "AIS PHP Server" /D "%AIS_DIR%" "%PHP_EXE%" -S 127.0.0.1:3000 -t "%AIS_DIR%" "%AIS_DIR%server.php"

timeout /t 5 /nobreak >nul

echo Opening AIS in browser...
start "" "http://127.0.0.1:3000/"

echo.
echo AIS is running!
echo Keep the PHP Server window open.
echo.
pause
