<?php

// Kept for projects that included this file by hand. Composer's autoloader (vendor/autoload.php) already loads every
// class through PSR-4, so requiring this file is no longer needed; it only adds the same loader for setups without
// Composer's autoloader.
spl_autoload_register(static function (string $class): void {
    if (strncmp($class, 'MeetHourApp\\', 12) !== 0) {
        return;
    }
    $file = __DIR__ . '/MeetHourApp/' . str_replace('\\', '/', substr($class, 12)) . '.php';
    if (is_file($file)) {
        require_once $file;
    }
});
