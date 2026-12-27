
<?php

session_start();

require_once __DIR__ . "/config.php";
require_once __DIR__ . "/src/commandes.php";

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

if ($id === false || $id === null || $id <= 0) {

    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Identifiant de commande invalide.'
    ];

    header("Location: commandes.php");
    exit;
}

$order = getOrderById($pdo, $id);

if (!$order) {

    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Commande introuvable.'
    ];

    header("Location: commandes.php");
    exit;
}

$items = getOrderItems($pdo, $id);

require_once __DIR__ . "/includes/header.php";

?>

<header class="mb-6">

    <a href="commandes.php"
       class="inline-flex items-center gap-2 text-brand/75 hover:text-brand mb-4">

        <i data-lucide="arrow-left" class="size-4"></i>
        Retour aux commandes

    </a>

    <h1 class="text-2xl xl:text-[28px] font-semibold tracking-tight">
        Commande #<?= htmlspecialchars((string)$order['id']) ?>
    </h1>

    <p class="mt-1 text-brand/75">
        Détails et informations de la commande.
    </p>

</header>

<section class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">

    <div class="bg-white border border-line rounded-card p-5">

        <div class="flex items-center gap-3 mb-4">

            <div class="bg-sage rounded-lg p-3">
                <i data-lucide="user" class="size-6"></i>
            </div>

            <h2 class="text-lg font-semibold">
                Informations client
            </h2>

        </div>

        <div class="space-y-3">

            <div>
                <p class="text-xs text-brand/75">Nom</p>
                <p class="font-medium">
                    <?= htmlspecialchars($order['client_name']) ?>
                </p>
            </div>

            <div>
                <p class="text-xs text-brand/75">Ville</p>
                <p class="font-medium">
                    <?= htmlspecialchars($order['client_city']) ?>
                </p>
            </div>

            <div>
                <p class="text-xs text-brand/75">Téléphone</p>
                <p class="font-medium">
                    <?= htmlspecialchars($order['client_phone']) ?>
                </p>
            </div>

            <div>
                <p class="text-xs text-brand/75">Email</p>
                <p class="font-medium">
                    <?= htmlspecialchars($order['client_email']) ?>
                </p>
            </div>

        </div>

    </div>

    <div class="bg-white border border-line rounded-card p-5">

        <div class="flex items-center gap-3 mb-4">

            <div class="bg-sage rounded-lg p-3">
                <i data-lucide="receipt" class="size-6"></i>
            </div>

            <h2 class="text-lg font-semibold">
                Informations commande
            </h2>

        </div>

        <div class="space-y-3">

            <div>
                <p class="text-xs text-brand/75">Numéro</p>
                <p class="font-medium">
                    #<?= htmlspecialchars((string)$order['id']) ?>
                </p>
            </div>

            <div>
                <p class="text-xs text-brand/75">Date</p>
                <p class="font-medium">
                    <?= htmlspecialchars($order['date']) ?>
                </p>
            </div>

            <div>
                <p class="text-xs text-brand/75">Statut</p>

                <?php if ($order['status'] === 'delivered'): ?>

                    <span class="inline-block bg-green-100 text-green-800 px-3 py-1 rounded-md text-xs font-medium">
                        Livrée
                    </span>

                <?php elseif ($order['status'] === 'pending'): ?>

                    <span class="inline-block bg-amber-100 text-amber-800 px-3 py-1 rounded-md text-xs font-medium">
                        En attente
                    </span>

                <?php else: ?>

                    <span class="inline-block bg-red-100 text-red-800 px-3 py-1 rounded-md text-xs font-medium">
                        Annulée
                    </span>

                <?php endif; ?>

            </div>

            <div>
                <p class="text-xs text-brand/75">Total</p>
                <p class="text-xl font-semibold">
                    <?= htmlspecialchars(number_format((float)$order['total'], 2, ',', ' ')) ?> DH
                </p>
            </div>

        </div>

    </div>

</section>

<section class="bg-white border border-line rounded-card overflow-hidden">

    <div class="p-4 border-b border-line">

        <h2 class="text-lg font-semibold">
            Articles de la commande
        </h2>

    </div>

    <div class="overflow-x-auto">

        <table class="w-full text-left whitespace-nowrap">

            <thead class="bg-sage">

                <tr>
                    <th class="px-4 py-3 font-medium">Plante</th>
                    <th class="px-4 py-3 font-medium">Prix unitaire</th>
                    <th class="px-4 py-3 font-medium">Quantité</th>
                    <th class="px-4 py-3 font-medium">Sous-total</th>
                </tr>

            </thead>

            <tbody class="divide-y divide-line">

                <?php foreach ($items as $item): ?>

                    <tr class="hover:bg-background transition-colors">

                        <td class="px-4 py-4 font-medium">
                            <?= htmlspecialchars($item['plant_name']) ?>
                        </td>

                        <td class="px-4 py-4">
                            <?= htmlspecialchars(number_format((float)$item['unit_price'], 2, ',', ' ')) ?> DH
                        </td>

                        <td class="px-4 py-4">
                            <?= htmlspecialchars((string)$item['quantity']) ?>
                        </td>

                        <td class="px-4 py-4 font-medium">
                            <?= htmlspecialchars(number_format((float)$item['subtotal'], 2, ',', ' ')) ?> DH
                        </td>

                    </tr>

                <?php endforeach; ?>

                <?php if (empty($items)): ?>

                    <tr>
                        <td colspan="4" class="text-center py-10 text-brand/75">
                            Aucun article dans cette commande.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

            <tfoot class="bg-background">

                <tr>
                    <td colspan="3" class="px-4 py-4 text-right font-semibold">
                        Total de la commande
                    </td>

                    <td class="px-4 py-4 font-bold">
                        <?= htmlspecialchars(number_format((float)$order['total'], 2, ',', ' ')) ?> DH
                    </td>
                </tr>

            </tfoot>

        </table>

    </div>

</section>

<?php require_once __DIR__ . "/includes/footer.php"; ?>
