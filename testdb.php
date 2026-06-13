<?php
require 'config.php';

try {
    $db = getDB();
    echo "Koneksi berhasil!";
} catch (Exception $e) {
    echo $e->getMessage();
}