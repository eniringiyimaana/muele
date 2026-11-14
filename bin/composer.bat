@echo off
:: Wrapper to run Composer with the correct PHP CLI ini for XAMPP lite
set COMPOSER_HOME=c:\xampp_lite_8_5\apps\php\composer\home
set COMPOSER_CACHE_DIR=c:\xampp_lite_8_5\tmp\composer\cache
"c:\xampp_lite_8_5\apps\php\php.exe" -c c:/xampp_lite_8_5/www/muele/php-cli.ini "c:\xampp_lite_8_5\apps\php\composer\composer.phar" %*