<?php
require __DIR__ . '/src/db.php';

// Ambil deskripsi dari argumen command line atau default
$desc = $argv[1] ?? 'Link untuk teman';

// Generate token unik
$token = bin2hex(random_bytes(12));

$stmt = $pdo->prepare("INSERT INTO tracking_links (token, description) VALUES (?, ?)");
$stmt->execute([$token, $desc]);

echo "Link siap dibagikan:\n";
echo "http://localhost/track/public/track.php?t={$token}\n";
