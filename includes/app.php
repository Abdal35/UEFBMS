<?php
set_exception_handler(function(Throwable $e){
    error_log($e->getMessage());
    http_response_code(500);
    exit('Unable to load the application. Check the database import, configuration and PHP logs.');
});
require __DIR__.'/../config/db.php';
require __DIR__.'/auth.php';
require __DIR__.'/functions.php';
require __DIR__.'/layout.php';
