<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iris's photo album</title>
    <link rel="stylesheet" href="website.css">
    <link rel="">
</head>

<body>
    <!--navigation section-->
    <header class="header_grid">

        <div id="My photoes"> photo album</div>

        <nav id="nav">
            <a href="#nav">Home. </a>
            <a href="#albums-container">Photoes. </a>
            <a href="#albums-container">Create albums </a>
        </nav>

    </header>


    <main>
        <!--hero section-->
        <section id="hero-section">
            <h1 class="iris">
                Photo Album 
            </h1>
            <div>

            </div>
        </section>
        
        <!--portfolio section-->

<section id="image">
    <h2>You can create albums</h2>
    <h3>Click your album to see your images</h3>
    <p>you can also upload images</p>
    

  <!-- <div id="albums1" class="album-item">
            <button class="prevBtn">previous</button>
            <img src="avatar.jpg" alt="Album 1">
            <button class="nextBtn">next</button>
        </div> -->


    <div id="albums-container" class="albums">
        
        <div id="albums1" class="album-item">
            <img src="avatar.jpg" alt="Album 1">
                <h3>name</h3>
           <p>number</p>
        </div>
        
        <div id="albums2" class="album-item">
            <img src="avatar.jpg" alt="Album 2">
                <h3>name</h3>
           <p>number</p>
        </div>
        
        <div id="albums3" class="album-item">
    
            <img src="avatar.jpg" alt="Album 3">
           <h3>name</h3>
           <p>number</p>
        </div>
        
    </div>
     <div id="testdiv">
        <button id="btnCreate">Create album</button>
    </div>


<div id='modal' class="mymodal">
     <form  enctype="multipart/form-data" action="webSitecreateAlbum.php" method="POST">
        <button id="btnClose" type="button">close</button>
    <h2>Create Albums</h2>

<h3>Album name:</h3>
<input id="inputName" type="text" placeholder = "Enter album name" name="albumName"></input>
<h3>Upload cover photo:</h3>
<div id="form1">
<!-- form -->
        
            <input type="hidden" name="MAX_FILE_SIZE" value="100000000" />
            Upload this image: <input name="userfile" type="file" />
            <!-- <input type="submit" value="Upload image" /> -->
   

</div>
<h3>Album description:</h3>
<textarea id="textDes" type="text" placeholder = "Enter album description" name="albumDes"></textarea>

<button id="btnCreal">Create Album</button>
     </form>

</div>
    
</section>
        
    </main>
    <footer></footer>



    <script src="website.js"></script>
</body>

</html>