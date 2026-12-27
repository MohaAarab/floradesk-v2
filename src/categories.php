<?php

function getAllCategories($pdo){

    $sql = "select 
                    id,
                    name
            from categories
            order by name asc";

    $stmt = $pdo ->query($sql);

    return $stmt ->fetchAll();
    
}

// print_r (getAllCategories($pdo));