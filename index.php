
<?php

session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once __DIR__ . "/config.php";
require_once __DIR__ . "/src/plantes.php";
require_once __DIR__ . "/src/categories.php";

$categories = getAllCategories($pdo);

$search = $_GET['search'] ?? "";
$category_id = $_GET['category_id'] ?? "";

$search = is_string($search) ? trim($search) : "";
$category_id = is_string($category_id) ? trim($category_id) : "";

$categoryInt = null;

if ($category_id !== "") {
    $validatedCategory = filter_var($category_id, FILTER_VALIDATE_INT);

    if ($validatedCategory !== false && $validatedCategory > 0) {
        foreach ($categories as $cat) {
            if ((int)$cat['id'] === $validatedCategory) {
                $categoryInt = $validatedCategory;
                break;
            }
        }
    }

    $category_id = $categoryInt !== null ? (string)$categoryInt : "";
}

$limit = 10;

$page = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT);
$page = ($page !== false && $page > 0) ? $page : 1;

$totalPlants = countPlants($pdo, $search, $categoryInt);
$totalPages = max(1, (int)ceil($totalPlants / $limit));

$page = min($page, $totalPages);
$offset = ($page - 1) * $limit;

$plants = getAllPlants($pdo, $search, $categoryInt, $limit, $offset);

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

require_once __DIR__ . "/includes/header.php";

?>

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

<?php if ($flash): ?>

    <div role="alert"
         class="mb-5 rounded-lg p-4 <?= $flash['type'] === 'success'
             ? 'bg-green-50 border border-green-200 text-green-800'
             : 'bg-red-50 border border-red-200 text-red-800' ?>">

        <?= htmlspecialchars($flash['message']) ?>

    </div>

<?php endif; ?>

<section class="bg-white border border-line rounded-card p-4 mb-6">

    <form method="GET"
          action="index.php"
          class="grid grid-cols-1 sm:grid-cols-3 gap-4">

        <div class="sm:col-span-2">

            <label for="search" class="block font-medium mb-1">
                Rechercher une plante
            </label>

            <input
                type="search"
                id="search"
                name="search"
                placeholder="Nom de la plante..."
                value="<?= htmlspecialchars($search) ?>"
                class="w-full border border-line rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-sage"
            >

        </div>

        <div>

            <label for="category_id" class="block font-medium mb-1">
                Catégorie
            </label>

            <select
                id="category_id"
                name="category_id"
                class="w-full bg-white border border-line rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-sage"
            >

                <option value="">Toutes les catégories</option>

                <?php foreach ($categories as $cat): ?>

                    <option
                        value="<?= htmlspecialchars((string)$cat['id']) ?>"
                        <?= $category_id === (string)$cat['id'] ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($cat['name']) ?>
                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <div class="sm:col-span-3 flex flex-wrap justify-end gap-3">

            <a href="index.php"
               class="inline-flex items-center gap-2 border border-line rounded-lg px-4 py-2 hover:bg-background">

                <i data-lucide="rotate-ccw" class="size-4"></i>
                Réinitialiser

            </a>

            <button
                type="submit"
                class="inline-flex items-center gap-2 bg-brand text-white rounded-lg px-4 py-2 hover:opacity-90"
            >

                <i data-lucide="search" class="size-4"></i>
                Rechercher

            </button>

        </div>

    </form>

</section>

