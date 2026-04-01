<?php

include 'condb.php';

// รับค่า JSON จาก client
$data = json_decode(file_get_contents("php://input"), true);

if (!$data || !is_array($data)) {
    echo json_encode([
        "status" => "error",
        "message" => "รูปแบบ JSON ไม่ถูกต้อง"
    ]);
    exit;
}

if (
    empty($data['name']) ||
    empty($data['price']) ||
    !isset($data['description']) ||
    !isset($data['num'])
) {
    echo json_encode([
        "status" => "error",
        "message" => "กรุณากรอกข้อมูลให้ครบ"
    ]);
    exit;
}

try {
    // ตรวจสอบ id ซ้ำ
    $check = $conn->prepare("SELECT 1 FROM products WHERE id = :id LIMIT 1");
    $check->bindParam(':id', $data['id']);
    $check->execute();

    if ($check->fetch()) {
        echo json_encode([
            "status" => "error",
            "message" => "รหัสสินค้านี้มีอยู่แล้ว"
        ]);
        exit;
    }

    $sql = "INSERT INTO products (name, price, description, num)
            VALUES (:name, :price, :description, :num)";

    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':name', $data['name']);
    $stmt->bindParam(':price', $data['price']);
    $stmt->bindParam(':description', $data['description']);
    $stmt->bindParam(':num', $data['num']);

    if ($stmt->execute()) {
        echo json_encode([
            "status" => "success",
            "message" => "เพิ่มพนักงานสำเร็จ"
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "ไม่สามารถเพิ่มข้อมูลได้"
        ]);
    }
} catch (PDOException $e) {
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}

?>