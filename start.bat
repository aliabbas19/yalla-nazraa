@echo off
rem Starts the site on this computer and opens it in the browser.
setlocal EnableExtensions
title Yalla Nazraa
set "SITE=%~dp0"

if not exist "%SITE%includes\launch.php" (
    echo.
    echo   Some files are missing. If you opened this from inside the ZIP file,
    echo   right-click the ZIP, choose "Extract All", then run start.bat again.
    echo.
    pause
    exit /b 1
)

rem Look for PHP: in XAMPP first, then Laragon, WAMP and the PATH.
set "PHP="
for %%F in ("%SITE%..\..\php\php.exe") do if exist "%%~fF" set "PHP=%%~fF"
for %%D in (C D E F G) do if not defined PHP if exist "%%D:\xampp\php\php.exe" set "PHP=%%D:\xampp\php\php.exe"
if not defined PHP for /d %%F in ("C:\laragon\bin\php\php-*") do if exist "%%~F\php.exe" set "PHP=%%~F\php.exe"
if not defined PHP for /d %%F in ("C:\wamp64\bin\php\php*") do if exist "%%~F\php.exe" set "PHP=%%~F\php.exe"
if not defined PHP for %%F in (php.exe) do set "PHP=%%~$PATH:F"

if not defined PHP (
    echo.
    echo   XAMPP is not installed on this computer.
    echo   Install it, then run start.bat again. The steps are in README.html
    echo.
    start "" "%SITE%README.html"
    pause
    exit /b 1
)

rem XAMPP's own settings have paths without a drive letter (\xampp\php\ext),
rem so work from its folder. The site itself can be on any drive.
for %%F in ("%PHP%") do cd /d "%%~dpF"

"%PHP%" -r "exit(PHP_VERSION_ID < 70400 ? 1 : 0);"
if errorlevel 1 (
    echo.
    echo   PHP did not start, or it is older than 7.4.
    echo   Please install the latest XAMPP, then run start.bat again.
    echo.
    pause
    exit /b 1
)

"%PHP%" "%SITE%includes\launch.php"
if errorlevel 1 pause
