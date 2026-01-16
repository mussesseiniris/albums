<?php
header('Content-Type: application/json');

$servername = "localhost";    
$username = "root";           
$password = "";               
$dbname = "photoAlbumDb";      

$conn = new mysqli($servername, $username, $password, $dbname);
$conn->set_charset("utf8");

if ($conn->connect_error) {
    die(json_encode(['error' => 'Database connection failed']));
}

// 获取并验证参数
$album_id = isset($_GET['album_id']) ? intval($_GET['album_id']) : 0;


error_log("Received album_id: " . $album_id); // 写入 PHP 错误日志


if ($album_id <= 0) {
    die(json_encode(['error' => 'Invalid album_id']));
}

// 修正：使用 prepare 而不是 query，统一字段名
$stmt = $conn->prepare("SELECT p.id, p.photo_name, p.upload_date, p.img_path, p.album_id 
    FROM photoes p 
    LEFT JOIN albums a ON p.album_id = a.id 
    WHERE p.album_id = ? 
    ORDER BY p.upload_date ASC");

$stmt->bind_param("i", $album_id);
$stmt->execute();
$result = $stmt->get_result();

$photo_data = [];

while ($photo = $result->fetch_assoc()) {
    $photo_data[] = [
        'id' => $photo['id'],
        'photo_name' => $photo['photo_name'],
        'created_at' => $photo['upload_date'],
        'album_id' => $photo['album_id'],
        'photo_path' => $photo['img_path']
    ];
}

$stmt->close();
$conn->close();

echo json_encode($photo_data);
?>