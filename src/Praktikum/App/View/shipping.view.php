<?php /** @var array $orders */ ?>
<?php
$title = 'GearForge - Versandverwaltung';
$subtitle = 'Versandverwaltung';
require 'partials/head.php';
require 'partials/header.php';
require 'partials/navigation.php';
$statusText = [
    2 => 'versandbereit',
    3 => 'unterwegs',
    4 => 'geliefert',
];
?>
<main>
    <section>
        <h2>Versandfertige Bestellungen</h2>
        <?php if (count($orders) === 0): ?>
            <p>Keine versandfertigen Bestellungen.</p>
        <?php else: ?>
            <form action="<?= htmlspecialchars(Router::generateUrl('shipping')) ?>" method="POST">
                <?php foreach ($orders as $order): ?>
                    <fieldset>
                        <legend>
                            Bestellung <?= (int)$order['ordering_id'] ?>:
                            <?= htmlspecialchars($order['address']) ?>
                        </legend>
                        <?php foreach ($statusText as $value => $text): ?>
                            <label>
                                <input type="radio"
                                       name="status[<?= (int)$order['ordering_id'] ?>]"
                                       value="<?= $value ?>"
                                       <?= (int)$order['status'] === $value ? 'checked' : '' ?>>
                                <?= $text ?>
                            </label>
                        <?php endforeach; ?>
                    </fieldset>
                <?php endforeach; ?>
                <button type="submit">Status speichern</button>
            </form>
        <?php endif; ?>
    </section>
</main>
<?php require 'partials/footer.php'; ?>