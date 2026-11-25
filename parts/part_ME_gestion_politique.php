<?php

?>

<section class="gestion-politique">

    <?php require __DIR__ . '/part_ME_gestion_partis.php'; ?>

    <?php if (
        !empty(array_intersect($roles, ['MINISTERE', 'TRIBUNAL', 'MAINTENANCE']))
    ): ?>

        <?php require __DIR__ . '/part_ME_gestion_groupes.php'; ?>

    <?php endif; ?>

</section>

part_ME_gestion_politique.php <br />