
php artisan make:filament-user
php artisan import:clientes
php artisan facturas:generar
//configurar el cronjob en el SO 

crontab -e
* * * * * cd /Users/nlb/Library/CloudStorage/OneDrive-IBM/root/personal/nicolas/amazon-adminitration && php artisan schedule:run >> /dev/null 2>&1

amazontelecomunicacionesneiva@gmail.com