<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$servername = "localhost";    
$username = "root";           
$password = "";               
$dbname = "photoAlbumDb";      

// connect to the database
$conn = new mysqli($servername, $username, $password, $dbname);
$conn->set_charset("utf8");

// get form data
$album_id = $_POST['album_id'];
$file = $_FILES['userfile'];
$photo_name = $file['name'];
$img_path = "uploads/".$file['name']; 

move_uploaded_file($file['tmp_name'], $img_path);

// write into database

$query = $conn->prepare("INSERT INTO photoes (photo_name, upload_date, img_path, album_id) 
        VALUES (?, NOW(), ?, ?)");
$query->bind_param("ssi", $photo_name, $img_path, $album_id);
$query->execute();
$query->close();
$conn->close();
header("location:http://localhost/albums/view_album.php?album_id=$album_id");
}
?>