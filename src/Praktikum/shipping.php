
<!DOCTYPE html>
<html lang="de">

<?php $seitentitel = "GearForge Versand";
$untertitel = "Versandverwaltung";
require __DIR__ . '/partials/head.php'; ?>

<body>
    <?php require __DIR__ . '/partials/header.php'; ?>

    <?php require __DIR__ . '/partials/nav.php'; ?>

    <main>
        <section>
            <h2>Versandfertige Bestellungen</h2>
            <p>Hier können Bestellungen für den Versand bearbeitet werden.</p>

            <article class="versand-card">

                <h3>Bestellung #1001</h3>

                <p><strong>Produkte:</strong> Gaming Maus, Mechanische Tastatur</p>
                <p><strong>Lieferadresse:</strong> Musterstraße 1, Darmstadt</p>
                <p><strong>Gesamtpreis:</strong> 24,98 €</p>

                <form action="https://echo.hofmann-thomas.de"
                      method="POST">

                    <input type="hidden"
                           name="bestellnummer"
                           value="1001">

                    <fieldset>
                        <legend>Lieferstatus</legend>

                        <label>
                            <input type="radio"
                                   name="lieferstatus"
                                   value="versandbereit"
                                   checked>
                            Versandbereit
                        </label>

                        <label>
                            <input type="radio"
                                   name="lieferstatus"
                                   value="unterwegs">
                            Unterwegs
                        </label>

                        <label>
                            <input type="radio"
                                   name="lieferstatus"
                                   value="zugestellt">
                            Zugestellt
                        </label>

                    </fieldset>

                    <button type="submit">
                        Versandstatus aktualisieren
                    </button>

                </form>

            </article>

        </section>
    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>

</body>
</html>
