<?php
/**
 * Script de seed - Création/mise à jour de l'admin par défaut
 * Exécuter une fois APRÈS l'import de schema.sql
 * Commande : php database/seed.php
 * 
 * Définit le mot de passe Admin123! pour admin@senreservation.com
 */

$config = require __DIR__ . '/../config/database.php';
$dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', $config['host'], $config['dbname'], $config['charset']);

try {
    $pdo = new PDO($dsn, $config['username'], $config['password']);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur connexion DB: " . $e->getMessage() . "\n");
}

$password = password_hash('Admin123!', PASSWORD_DEFAULT);
$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute(['admin@senreservation.com']);

if ($stmt->fetch()) {
    $pdo->prepare("UPDATE users SET password = ? WHERE email = 'admin@senreservation.com'")->execute([$password]);
    echo "Mot de passe admin mis à jour.\n";
} else {
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'admin')");
    $stmt->execute(['Administrateur', 'admin@senreservation.com', $password]);
    echo "Admin créé: admin@senreservation.com / Admin123!\n";
}
