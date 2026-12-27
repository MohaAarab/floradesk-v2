<?php

session_start();

require_once __DIR__ . "/config.php";
require_once __DIR__ . "/src/plantes.php";

$plants = getAllPlants($pdo);

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

require_once __DIR__ . "/includes/header.php";

?>

<?php if ($flash): ?>

    <div class="mb-5 rounded-lg p-4
        <?= $flash['type'] === 'success'
            ? 'bg-green-50 border border-green-200 text-green-800'
            : 'bg-red-50 border border-red-200 text-red-800' ?>">

        <?= htmlspecialchars($flash['message']) ?>

    </div>

<?php endif; ?>

<header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">

    <div>
        <h1 class="text-2xl xl:text-[28px] font-semibold tracking-tight">
            Inventaire des plantes
        </h1>

        <p class="mt-1 text-brand/75">
            Gérez les plantes de votre pépinière.
        </p>
    </div>

    <a href="ajouter.php"
       class="inline-flex items-center justify-center gap-2 bg-sage hover:bg-brand hover:text-white rounded-card px-4 py-3 font-medium transition-colors">

        <i data-lucide="plus" class="size-5"></i>
        Ajouter une plante

    </a>

</header>

<section class="bg-white border border-line rounded-card overflow-hidden">

    <div class="flex items-center justify-between p-4 border-b border-line">
        <h2 class="text-lg font-semibold">
            Liste des plantes
        </h2>

        <span class="text-brand/75 text-xs">
            <?= count($plants) ?> références
        </span>
    </div>

    <div class="overflow-x-auto">

        <table class="w-full text-left whitespace-nowrap">

            <thead class="bg-sage">
                <tr>
                    <th class="px-4 py-3 font-medium">ID</th>
                    <th class="px-4 py-3 font-medium">Nom</th>
                    <th class="px-4 py-3 font-medium">Catégorie</th>
                    <th class="px-4 py-3 font-medium">Prix</th>
                    <th class="px-4 py-3 font-medium">Stock</th>
                    <th class="px-4 py-3 font-medium">Seuil</th>
                    <th class="px-4 py-3 font-medium">Statut</th>
                    <th class="px-4 py-3 font-medium">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-line">

                <?php foreach ($plants as $plant): ?>

                    <tr class="hover:bg-background transition-colors">

                        <td class="px-4 py-4">
                            <?= $plant['id'] ?>
                        </td>

                        <td class="px-4 py-4 font-semibold">
                            <?= htmlspecialchars($plant['name']) ?>
                        </td>

                        <td class="px-4 py-4">
                            <?= htmlspecialchars($plant['category']) ?>
                        </td>

                        <td class="px-4 py-4 tabular-nums">
                            <?= number_format($plant['price'], 2, ',', ' ') ?> DH
                        </td>

                        <td class="px-4 py-4">
                            <?= $plant['stock'] ?>
                        </td>

                        <td class="px-4 py-4">
                            <?= $plant['alerte'] ?>
                        </td>

                        <td class="px-4 py-4">

                            <?php if ($plant['stock'] <= $plant['alerte']): ?>

                                <span class="bg-amber-100 text-critical px-3 py-1 rounded-md text-xs font-medium">
                                    Stock critique
                                </span>

                            <?php else: ?>

                                <span class="bg-sage text-brand px-3 py-1 rounded-md text-xs font-medium">
                                    Disponible
                                </span>

                            <?php endif; ?>

                        </td>

                        <td class="px-4 py-4">
                            <a
                                href="modifier.php?id=<?= (int)$plant['id'] ?>"
                                class="inline-flex items-center gap-2 bg-sage hover:bg-brand hover:text-white rounded-lg px-3 py-2 transition-colors"
                            >
                                <i data-lucide="pencil" class="size-4"></i>
                                Modifier
                            </a>
                        </td>
                    </tr>

                <?php endforeach; ?>

                <?php if (empty($plants)): ?>

                    <tr>
                        <td colspan="7" class="text-center py-12 text-brand/75">
                            Aucune plante trouvée.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</section>

<?php require_once __DIR__ . "/includes/footer.php"; ?>
