echo start @ %date% %time%  >> D:\logKeico\log.txt
start "Proses Automatic Daily Keico" "D:\xampp\php\php.exe" -f D:\xampp\htdocs\hrms_rider\proses_daily.php
echo end @ %date% %time%    >> D:\logKeico\log.txt