@echo off
setlocal
set "MAILPIT=%~dp0tools\Mailpit\mailpit.exe"

if not exist "%MAILPIT%" (
    echo Mailpit executable not found: "%MAILPIT%"
    exit /b 1
)

start "Mailpit" /D "%~dp0" "%MAILPIT%" --listen 127.0.0.1:8026 --smtp 127.0.0.1:1026
echo Project Mailpit is starting. Open http://127.0.0.1:8026
