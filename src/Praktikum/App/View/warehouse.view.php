<?php /** @var array $items */ ?>
<?php
$title = 'GearForge - Lagerverwaltung';
$subtitle = 'Lagerverwaltung';
require 'partials/head.php';
require 'partials/header.php';
require 'partials/navigation.php';
$statusText = [
    0 => 'bestellt',
    1 => 'wird verpackt',
    2 => 'versandbereit',
];
?>
<main>
    <section>
        <h2>Offene Bestellungen</h2>
        <?php if (count($items) === 0): ?>
            <p>Keine offenen Bestellungen.</p>
        <?php else: ?>
            <form action="<?= htmlspecialchars(Router::generateUrl('warehouse')) ?>" method="POST">
                <?php foreach ($items as $item): ?>
                    <fieldset>
                        <legend>
                            Bestellung <?= (int)$item['ordering_id'] ?>:
                            <?= htmlspecialchars($item['name']) ?>
                        </legend>
                        <?php foreach ($statusText as $value => $text): ?>
                            <label>
                                <input type="radio"
                                       name="status[<?= (int)$item['ordered_article_id'] ?>]"
                                       value="<?= $value ?>"
                                       <?= (int)$item['status'] === $value ? 'checked' : '' ?>>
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