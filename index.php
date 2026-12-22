<?php

require_once __DIR__ . "/config.php";
require_once __DIR__ . "/src/plantes.php";

$plants = getAllPlants($pdo);

require_once __DIR__ . "/includes/header.php";

?>

<h2>Liste des plantes</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Catégorie</th>
            <th>Prix</th>
            <th>Stock</th>
            <th>Seuil</th>
            <th>Statut</th>
        </tr>
    </thead>

    <tbody>

        <?php foreach ($plants as $plant): ?>

            <tr>
                <td><?= $plant['id'] ?></td>
                <td><?= htmlspecialchars($plant['name']) ?></td>
                <td><?= htmlspecialchars($plant['category']) ?></td>
                <td><?= $plant['price'] ?> DH</td>
                <td><?= $plant['stock'] ?></td>
                <td><?= $plant['alerte'] ?></td>

                <td>
                    <?php if ($plant['stock'] <= $plant['alerte']): ?>

                        Stock critique

                    <?php else: ?>

                        Stock normal

                    <?php endif; ?>
                </td>
            </tr>

        <?php endforeach; ?>

    </tbody>
</table>

<?php require_once __DIR__ . "/includes/footer.php"; ?>