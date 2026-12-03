<?php
// src/ExternalLink.php
declare(strict_types=1);

namespace App;

use PDO;

class ExternalLink
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Retourne tous les liens externes, triés par id.
     *
     * @return array<int, array<string, mixed>>
     */
    public function listAll(): array
    {
        $stmt = $this->db->query(
            "SELECT id, title, url, description, icon
             FROM external_links
             ORDER BY id ASC"
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}