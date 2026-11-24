
<!DOCTYPE html>
<html lang="de">

<?php $seitentitel = "GearForge Lager";
$untertitel = "Lagerverwaltung";
require __DIR__ . '/partials/head.php'; ?>

<body>
    <?php require __DIR__ . '/partials/header.php'; ?>

    <?php require __DIR__ . '/partials/nav.php'; ?>

    <main>

        <section>
            <h2>Bestellungen bearbeiten</h2>
            <p>
                Hier können die Produkte bearbeitet und
                für den Versand vorbereitet werden.
            </p>

            <form action="https://echo.hofmann-thomas.de"
                  method="POST">

                <div class="lager-produkte">

                    <article class="lager-card">
                        <h3>Gaming Maus</h3>

                        <img src="images/Gaming_Maus.png"
                             alt="Gaming Maus"
                             width="150">

                        <fieldset>
                            <legend>Bearbeitungsstatus</legend>

                            <label>
                                <input type="radio"
                                       name="status_maus"
                                       value="bestellt">
                                Bestellt
                            </label>

                            <label>
                                <input type="radio"
                                       name="status_maus"
                                       value="bearbeitung"
                                       checked>
                                In Bearbeitung
                            </label>

                            <label>
                                <input type="radio"
                                       name="status_maus"
                                       value="verpackt">
                                Verpackt
                            </label>
                        </fieldset>
                    </article>


                    <article class="lager-card">
                        <h3>Mechanische Tastatur</h3>

                        <img src="images/Tastatur.png"
                             alt="Mechanische Tastatur"
                             width="150">

                        <fieldset>
                            <legend>Bearbeitungsstatus</legend>

                            <label>
                                <input type="radio"
                                       name="status_tastatur"
                                       value="bestellt">
                                Bestellt
                            </label>

                            <label>
                                <input type="radio"
                                       name="status_tastatur"
                                       value="bearbeitung"
                                       checked>
                                In Bearbeitung
                            </label>

                            <label>
                                <input type="radio"
                                       name="status_tastatur"
                                       value="verpackt">
                                Verpackt
                            </label>
                        </fieldset>
                    </article>

       
                    <article class="lager-card">
                        <h3>Gaming Headset</h3>

                        <img src="images/Gaming_Headset.png"
                             alt="Gaming Headset"
                             width="150">

                        <fieldset>
                            <legend>Bearbeitungsstatus</legend>

                            <label>
                                <input type="radio"
                                       name="status_headset"
                                       value="bestellt">
                                Bestellt
                            </label>

                            <label>
                                <input type="radio"
                                       name="status_headset"
                                       value="bearbeitung"
                                       checked>
                                In Bearbeitung
                            </label>

                            <label>
                                <input type="radio"
                                       name="status_headset"
                                       value="verpackt">
                                Verpackt
                            </label>
                        </fieldset>
                    </article>

                </div>

                <button type="submit">
                    Status aktualisieren
                </button>

            </form>

        </section>

    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>

</body>
</html>
