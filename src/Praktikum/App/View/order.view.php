<?php /** @var array $products */ ?>
<?php
$title = 'GearForge - Bestellung';
require 'partials/head.php';
require 'partials/header.php';
require 'partials/navigation.php';
?>
<main>
    <?php if (($_GET['message'] ?? '') === 'success'): ?>
        <p><strong>Danke! Deine Bestellung wurde gespeichert.</strong></p>
    <?php elseif (($_GET['message'] ?? '') === 'error'): ?>
        <p><strong>Bitte gib eine Adresse ein und wähle mindestens ein Produkt aus.</strong></p>
    <?php endif; ?>
    <section>
        <h2>Unsere Produkte</h2>
        <?php foreach ($products as $product): ?>
            <article>
                <h3><?= htmlspecialchars($product['name']) ?></h3>
                <img src="assets/images/<?= htmlspecialchars($product['picture']) ?>"
                     alt="<?= htmlspecialchars($product['name']) ?>" width="150">
                <p>Preis: <?= number_format($product['price'], 2, ',', '.') ?> €</p>
            </article>
        <?php endforeach; ?>
    </section>

    <section>
        <h2>Warenkorb</h2>
        <form action="<?= htmlspecialchars(Router::generateUrl('order')) ?>" method="POST">
            <label for="warenkorb">Produkte auswählen:</label>
            <select id="warenkorb" name="warenkorb[]" multiple size="3" required>
                <?php foreach ($products as $product): ?>
                    <option value="<?= (int)$product['article_id'] ?>"><?= htmlspecialchars($product['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <p>Gesamtpreis: 0,00 €</p>
            <label for="lieferadresse">Lieferadresse:</label>
            <input type="text" id="lieferadresse" name="lieferadresse" placeholder="Straße, Hausnummer, PLZ, Ort" required>
            <button type="button">Auswahl löschen</button>
            <button type="reset">Alles löschen</button>
            <button type="submit">Bestellung abschicken</button>
        </form>
    </section>
</main>
<?php require 'partials/footer.php'; ?>