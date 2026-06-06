@echo off
set XAMPP_DIR=

if exist "C:\xampp\htdocs" set XAMPP_DIR=C:\xampp
if exist "D:\xampp\htdocs" set XAMPP_DIR=D:\xampp
if exist "E:\xampp\htdocs" set XAMPP_DIR=E:\xampp
if exist "F:\xampp\htdocs" set XAMPP_DIR=F:\xampp

if "%XAMPP_DIR%"=="" (
    echo Khong tim thay thu muc htdocs cua XAMPP tai C:, D:, E: hoac F:.
    pause
    exit /b
)

set TARGET=%XAMPP_DIR%\htdocs\EduSafeAI

if not exist "%TARGET%" (
    mkdir "%TARGET%"
)

copy /Y index.php "%TARGET%\"
copy /Y public_survey.php "%TARGET%\"
copy /Y report.php "%TARGET%\"
copy /Y safety_map.php "%TARGET%\"
copy /Y peer_support.php "%TARGET%\"
copy /Y parent_report.php "%TARGET%\"
copy /Y admin_login.php "%TARGET%\"
copy /Y admin_dashboard.php "%TARGET%\"
copy /Y logout.php "%TARGET%\"
copy /Y session_config.php "%TARGET%\"
copy /Y config.php "%TARGET%\"
copy /Y style.css "%TARGET%\"
copy /Y database.sql "%TARGET%\"
xcopy /E /I /Y auth "%TARGET%\auth"
xcopy /E /I /Y admin "%TARGET%\admin"
xcopy /E /I /Y student "%TARGET%\student"
xcopy /E /I /Y api "%TARGET%\api"
xcopy /E /I /Y includes "%TARGET%\includes"
xcopy /E /I /Y img "%TARGET%\img"
xcopy /E /I /Y assets "%TARGET%\assets"
xcopy /E /I /Y database "%TARGET%\database"
xcopy /E /I /Y storage "%TARGET%\storage"

echo Da copy file vao %TARGET%
echo Mo XAMPP va bat Apache + MySQL neu chua bat.
echo Database se duoc tu khoi tao khi mo website.
pause
