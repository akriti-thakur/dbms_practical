@echo off
REM Import the database from SQL file
"C:\xampp\mysql\bin\mysql.exe" -u root < "C:\xampp\htdocs\dbms_practical\database\restaurant_db.sql"

if %errorlevel% equ 0 (
    echo Database setup successful!
) else (
    echo Database setup failed. Make sure MySQL is running.
)
pause
