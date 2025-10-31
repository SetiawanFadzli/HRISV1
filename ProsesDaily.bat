echo start @ %date% %time%  >> D:\logKeico\logatt.txt
start "Proses Automatic Daily Keico" "F:\Xampp7\php\php.exe" -f F:\Xampp7\htdocs\hrms_rider\proses_daily.php
echo end @ %date% %time%    >> D:\logKeico\logatt.txt