<?php
require_once __DIR__ . '/../../data/config/database.php';
require_once __DIR__ . '/../config/menus.php';

class Visite
{
    private PDO $pdo;

    public function __construct() // Injection direct du slug via le constructeur
    {
        $this->pdo = getConnexion(); // Connexion a la base de données

    }

    public function SessionSave(string $session_hash): bool
    {
        try {

            $stmt = $this->pdo->prepare("INSERT INTO session (session_hash, last_activity) VALUES (:session_hash, NOW()) ON DUPLICATE KEY UPDATE last_activity = NOW()");
            $stmt->bindParam(':session_hash', $session_hash);

            $stmt->execute();
            
            return true;
        } catch (PDOException $e) {

            error_log("Erreur de requête SQL : " . $e->getMessage() . "\n", 3, __DIR__ . "/../../var/tmp/erreur.log");

            return false;
        }
    }

    public function CountUsers(): ?int
    {
        try {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) AS user_count FROM session WHERE last_activity >= NOW() - INTERVAL 5 MINUTE");
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            return (int) $result['user_count'];
        } catch (PDOException $e) {

            error_log("Erreur de requête SQL : " . $e->getMessage() . "\n", 3, __DIR__ . "/../../var/tmp/erreur.log");

            return null;
        }
    }

    public function SessionCleanup(): bool
    {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM session WHERE last_activity < NOW() - INTERVAL 15 MINUTE");
            $stmt->execute();

            return true;
        } catch (PDOException $e) {

            error_log("Erreur de requête SQL : " . $e->getMessage() . "\n", 3, __DIR__ . "/../../var/tmp/erreur.log");

            return false;
        }
    }
}
