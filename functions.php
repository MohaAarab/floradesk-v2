
<?php

function validation($name, $price, $stock, $alerte, $category_id, $categories)
{
    $errors = [];

    // NAME
    if (!is_string($name)) {
        $name = "";
        $errors['name'] = "Le nom doit être un texte valide.";
    } else {
        $name = trim($name);

        if ($name === "") {
            $errors['name'] = "Le nom de la plante est obligatoire.";
        } elseif (mb_strlen($name) > 100) {
            $errors['name'] = "Le nom ne doit pas dépasser 100 caractères.";
        }
    }

    // PRICE
    if (
        !is_string($price) ||
        !preg_match('/^\d+(\.\d{1,2})?$/', $price) ||
        !is_numeric($price) ||
        (float)$price <= 0 ||
        (float)$price > 999999.99
    ) {
        $errors['price'] = "Le prix doit être positif et ne pas dépasser deux décimales.";
    }

    // STOCK
    $stockInt = is_string($stock)
        ? filter_var($stock, FILTER_VALIDATE_INT)
        : false;

    if ($stockInt === false || $stockInt < 0) {
        $errors['stock'] = "Le stock doit être un entier positif ou nul.";
    }

    // ALERTE
    $alerteInt = is_string($alerte)
        ? filter_var($alerte, FILTER_VALIDATE_INT)
        : false;

    if ($alerteInt === false || $alerteInt < 0) {
        $errors['alerte'] = "Le seuil d'alerte doit être un entier positif ou nul.";
    }

    // CATEGORY
    $categoryInt = is_string($category_id)
        ? filter_var($category_id, FILTER_VALIDATE_INT)
        : false;

    if ($categoryInt === false || $categoryInt <= 0) {
        $errors['category_id'] = "Veuillez sélectionner une catégorie valide.";
    } else {
        $categorieExiste = false;

        foreach ($categories as $cat) {
            if ((int)$cat['id'] === $categoryInt) {
                $categorieExiste = true;
                break;
            }
        }

        if (!$categorieExiste) {
            $errors['category_id'] = "La catégorie sélectionnée n'existe pas.";
        }
    }

    return [
        $errors,
        $name,
        $stockInt,
        $alerteInt,
        $categoryInt
    ];
}
