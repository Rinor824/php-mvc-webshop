<?php
declare(strict_types=1);

require_once 'App/Core/BaseController.php';
require_once 'App/Model/OrderingModel.php';

class CustomerController extends BaseController
{
    public function processData(): void
    {
        // Der Kunde schickt hier kein Formular ab, also gibt es nichts zu tun
    }

    private function getData(): array
    {
        $orderingId = (int)($_GET['id'] ?? 0);
        if ($orderingId <= 0) {
            return [];
        }

        $model = new OrderingModel();
        return $model->getItems($orderingId);
    }

    public function generateResponse(): void
    {
        $items = $this->getData();
        $this->renderHtml('App/View/customer.view.php', ['items' => $items]);
    }

    public function handleRequest(): void
    {
        $this->processData();
        $this->generateResponse();
    }
}