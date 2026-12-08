<?php /** @var array $items */ ?>
<?php
$title = 'GearForge - Meine Bestellung';
$subtitle = 'Meine Bestellung';
require 'partials/head.php';
require 'partials/header.php';
require 'partials/navigation.php';
?>
<main>
    <section>
        <h2>Bestellstatus</h2>
        <?php
        $statusText = [
            0 => 'bestellt',
            1 => 'wird verpackt',
            2 => 'versandbereit',
            3 => 'unterwegs',
            4 => 'geliefert',
        ];
        ?>
        <?php if (count($items) === 0): ?>
            <p>Keine Bestellung gefunden.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($items as $item): ?>
                    <li>
                        <?= htmlspecialchars($item['name']) ?>:
                        <?= $statusText[$item['status']] ?? 'unbekannt' ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
</main>
<?php require 'partials/footer.php'; ?>