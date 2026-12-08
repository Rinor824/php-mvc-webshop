<?php
declare(strict_types=1);

require_once 'App/Core/BaseController.php';
require_once 'App/Model/OrderingModel.php';

class ShippingController extends BaseController
{
    public function processData(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        // Kommt an als: [ordering_id => neuer Status]
        $statuses = (array)($_POST['status'] ?? []);
        $model = new OrderingModel();

        foreach ($statuses as $orderingId => $status) {
            $status = (int)$status;
            if ($status === 4) {
                $model->delete((int)$orderingId);
            } elseif ($status === 2 || $status === 3) {
                $model->updateOrderStatus((int)$orderingId, $status);
            }
        }

        // PRG: zurück auf die Versandseite
        header('Location: ' . Router::generateUrl('shipping'));
        exit;
    }

    private function getData(): array
    {
        $model = new OrderingModel();
        return $model->getOrdersForShipping();
    }

    public function generateResponse(): void
    {
        $orders = $this->getData();
        $this->renderHtml('App/View/shipping.view.php', ['orders' => $orders]);
    }

    public function handleRequest(): void
    {
        $this->processData();
        $this->generateResponse();
    }
}