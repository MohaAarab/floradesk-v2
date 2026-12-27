
<?php

session_start();

require_once __DIR__ . "/config.php";
require_once __DIR__ . "/src/categories.php";
require_once __DIR__ . "/src/plantes.php";
require_once __DIR__ . "/functions.php";

$categories = getAllCategories($pdo);

$name = "";
$price = "";
$stock = "0";
$alerte = "0";
$category_id = "";

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Récupération des données
    $name = $_POST['name'] ?? "";
    $price = $_POST['price'] ?? "";
    $stock = $_POST['stock'] ?? "";
    $alerte = $_POST['alerte'] ?? "";
    $category_id = $_POST['category_id'] ?? "";

    // Normalisation des valeurs pour l'affichage
    $name = is_string($name) ? $name : "";
    $price = is_string($price) ? $price : "";
    $stock = is_string($stock) ? $stock : "";
    $alerte = is_string($alerte) ? $alerte : "";
    $category_id = is_string($category_id) ? $category_id : "";

    // Validation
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

    // Insertion si aucune erreur
    if (count($errors) === 0) {

        try {

            addPlant(
                $pdo,
                $name,
                $price,
                $categoryInt,
                $stockInt,
                $alerteInt
            );

            $_SESSION['flash'] = [
                'type' => 'success',
                'message' => 'La plante a été ajoutée avec succès.'
            ];

            header("Location: index.php");
            exit;

        } catch (PDOException $e) {

            $errors['database'] = "Une erreur est survenue lors de l'ajout de la plante.";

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
        Ajouter une plante
    </h1>

    <p class="mt-1 text-brand/75">
        Renseignez les informations de la nouvelle plante.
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
                Tous les champs sont obligatoires.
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

    <form action="ajouter.php" method="POST" class="space-y-5">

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
                    placeholder="Ex : Monstera"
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
                    placeholder="49.50"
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

                    <option value="" disabled
                        <?= $category_id === "" ? 'selected' : '' ?>>
                        Choisir une catégorie
                    </option>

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

        <div class="bg-background rounded-lg p-3 flex items-start gap-2">

            <i data-lucide="info" class="size-5 shrink-0"></i>

            <p class="text-xs leading-relaxed">
                Une plante est considérée en stock critique lorsque
                sa quantité est inférieure ou égale au seuil d'alerte.
            </p>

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
                <i data-lucide="check" class="size-4"></i>
                Enregistrer
            </button>

        </div>

    </form>

</section>

<?php require_once __DIR__ . "/includes/footer.php"; ?>
