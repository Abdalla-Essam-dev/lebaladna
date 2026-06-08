<?php
  

define('DB_HOST',    'localhost');
define('DB_NAME',    'lebaladna_db');
define('DB_USER',    'root');      
define('DB_PASS',    '');           
define('DB_CHARSET', 'utf8mb4');

define('APP_NAME',    'Lebaladna Survey Helper');
define('APP_URL',     'http://localhost/lebaladna');
define('APP_VERSION', '1.0.0');


define('SESSION_LIFETIME', 3600); 


define('UPLOAD_DIR',    __DIR__ . '/../uploads/');
define('EXPORT_DIR',    __DIR__ . '/../exports/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); 


date_default_timezone_set('Africa/Cairo');
