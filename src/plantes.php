
<?php

function getAllPlants($pdo, $search = "", $categoryId = null, $limit = null, $offset = 0)
{
    $sql = "SELECT
                p.id,
                p.name,
                p.price,
                p.stock,
                p.alerte,
                p.category_id,
                c.name AS category
            FROM plants p
            INNER JOIN categories c ON p.category_id = c.id
            WHERE p.name LIKE :search";

    $params = [
        ':search' => "%$search%"
    ];

    if ($categoryId !== null) {
        $sql .= " AND p.category_id = :category_id";
        $params[':category_id'] = $categoryId;
    }

    $sql .= " ORDER BY p.name ASC";

    if ($limit !== null) {
        $sql .= " LIMIT :limit OFFSET :offset";
    }

    $stmt = $pdo->prepare($sql);

    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }

    if ($limit !== null) {
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
    }

    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


function countPlants($pdo, $search = "", $categoryId = null)
{
    $sql = "SELECT COUNT(*)
            FROM plants
            WHERE name LIKE :search";

    $params = [
        ':search' => "%$search%"
    ];

    if ($categoryId !== null) {
        $sql .= " AND category_id = :category_id";
        $params[':category_id'] = $categoryId;
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    return (int)$stmt->fetchColumn();
}


function getPlantById($pdo, $id)
{
    $sql = "SELECT * FROM plants WHERE id = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}


function addPlant($pdo, $name, $price, $categoryId, $stock, $alerte)
{
    $sql = "INSERT INTO plants
            (name, price, category_id, stock, alerte)
            VALUES
            (:name, :price, :category_id, :stock, :alerte)";

    $stmt = $pdo->prepare($sql);

    return $stmt->execute([
        ':name' => $name,
        ':price' => $price,
        ':category_id' => $categoryId,
        ':stock' => $stock,
        ':alerte' => $alerte
    ]);
}


function updatePlant($pdo, $id, $name, $price, $categoryId, $stock, $alerte)
{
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
        ':category_id' => $categoryId,
        ':stock' => $stock,
        ':alerte' => $alerte,
        ':id' => $id
    ]);
}



function deletePlant($pdo, $id){
    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare(
            "SELECT id FROM plants WHERE id = :id FOR UPDATE"
        );

        $stmt->execute([':id' => $id]);

        if (!$stmt->fetch()) {
            $pdo->rollBack();
            return 'not_found';
        }

        $stmt = $pdo->prepare(
            "SELECT COUNT(*)
             FROM order_items
             WHERE plant_id = :id"
        );

        $stmt->execute([':id' => $id]);

        if ((int)$stmt->fetchColumn() > 0) {
            $pdo->rollBack();
            return 'ordered';
        }

        $stmt = $pdo->prepare(
            "DELETE FROM plant_suppliers
             WHERE plant_id = :id"
        );

        $stmt->execute([':id' => $id]);

        $stmt = $pdo->prepare(
            "DELETE FROM plants WHERE id = :id"
        );

        $stmt->execute([':id' => $id]);

        $pdo->commit();

        return 'success';

    } catch (PDOException $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        if ($e->getCode() === '23000') {
            return 'constraint';
        }

        error_log($e->getMessage());

        return 'error';
    }
}
