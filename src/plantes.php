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


function addPlant($pdo, $name, $price, $categoryInt, $stockInt, $alerteInt){

    $stmt = $pdo->prepare("INSERT INTO plants (name, price, category_id, stock, alerte)
    VALUES (:name, :price, :category_id, :stock, :alerte)");
    
    $stmt->execute([
        ':name' => $name ,
        ':price' => $price,
        ':stock'=> $stockInt,
        ':alerte' => $alerteInt,
        ':category_id'=>$categoryInt
    ]);
}


function getPlantById($pdo, $id){
    $sql = "SELECT * FROM plants WHERE id = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);

    return $stmt->fetch();
}


function updatePlant($pdo, $id, $name, $price, $categoryInt, $stockInt, $alerteInt){
    $sql = "UPDATE plants
            SET name = :name,
                price = :price,
                category_id = :category_id,
                stock = :stock,
                alerte = :alerte
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    return $stmt->execute([
        ':name' => $name,
        ':price' => $price,
        ':category_id' => $categoryInt,
        ':stock' => $stockInt,
        ':alerte' => $alerteInt,
        ':id' => $id
    ]);
}
