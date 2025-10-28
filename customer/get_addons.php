<?php
include '../db.connect.php';

if (isset($_GET['item_id'])) {
    $item_id = (int)$_GET['item_id'];

    $sql = "SELECT addon_id, addon_name, addon_price FROM menu_addons WHERE item_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $item_id);
    $stmt->execute();
    $res = $stmt->get_result();

    $addons = [];
    while ($row = $res->fetch_assoc()) {
        $addons[] = $row;
    }

    echo json_encode($addons);
}
