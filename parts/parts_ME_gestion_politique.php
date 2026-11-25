<?php

?>

<section class="gestion-politique">

    <h2>Gestion politique</h2>

    <?php require __DIR__ . '/parts_ME_gestion_partis.php'; ?>

    <?php if (
        !empty(array_intersect($roles, ['MINISTERE', 'TRIBUNAL', 'MAINTENANCE']))
    ): ?>

        <?php require __DIR__ . '/parts_ME_gestion_groupes.php'; ?>

    <?php endif; ?>

</section>