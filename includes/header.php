
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FloraDesk | Gestion de pépinière</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="./dist/output.css">
</head>

<body class="bg-background text-brand font-sans text-sm">

    <!-- Desktop sidebar -->
    <aside class="hidden lg:flex fixed inset-y-0 left-0 w-52 bg-surface border-r border-line flex-col p-4">

        <a href="index.php" class="flex items-center gap-2 mb-8 px-2 py-3">
            <i data-lucide="leaf" class="size-7"></i>
            <span class="text-xl font-semibold tracking-tight">
                FloraDesk
            </span>
        </a>

        <nav class="flex flex-col gap-2">

            <a href="index.php"
               class="flex items-center gap-3 p-3 rounded-lg hover:bg-sage transition-colors">
                <i data-lucide="package" class="size-5"></i>
                Inventaire
            </a>

            <a href="ajouter.php"
               class="flex items-center gap-3 p-3 rounded-lg hover:bg-sage transition-colors">
                <i data-lucide="plus-circle" class="size-5"></i>
                Ajouter une plante
            </a>

        </nav>

        <footer class="mt-auto border-t border-line pt-4 px-2 text-xs text-brand/75">
            FloraDesk © <?= date('Y') ?>
            <br>
            Gestion de pépinière
        </footer>

    </aside>

    <!-- Mobile header -->
    <header class="lg:hidden bg-surface border-b border-line px-4 py-3">

        <a href="index.php" class="flex items-center gap-2 text-xl font-semibold">
            <i data-lucide="leaf" class="size-6"></i>
            FloraDesk
        </a>

        <nav class="flex flex-wrap gap-2 mt-3">
            <a href="index.php" class="bg-sage rounded-lg px-3 py-2">
                Inventaire
            </a>

            <a href="ajouter.php" class="rounded-lg px-3 py-2 hover:bg-sage">
                Ajouter une plante
            </a>
        </nav>

    </header>

    <main class="lg:ml-52 min-h-screen p-4 md:p-6 xl:p-8">
