<?php
declare(strict_types=1);

require_once 'App/Core/BaseModel.php';

class ArticleModel extends BaseModel
{
    /**
     * Read - alle Artikel aus der Datenbank holen.
     *
     * @return array
     */
    public function getAll(): array
    {
        $sql = "SELECT article_id, name, picture, price FROM article ORDER BY article_id";
        $result = $this->db->query($sql);

        if ($result === false) {
            throw new Exception('Fehler beim Laden der Artikel: ' . $this->db->error);
        }

        $articles = [];
        while ($row = $result->fetch_assoc()) {
            $articles[] = $row;
        }
        $result->free();

        return $articles;
    }
}