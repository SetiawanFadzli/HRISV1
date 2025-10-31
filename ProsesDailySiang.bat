echo start @ %date% %time%  >> D:\logKeico\log.txt
start "Proses Automatic Daily Keico" "D:\XAMPP\php\php.exe" -f D:\XAMPP\htdocs\hrms_rider\proses_daily_siang.php
echo end @ %date% %time%    >> D:\logKeico\log.txt