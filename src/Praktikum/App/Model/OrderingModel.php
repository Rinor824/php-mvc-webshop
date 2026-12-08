<?php
declare(strict_types=1);

require_once 'App/Core/BaseModel.php';

class OrderingModel extends BaseModel
{
    /**
     * Create - neue Bestellung mit ihren Artikeln speichern.
     *
     * @param string $address    Lieferadresse
     * @param int[]  $articleIds IDs der bestellten Artikel
     * @return int ID der neuen Bestellung
     */
    public function create(string $address, array $articleIds): int
    {
        // Bestellung anlegen
        $stmt = $this->db->prepare("INSERT INTO ordering (address) VALUES (?)");
        $stmt->bind_param('s', $address);
        $stmt->execute();
        $orderingId = $this->db->insert_id;
        $stmt->close();

        // Jeden Artikel einzeln eintragen, Status 0 = bestellt
        $stmt = $this->db->prepare("INSERT INTO ordered_article (ordering_id, article_id, status) VALUES (?, ?, 0)");
        foreach ($articleIds as $articleId) {
            $stmt->bind_param('ii', $orderingId, $articleId);
            $stmt->execute();
        }
        $stmt->close();

        return $orderingId;
    }
    
    /**
     * Read - alle Artikel einer Bestellung mit Name und Status.
     *
     * @param int $orderingId Nummer der Bestellung
     * @return array Liste mit name und status
     */
    public function getItems(int $orderingId): array
    {
        $sql = "SELECT a.name, oa.status
                FROM ordered_article oa
                JOIN article a ON oa.article_id = a.article_id
                WHERE oa.ordering_id = ?
                ORDER BY oa.ordered_article_id";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $orderingId);
        $stmt->execute();
        $result = $stmt->get_result();

        $items = [];
        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }
        $stmt->close();

        return $items;
    }

    /**
     * Read - alle Artikel, die das Lager noch bearbeiten muss.
     */
    public function getItemsForWarehouse(): array
    {
        $sql = "SELECT oa.ordered_article_id, oa.ordering_id, oa.status, a.name
                FROM ordered_article oa
                JOIN article a ON oa.article_id = a.article_id
                WHERE oa.status <= 2
                ORDER BY oa.ordering_id, oa.ordered_article_id";

        $result = $this->db->query($sql);
        if ($result === false) {
            throw new Exception('Fehler beim Laden: ' . $this->db->error);
        }

        $items = [];
        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }
        $result->free();

        return $items;
    }

    /**
     * Update - Status eines einzelnen bestellten Artikels ändern.
     */
    public function updateItemStatus(int $orderedArticleId, int $status): void
    {
        $stmt = $this->db->prepare("UPDATE ordered_article SET status = ? WHERE ordered_article_id = ?");
        $stmt->bind_param('ii', $status, $orderedArticleId);
        $stmt->execute();
        $stmt->close();
    }

    /**
     * Read - Bestellungen, bei denen alle Artikel mindestens versandbereit sind.
     */
    public function getOrdersForShipping(): array
    {
        $sql = "SELECT o.ordering_id, o.address, MIN(oa.status) AS status
                FROM ordering o
                JOIN ordered_article oa ON o.ordering_id = oa.ordering_id
                GROUP BY o.ordering_id, o.address
                HAVING MIN(oa.status) >= 2
                ORDER BY o.ordering_id";

        $result = $this->db->query($sql);
        if ($result === false) {
            throw new Exception('Fehler beim Laden: ' . $this->db->error);
        }

        $orders = [];
        while ($row = $result->fetch_assoc()) {
            $orders[] = $row;
        }
        $result->free();

        return $orders;
    }

    /**
     * Update - Status aller Artikel einer Bestellung ändern.
     */
    public function updateOrderStatus(int $orderingId, int $status): void
    {
        $stmt = $this->db->prepare("UPDATE ordered_article SET status = ? WHERE ordering_id = ?");
        $stmt->bind_param('ii', $status, $orderingId);
        $stmt->execute();
        $stmt->close();
    }

    /**
     * Delete - Bestellung löschen (ihre Artikel werden automatisch mitgelöscht).
     */
    public function delete(int $orderingId): void
    {
        $stmt = $this->db->prepare("DELETE FROM ordering WHERE ordering_id = ?");
        $stmt->bind_param('i', $orderingId);
        $stmt->execute();
        $stmt->close();
    }
}