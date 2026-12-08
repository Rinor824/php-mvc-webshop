<?php
declare(strict_types=1);

require_once 'App/Core/BaseController.php';
require_once 'App/Model/OrderingModel.php';

class WarehouseController extends BaseController
{
    public function processData(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        // Kommt an als: [ordered_article_id => neuer Status]
        $statuses = (array)($_POST['status'] ?? []);
        $model = new OrderingModel();

        foreach ($statuses as $orderedArticleId => $status) {
            $status = (int)$status;
            // Das Lager darf nur 0, 1 oder 2 setzen
            if ($status >= 0 && $status <= 2) {
                $model->updateItemStatus((int)$orderedArticleId, $status);
            }
        }

        // PRG: zurück auf die Lagerseite
        header('Location: ' . Router::generateUrl('warehouse'));
        exit;
    }

    private function getData(): array
    {
        $model = new OrderingModel();
        return $model->getItemsForWarehouse();
    }

    public function generateResponse(): void
    {
        $items = $this->getData();
        $this->renderHtml('App/View/warehouse.view.php', ['items' => $items]);
    }

    public function handleRequest(): void
    {
        $this->processData();
        $this->generateResponse();
    }
}