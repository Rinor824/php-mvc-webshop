<!DOCTYPE html>
<html lang="de">
<?php $seitentitel = "GearForge Bestellseite";
$untertitel = "Dein Shop für Gaming-Zubehör";
$produkte = 
[
    ["id" => 1, "name" => "Gaming Maus", "bild" => "Gaming_Maus.png", "preis" => "12,99"], 
    ["id" => 2, "name" => "Mechanische Tastatur", "bild" => "Tastatur.png", "preis" => "11,99"], 
    ["id" => 3, "name" => "Gaming Headset", "bild" => "Gaming_Headset.png", "preis" => "14,99"],
];
require __DIR__ . '/partials/head.php'; ?>
<body>
    <?php require __DIR__ . '/partials/header.php'; ?>
    <?php require __DIR__ . '/partials/nav.php'; ?>
    <main>
        <section>
            <h2>Unsere Produkte</h2>
            <div class="produkte">
                <?php foreach ($produkte as $produkt): ?>
                    <article>
                        <h3><?= $produkt["name"] ?></h3>
                        <img src="images/<?= $produkt["bild"] ?>" alt="<?= $produkt["name"] ?> Produktbild" width="150">
                        <p>Preis: <?= $produkt["preis"] ?> €</p>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
        <section>
            <h2>Warenkorb</h2>
            <form action="https://echo.hofmann-thomas.de"
                  method="POST">
                <div>
                    <label for="warenkorb">
                        Produkte auswählen:
                    </label>
                    <select id="warenkorb" name="warenkorb[]" multiple size="3" required>
                        <?php foreach ($produkte as $produkt): ?>
                            <option value="<?= $produkt["id"] ?>"> <?= $produkt["name"] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <p>
                    Gesamtpreis: 39,97 €
                </p>
                <div>
                    <label for="lieferadresse">
                        Lieferadresse:
                    </label>
                    <input type="text"
                           id="lieferadresse"
                           name="lieferadresse"
                           placeholder="Straße, Hausnummer, PLZ, Ort"
                           required>
                </div>
                <div>
                    <button type="button">
                        Auswahl löschen
                    </button>
                    <button type="reset">
                        Alles löschen
                    </button>
                    <button type="submit">
                        Bestellung abschicken
                    </button>
                </div>
            </form>
        </section>
    </main>
    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>
</html>