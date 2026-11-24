<!DOCTYPE html>
<html lang="de">

<?php $seitentitel = "GearForge Bestellseite";
$untertitel = "Dein Shop für Gaming-Zubehör";
require __DIR__ . '/partials/head.php'; ?>

<body>

    <?php require __DIR__ . '/partials/header.php'; ?>

    <?php require __DIR__ . '/partials/nav.php'; ?>

    <main>

        <section>
            <h2>Unsere Produkte</h2>

            <div class="produkte">

                <article>
                    <h3>Gaming Maus</h3>

                    <img src="images/Gaming_Maus.png"
                         alt="Gaming Maus Produktbild"
                         width="150">

                    <p>Preis: 12,99 €</p>
                </article>

                <article>
                    <h3>Mechanische Tastatur</h3>

                    <img src="images/Tastatur.png"
                         alt="Mechanische Tastatur Produktbild"
                         width="150">

                    <p>Preis: 11,99 €</p>
                </article>

                <article>
                    <h3>Gaming Headset</h3>

                    <img src="images/Gaming_Headset.png"
                         alt="Gaming Headset Produktbild"
                         width="150">

                    <p>Preis: 14,99 €</p>
                </article>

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

                    <select id="warenkorb"
                            name="warenkorb[]"
                            multiple
                            size="3"
                            required>

                        <option value="1">Gaming Maus</option>
                        <option value="2">Mechanische Tastatur</option>
                        <option value="3">Gaming Headset</option>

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
