<?php
header('Content-Type: application/json');

$servername = "localhost";    
$username = "root";           
$password = "";               
$dbname = "photoAlbumDb";      

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    echo json_encode(["error" => "Connection failed: " . $conn->connect_error]);
    exit;
}

$conn->set_charset("utf8");

$result = $conn->query("SELECT * FROM albums ORDER BY created_at DESC");

if (!$result) {
    echo json_encode(["error" => "Query failed: " . $conn->error]);
    exit;
}

$album_data = [];

while ($album = $result->fetch_assoc()) {
    $albums_id = $album['id'];
    

    $stmt = $conn->prepare("SELECT img_path FROM photoes WHERE album_id = ? ORDER BY upload_date ASC LIMIT 1");
    $stmt->bind_param("i", $albums_id);
    $stmt->execute();
    $photo_result = $stmt->get_result();
    $photo = $photo_result->fetch_assoc();
    
    
    // $first_img_path = null;
    // if ($photo && isset($photo['img_path'])) {
    //     $first_img_path = $photo['img_path'];
    // }
    
    $album_data[] = [
        'id' => $album['id'],
        'album_name' => $album['album_name'],
        'description' => $album['description'],
        'created_at' => $album['created_at'],
        'first_img_path' => $album['first_image_path']
    ];
    
    $stmt->close();
}

echo json_encode($album_data, JSON_UNESCAPED_SLASHES);
$conn->close();