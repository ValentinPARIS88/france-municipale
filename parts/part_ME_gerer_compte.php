<?php

?>

<section class="gestion-politique">

    <?php require __DIR__ . '/part_ME_gestion_mairie.php'; ?>

    <?php if (
        !empty(array_intersect($roles, ['MAINTENANCE']))
    ): ?>

        <?php require __DIR__ . '/part_ME_gestion_ministere.php'; ?>
        <?php require __DIR__ . '/part_ME_gestion_justice.php'; ?>

    <?php endif; ?>

    <?php require __DIR__ . '/part_ME_gestion_maintenance.php'; ?>

</section>

part_ME_gerer_compte <br />