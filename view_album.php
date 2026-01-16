<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Album details</title>
    <link rel="stylesheet" href="website.css">
</head>
<body>

<div class="button-container"> 
 <button id="backBtn">Back</button>
</div>

       <section id="imgDetail">

<!-- <div class="photo_item">
    <h2>title</h2>
    <p>des</p>   
</div>
     -->
 
    
  <!-- <div id="showImg">
            <button id="prevBtn">previous</button>
            <div id="img-container">
            <img id="album-image" src="avatar.jpg" alt="Album 1"></div>
            <button id="nextBtn">next</button>
        </div> -->

</section>

<?php

//get album_id
$current_album_id = $_GET['album_id'] ?? '';

?>

<div id="form">
<!-- form -->
         <form  enctype="multipart/form-data" action="view_album_uploadpotoes.php" method="POST">
            <input type="hidden" name="MAX_FILE_SIZE" value="100000000" />
            <input type="hidden" name = "first_image_path">
            <input type="hidden" name="album_id" value="<?php echo $current_album_id; ?>" />
            Send this file: <input name="userfile" type="file" />
            <input type="submit" value="Upload File" />
        </form>

</div>


<script src="view_album.js"></script>
</body>
</html>