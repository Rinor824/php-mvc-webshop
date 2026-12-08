<?php
declare(strict_types=1);

require_once 'App/Core/BaseController.php';
require_once 'App/Model/ArticleModel.php';
require_once 'App/Core/DebugHelper.php';
require_once 'App/Model/OrderingModel.php';

class OrderController extends BaseController
{
    public function processData(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        // Eingaben auslesen und bereinigen
        $address = trim((string)($_POST['lieferadresse'] ?? ''));
        $articleIds = array_map('intval', (array)($_POST['warenkorb'] ?? []));

        // Prüfen: Adresse und mindestens ein Artikel nötig
        if ($address === '' || count($articleIds) === 0) {
            header('Location: ' . Router::generateUrl('order') . '?message=error');
            exit;
        }

        // Speichern über das Model
        $model = new OrderingModel();
        $orderingId = $model->create($address, $articleIds);

        // PRG: Weiterleiten auf die Kundenseite
        header('Location: ' . Router::generateUrl('customer') . '?id=' . $orderingId);
        exit;
    }

    private function getData(): array
    {
        $model = new ArticleModel();
        return $model->getAll();
    }

    public function generateResponse(): void
    {
        $products = $this->getData();
        $this->renderHtml('App/View/order.view.php', ['products' => $products]);
    }

    public function handleRequest(): void
    {
        $this->processData();
        $this->generateResponse();
    }
}