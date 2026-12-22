<?php

function getAllPlants($pdo) {

    $sql = "SELECT
                p.id,
                p.name,
                p.price,
                p.stock,
                p.alerte,
                c.name AS category
            FROM plants AS p
            INNER JOIN categories AS c
                ON p.category_id = c.id
            ORDER BY p.name ASC";

    $stmt = $pdo->query($sql);

    return $stmt->fetchAll();
}