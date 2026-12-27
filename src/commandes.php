
<?php

function getAllOrders($pdo)
{
    $sql = "SELECT
                o.id,
                o.date,
                o.status,
                c.name AS client_name,
                COALESCE(SUM(oi.unit_price * oi.quantity), 0) AS total
            FROM orders o
            INNER JOIN clients c ON o.client_id = c.id
            LEFT JOIN order_items oi ON o.id = oi.order_id
            GROUP BY
                o.id,
                o.date,
                o.status,
                c.name
            ORDER BY o.date DESC, o.id DESC";

    $stmt = $pdo->query($sql);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


function getOrderById($pdo, $id)
{
    $sql = "SELECT
                o.id,
                o.date,
                o.status,
                c.id AS client_id,
                c.name AS client_name,
                c.city AS client_city,
                c.phone AS client_phone,
                c.email AS client_email,
                COALESCE(SUM(oi.unit_price * oi.quantity), 0) AS total
            FROM orders o
            INNER JOIN clients c ON o.client_id = c.id
            LEFT JOIN order_items oi ON o.id = oi.order_id
            WHERE o.id = :id
            GROUP BY
                o.id,
                o.date,
                o.status,
                c.id,
                c.name,
                c.city,
                c.phone,
                c.email";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}


function getOrderItems($pdo, $orderId)
{
    $sql = "SELECT
                p.id AS plant_id,
                p.name AS plant_name,
                oi.unit_price,
                oi.quantity,
                (oi.unit_price * oi.quantity) AS subtotal
            FROM order_items oi
            INNER JOIN plants p ON oi.plant_id = p.id
            WHERE oi.order_id = :order_id
            ORDER BY p.name ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':order_id' => $orderId]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
