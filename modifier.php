
<?php

session_start();

require_once __DIR__ . "/config.php";
require_once __DIR__ . "/src/categories.php";
require_once __DIR__ . "/src/plantes.php";
require_once __DIR__ . "/functions.php";

// Vérifier ID
$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

if ($id === false || $id === null || $id <= 0) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Identifiant de plante invalide.'
    ];

    header("Location: index.php");
    exit;
}

// Récupérer la plante
$plant = getPlantById($pdo, $id);

if (!$plant) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Plante introuvable.'
    ];

    header("Location: index.php");
    exit;
}

$categories = getAllCategories($pdo);

// Valeurs initiales
$name = $plant['name'];
$price = (string)$plant['price'];
$stock = (string)$plant['stock'];
$alerte = (string)$plant['alerte'];
$category_id = (string)$plant['category_id'];

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Récupérer les nouvelles valeurs
    $name = $_POST['name'] ?? "";
    $price = $_POST['price'] ?? "";
    $stock = $_POST['stock'] ?? "";
    $alerte = $_POST['alerte'] ?? "";
    $category_id = $_POST['category_id'] ?? "";

    // Éviter les valeurs de type array
    $name = is_string($name) ? $name : "";
    $price = is_string($price) ? $price : "";
    $stock = is_string($stock) ? $stock : "";
    $alerte = is_string($alerte) ? $alerte : "";
    $category_id = is_string($category_id) ? $category_id : "";

    // Validation réutilisable
    [
        $errors,
        $name,
        $stockInt,
        $alerteInt,
        $categoryInt
    ] = validation(
        $name,
        $price,
        $stock,
        $alerte,
        $category_id,
        $categories
    );

    // UPDATE si aucune erreur
    if (count($errors) === 0) {

        try {

            updatePlant(
                $pdo,
                $id,
                $name,
                $price,
                $categoryInt,
                $stockInt,
                $alerteInt
            );

            $_SESSION['flash'] = [
                'type' => 'success',
                'message' => 'La plante a été modifiée avec succès.'
            ];

            header("Location: index.php");
            exit;

        } catch (PDOException $e) {

            $errors['database'] = "Une erreur est survenue lors de la modification.";

        }
    }
}

require_once __DIR__ . "/includes/header.php";

?>

<header class="mb-6">

    <a href="index.php"
       class="inline-flex items-center gap-2 text-brand/75 hover:text-brand mb-4">

        <i data-lucide="arrow-left" class="size-4"></i>
        Retour à l'inventaire

    </a>

    <h1 class="text-2xl font-semibold tracking-tight">
        Modifier une plante
    </h1>

    <p class="mt-1 text-brand/75">
        Modifiez les informations de <?= htmlspecialchars($plant['name']) ?>.
    </p>

</header>

<section class="max-w-2xl bg-white border border-line rounded-card p-5 md:p-6">

    <div class="flex items-center gap-3 mb-6">

        <div class="bg-sage rounded-lg p-3">
            <i data-lucide="sprout" class="size-6"></i>
        </div>

        <div>
            <h2 class="text-lg font-semibold">
                Informations de la plante
            </h2>

            <p class="text-xs text-brand/75">
                Plante numéro #<?= (int)$id ?>
            </p>
        </div>

    </div>

    <?php if (!empty($errors)): ?>

        <div role="alert"
             class="bg-red-50 border border-red-200 text-danger rounded-lg p-4 mb-5">

            <p class="font-semibold mb-2">
                Veuillez corriger les erreurs suivantes :
            </p>

            <?php foreach ($errors as $error): ?>
                <p class="text-sm">
                    <?= htmlspecialchars($error) ?>
                </p>
            <?php endforeach; ?>

        </div>

    <?php endif; ?>

    <form action="modifier.php?id=<?= (int)$id ?>"
          method="POST"
          class="space-y-5">

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

            <div class="sm:col-span-2">

                <label for="name" class="block font-medium mb-1">
                    Nom de la plante *
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    maxlength="100"
                    value="<?= htmlspecialchars($name) ?>"
                    required
                    class="w-full border border-line rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-sage"
                >

            </div>

            <div>

                <label for="price" class="block font-medium mb-1">
                    Prix unitaire (DH) *
                </label>

                <input
                    type="number"
                    id="price"
                    name="price"
                    min="0.01"
                    max="999999.99"
                    step="0.01"
                    value="<?= htmlspecialchars($price) ?>"
                    required
                    class="w-full border border-line rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-sage"
                >

            </div>

            <div>

                <label for="category_id" class="block font-medium mb-1">
                    Catégorie *
                </label>

                <select
                    id="category_id"
                    name="category_id"
                    required
                    class="w-full bg-white border border-line rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-sage"
                >

                    <?php foreach ($categories as $cat): ?>

                        <option
                            value="<?= (int)$cat['id'] ?>"
                            <?= (string)$category_id === (string)$cat['id'] ? 'selected' : '' ?>
                        >
                            <?= htmlspecialchars($cat['name']) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div>

                <label for="stock" class="block font-medium mb-1">
                    Quantité en stock *
                </label>

                <input
                    type="number"
                    id="stock"
                    name="stock"
                    min="0"
                    step="1"
                    value="<?= htmlspecialchars($stock) ?>"
                    required
                    class="w-full border border-line rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-sage"
                >

            </div>

            <div>

                <label for="alerte" class="block font-medium mb-1">
                    Seuil d'alerte *
                </label>

                <input
                    type="number"
                    id="alerte"
                    name="alerte"
                    min="0"
                    step="1"
                    value="<?= htmlspecialchars($alerte) ?>"
                    required
                    class="w-full border border-line rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-sage"
                >

            </div>

        </div>

        <div class="flex flex-wrap justify-end gap-3 border-t border-line pt-4">

            <a href="index.php"
               class="border border-line rounded-lg px-4 py-2.5 hover:bg-background">
                Annuler
            </a>

            <button
                type="submit"
                class="inline-flex items-center gap-2 bg-brand text-white rounded-lg px-4 py-2.5 font-medium hover:opacity-90"
            >
                <i data-lucide="save" class="size-4"></i>
                Enregistrer les modifications
            </button>

        </div>

    </form>

</section>

<?php require_once __DIR__ . "/includes/footer.php"; ?>
