<?php
require 'vendor/autoload.php';

echo "--- Diagnostic final ---<br>";
// Vérifie si le dossier src existe à côté de ce fichier
if (is_dir(__DIR__ . '/src')) {
    echo "✅ Dossier src trouvé !<br>";
    // Vérifie le Middleware
    $path = __DIR__ . '/src/Security/AuthMiddleware.php';
    if (file_exists($path)) {
        echo "✅ AuthMiddleware trouvé dans src/Security !<br>";
    } else {
        echo "❌ AuthMiddleware non trouvé dans $path<br>";
        echo "Contenu de src/Security : ";
        print_r(scandir(__DIR__ . '/src/Security'));
    }
} else {
    echo "❌ Dossier src NON TROUVÉ à côté de " . __DIR__ . "<br>";
}

if (class_exists('App\Security\AuthMiddleware')) {
    echo "🚀 L'AUTOLOADER MARCHE !";
} else {
    echo "💀 L'autoloader ne trouve toujours pas la classe.";
}