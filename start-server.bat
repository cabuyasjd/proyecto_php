@echo off
REM Script para iniciar el servidor de desarrollo de Laravel
REM Asegúrate de que XAMPP esté corriendo con Apache y MySQL

echo ======================================
echo   Sistema de Gestion de Productos
echo   Laravel Development Server
echo ======================================
echo.

REM Cambiar al directorio del proyecto
cd c:\xampp\htdocs\proyecto_php

echo Verificando dependencias...
C:\xampp\php\php.exe -v > nul 2>&1
if errorlevel 1 (
    echo ERROR: PHP no encontrado
    pause
    exit /b 1
)

echo PHP encontrado correctamente.
echo.

echo Iniciando servidor de desarrollo en http://localhost:8000
echo Presiona CTRL+C para detener el servidor
echo.

REM Iniciar el servidor
C:\xampp\php\php.exe artisan serve

pause
