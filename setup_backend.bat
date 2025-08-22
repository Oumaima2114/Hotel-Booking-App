@echo off
echo Copying backend files to XAMPP htdocs...
xcopy /E /I /Y backend C:\xampp\htdocs\hotel_booking_app\backend
echo Done!
echo.
echo Please make sure XAMPP is installed and running.
echo Then open http://localhost/phpmyadmin to set up the database.
pause
