<?php

function getAllCategories($pdo)
{
    $sql = "SELECT id, name
            FROM categories
            ORDER BY name ASC";

    $stmt = $pdo->query($sql);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


// print_r (getAllCategories($pdo));