<?php

declare(strict_types=1);

require_once __DIR__ . '/Database.php';

$database = new Database();
$pdo = $database->getConnection();

// Input simulasi serangan SQL Injection
$inputJudulJahil = "' OR '1'='1";

echo "=== 1. VERSI RENTAN (String Concatenation) ===\n";
$sqlRentan = "SELECT id, judul, penulis FROM buku WHERE judul = '{$inputJudulJahil}'";
echo "Query yang terbentuk: {$sqlRentan}\n";
$hasilRentan = $pdo->query($sqlRentan)->fetchAll();
echo "Jumlah baris terambil (seluruh tabel ikut keluar!): " . count($hasilRentan) . "\n\n";

echo "=== 2. VERSI AMAN (PDO Prepared Statement) ===\n";
$sqlAman = "SELECT id, judul, penulis FROM buku WHERE judul = :judul";
echo "Query template: {$sqlAman} dengan parameter :judul = '{$inputJudulJahil}'\n";
$stmtAman = $pdo->prepare($sqlAman);
$stmtAman->execute(['judul' => $inputJudulJahil]);
$hasilAman = $stmtAman->fetchAll();
echo "Jumlah baris terambil (input diperlakukan sebagai string literal): " . count($hasilAman) . "\n";
