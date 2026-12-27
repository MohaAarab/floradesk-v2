
<?php

session_start();

require_once __DIR__ . "/config.php";
require_once __DIR__ . "/src/commandes.php";

$orders = getAllOrders($pdo);

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

require_once __DIR__ . "/includes/header.php";

?>

<header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">

    <div>
        <h1 class="text-2xl xl:text-[28px] font-semibold tracking-tight">
            Commandes
        </h1>

        <p class="mt-1 text-brand/75">
            Suivez les commandes et les ventes de votre pépinière.
        </p>
    </div>

</header>

<?php if ($flash): ?>

    <div role="alert"
         class="mb-5 rounded-lg p-4 <?= $flash['type'] === 'success'
             ? 'bg-green-50 border border-green-200 text-green-800'
             : 'bg-red-50 border border-red-200 text-red-800' ?>">

        <?= htmlspecialchars($flash['message']) ?>

    </div>

<?php endif; ?>

<section class="bg-white border border-line rounded-card overflow-hidden">

    <div class="flex items-center justify-between p-4 border-b border-line">

        <h2 class="text-lg font-semibold">
            Liste des commandes
        </h2>

        <span class="text-brand/75 text-xs">
            <?= count($orders) ?> commandes
        </span>

    </div>

    <div class="overflow-x-auto">

        <table class="w-full text-left whitespace-nowrap">

            <thead class="bg-sage">

                <tr>
                    <th class="px-4 py-3 font-medium">N°</th>
                    <th class="px-4 py-3 font-medium">Client</th>
                    <th class="px-4 py-3 font-medium">Date</th>
                    <th class="px-4 py-3 font-medium">Statut</th>
                    <th class="px-4 py-3 font-medium">Total</th>
                    <th class="px-4 py-3 font-medium">Actions</th>
                </tr>

            </thead>

            <tbody class="divide-y divide-line">

                <?php foreach ($orders as $order): ?>

                    <tr class="hover:bg-background transition-colors">

                        <td class="px-4 py-4 font-semibold">
                            #<?= htmlspecialchars((string)$order['id']) ?>
                        </td>

                        <td class="px-4 py-4">
                            <?= htmlspecialchars($order['client_name']) ?>
                        </td>

                        <td class="px-4 py-4">
                            <?= htmlspecialchars($order['date']) ?>
                        </td>

                        <td class="px-4 py-4">

                            <?php if ($order['status'] === 'delivered'): ?>

                                <span class="bg-green-100 text-green-800 px-3 py-1 rounded-md text-xs font-medium">
                                    Livrée
                                </span>

                            <?php elseif ($order['status'] === 'pending'): ?>

                                <span class="bg-amber-100 text-amber-800 px-3 py-1 rounded-md text-xs font-medium">
                                    En attente
                                </span>

                            <?php else: ?>

                                <span class="bg-red-100 text-red-800 px-3 py-1 rounded-md text-xs font-medium">
                                    Annulée
                                </span>

                            <?php endif; ?>

                        </td>

                        <td class="px-4 py-4 tabular-nums font-medium">
                            <?= htmlspecialchars(number_format((float)$order['total'], 2, ',', ' ')) ?> DH
                        </td>

                        <td class="px-4 py-4">

                            <a
                                href="commande-details.php?id=<?= (int)$order['id'] ?>"
                                class="inline-flex items-center gap-2 bg-sage hover:bg-brand hover:text-white rounded-lg px-3 py-2 transition-colors"
                            >

                                <i data-lucide="eye" class="size-4"></i>
                                Détails

                            </a>

                        </td>

                    </tr>

                <?php endforeach; ?>

                <?php if (empty($orders)): ?>

                    <tr>
                        <td colspan="6" class="text-center py-12 text-brand/75">
                            Aucune commande trouvée.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</section>

<?php require_once __DIR__ . "/includes/footer.php"; ?>
