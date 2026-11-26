<?php

/**
 * Root Front Controller untuk deployment di Shared Hosting (mis. public_html/).
 *
 * Meneruskan eksekusi ke public/index.php sehingga:
 * - Konstanta FCPATH tetap mengarah ke folder public/ (untuk assets/, uploads/qris/, uploads/questions/, dll.)
 * - $_SERVER['SCRIPT_NAME'] tetap berada di root ('/index.php'), bukan '/public/index.php'
 */

$publicIndex = __DIR__ . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'index.php';

if (! is_file($publicIndex)) {
    header('HTTP/1.1 503 Service Unavailable.', true, 503);
    echo 'Front controller tidak ditemukan: public/index.php';
    exit(1);
}

require $publicIndex;

