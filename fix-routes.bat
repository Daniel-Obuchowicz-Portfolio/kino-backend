@echo off
echo Clearing cache...
php bin/console cache:clear

echo.
echo Restarting...
echo Kill the current PHP server (Ctrl+C if running) and run:
echo php -S localhost:8000 -t public

echo.
echo Testing routes...
php bin/console debug:router | findstr reservation

echo.
echo DONE! Routes are registered. Now test in Postman:
echo DELETE http://localhost:8000/api/admin/reservations/1
echo.
pause
