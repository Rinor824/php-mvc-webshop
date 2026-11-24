
<!DOCTYPE html>
<html lang="de">

<?php $seitentitel = "GearForge Kunde";
$untertitel = "Meine Bestellung";
require __DIR__ . '/partials/head.php'; ?>

<body>
    <?php require __DIR__ . '/partials/header.php'; ?>

    <?php require __DIR__ . '/partials/nav.php'; ?>

    <main>
        <section>
            <h2>Bestellstatus</h2>
            <p>Hier siehst du den aktuellen Status deiner Produkte.</p>

            <div class="bestellungen">

                <article class="product-card">
                    <h3>Gaming Maus</h3>
                    <img src="images/Gaming_Maus.png"
                         alt="Gaming Maus"
                         width="150">
                    <p>Status: In Bearbeitung</p>
                </article>

                <article class="product-card">
                    <h3>Mechanische Tastatur</h3>
                    <img src="images/Tastatur.png"
                         alt="Mechanische Tastatur"
                         width="150">
                    <p>Status: Versandt</p>
                </article>

                <article class="product-card">
                    <h3>Gaming Headset</h3>
                    <img src="images/Gaming_Headset.png"
                         alt="Gaming Headset"
                         width="150">
                    <p>Status: Geliefert</p>
                </article>

            </div>
        </section>
    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
