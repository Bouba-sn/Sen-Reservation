<?php
/**
 * Script pour générer le hash du mot de passe admin
 * Exécuter: php database/generate_hash.php
 */
echo password_hash('Admin123!', PASSWORD_DEFAULT);