<section class="bg-white border border-line rounded-card overflow-hidden">

    <div class="flex items-center justify-between p-4 border-b border-line">

        <h2 class="text-lg font-semibold">
            Liste des plantes
        </h2>

        <span class="text-brand/75 text-xs">
            <?= htmlspecialchars((string)$totalPlants) ?> références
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

                    <?php $isCritical = (int)$plant['stock'] <= (int)$plant['alerte']; ?>

                    <tr class="<?= $isCritical
                        ? 'bg-amber-50 hover:bg-amber-100'
                        : 'hover:bg-background' ?> transition-colors">

                        <td class="px-4 py-4">
                            <?= htmlspecialchars((string)$plant['id']) ?>
                        </td>

                        <td class="px-4 py-4 font-semibold">
                            <?= htmlspecialchars($plant['name']) ?>
                        </td>

                        <td class="px-4 py-4">
                            <?= htmlspecialchars($plant['category']) ?>
                        </td>

                        <td class="px-4 py-4 tabular-nums">
                            <?= htmlspecialchars(number_format((float)$plant['price'], 2, ',', ' ')) ?> DH
                        </td>

                        <td class="px-4 py-4 tabular-nums">
                            <?= htmlspecialchars((string)$plant['stock']) ?>
                        </td>

                        <td class="px-4 py-4 tabular-nums">
                            <?= htmlspecialchars((string)$plant['alerte']) ?>
                        </td>

                        <td class="px-4 py-4">

                            <?php if ($isCritical): ?>

                                <span class="inline-flex items-center gap-1 bg-amber-100 text-critical px-3 py-1 rounded-md text-xs font-medium">

                                    <i data-lucide="alert-triangle" class="size-3"></i>
                                    Stock critique

                                </span>

                            <?php else: ?>

                                <span class="inline-flex items-center gap-1 bg-sage text-brand px-3 py-1 rounded-md text-xs font-medium">

                                    <i data-lucide="check-circle" class="size-3"></i>
                                    Disponible

                                </span>

                            <?php endif; ?>

                        </td>

                        <td class="px-4 py-4">

                            <div class="flex items-center gap-2">

                                <a
                                    href="modifier.php?id=<?= htmlspecialchars((string)$plant['id']) ?>"
                                    class="inline-flex items-center gap-2 bg-sage hover:bg-brand hover:text-white rounded-lg px-3 py-2 transition-colors"
                                >

                                    <i data-lucide="pencil" class="size-4"></i>
                                    Modifier

                                </a>

                                <form
                                    action="supprimer.php"
                                    method="POST"
                                    onsubmit="return confirm('Voulez-vous vraiment supprimer cette plante ?');"
                                >

                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?= htmlspecialchars((string)$plant['id']) ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>"
                                    >

                                    <button
                                        type="submit"
                                        class="inline-flex items-center gap-2 bg-red-50 text-danger hover:bg-red-100 rounded-lg px-3 py-2 transition-colors"
                                    >

                                        <i data-lucide="trash-2" class="size-4"></i>
                                        Supprimer

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                <?php endforeach; ?>

                <?php if (empty($plants)): ?>

                    <tr>

                        <td colspan="8" class="text-center py-12 text-brand/75">

                            <div class="flex flex-col items-center gap-3">

                                <i data-lucide="search-x" class="size-8"></i>

                                <p>Aucune plante trouvée.</p>

                                <a href="index.php"
                                   class="text-brand underline">

                                    Réinitialiser les filtres

                                </a>

                            </div>

                        </td>

                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</section>

<?php if ($totalPages > 1): ?>

    <nav class="flex flex-wrap items-center justify-between gap-3 mt-6"
         aria-label="Pagination">

        <div class="text-sm text-brand/75">

            Page <?= htmlspecialchars((string)$page) ?>
            sur <?= htmlspecialchars((string)$totalPages) ?>
            — <?= htmlspecialchars((string)$totalPlants) ?> plantes

        </div>

        <div class="flex items-center gap-2">

            <?php if ($page > 1): ?>

                <a
                    href="?<?= htmlspecialchars(http_build_query([
                        'search' => $search,
                        'category_id' => $category_id,
                        'page' => $page - 1
                    ])) ?>"
                    class="inline-flex items-center gap-2 border border-line rounded-lg px-4 py-2 hover:bg-sage"
                >

                    <i data-lucide="chevron-left" class="size-4"></i>
                    Précédent

                </a>

            <?php endif; ?>

            <span class="bg-brand text-white rounded-lg px-4 py-2">

                <?= htmlspecialchars((string)$page) ?>

            </span>

            <?php if ($page < $totalPages): ?>

                <a
                    href="?<?= htmlspecialchars(http_build_query([
                        'search' => $search,
                        'category_id' => $category_id,
                        'page' => $page + 1
                    ])) ?>"
                    class="inline-flex items-center gap-2 border border-line rounded-lg px-4 py-2 hover:bg-sage"
                >

                    Suivant
                    <i data-lucide="chevron-right" class="size-4"></i>

                </a>

            <?php endif; ?>

        </div>

    </nav>

<?php endif; ?>

<?php require_once __DIR__ . "/includes/footer.php"; ?>
