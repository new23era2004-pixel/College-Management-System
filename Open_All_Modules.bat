@echo off
title College System Launcher
echo Starting XAMPP Services...
echo Make sure XAMPP is installed in C:\xampp
start "" "C:\xampp\xampp_start.exe"

echo Waiting for services to initialize...
timeout /t 3 /nobreak >nul

echo Opening browser to all modules...

:: Open Admin Login/Dashboard
start "" "http://localhost/prac-9/index.php"
:: Open Students
start "" "http://localhost/prac-9/students.php"
:: Open Teachers
start "" "http://localhost/prac-9/teachers.php"
:: Open Courses
start "" "http://localhost/prac-9/courses.php"
:: Open Leave Applications
start "" "http://localhost/prac-9/apply_leave.php"

exit
