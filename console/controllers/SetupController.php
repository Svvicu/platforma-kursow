<?php

namespace console\controllers;

use Yii;
use yii\console\Controller;
use yii\console\ExitCode;
use yii\helpers\Console;

class SetupController extends Controller
{
    /**
     * Generuje plik .htaccess z limitami 2GB w folderze backend/web/
     */
    public function actionHtaccess()
    {
        // Ścieżka docelowa do backend/web/
        $backendWebPath = Yii::getAlias('@backend/web/.htaccess');

        // Zawartość pliku .htaccess
        $content = "# =========================================================\n"
            . "# WYMUSZENIE WYSOKICH LIMITÓW PRZESYŁANIA WIDEO (2GB)\n"
            . "# Generowane automatycznie przez aplikacje Yii2\n"
            . "# =========================================================\n"
            . "php_value upload_max_filesize 2000M\n"
            . "php_value post_max_size 2000M\n"
            . "php_value memory_limit 512M\n"
            . "php_value max_execution_time 1800\n"
            . "php_value max_input_time 1800\n\n"
            . "# Reguły przyjaznych linków Yii2\n"
            . "RewriteEngine on\n"
            . "RewriteCond %{REQUEST_FILENAME} !-f\n"
            . "RewriteCond %{REQUEST_FILENAME} !-d\n"
            . "RewriteRule . index.php\n";

        // Zapis pliku
        if (file_put_contents($backendWebPath, $content) !== false) {
            $this->stdout("Sukces: Plik .htaccess został pomyślnie wygenerowany w backend/web/!\n", Console::FG_GREEN, Console::BOLD);
            return ExitCode::OK;
        } else {
            $this->stderr("Błąd: Nie udało się zapisać pliku. Sprawdź uprawnienia do folderu.\n", Console::FG_RED, Console::BOLD);
            return ExitCode::UNSPECIFIED_ERROR;
        }
    }
}