//get photo data


console.log("loaded js");


let photoes = [];  
let currentIndex = 0;


let prevBtn = null;
let nextBtn = null;
let img = null;
let photoTitle = null;
let backBtn = null;
let photoTime = null;



async function showPhotoes() {
 // get URL from album_id
    const urlParams = new URLSearchParams(window.location.search);
    const albumId = urlParams.get('album_id');
    
    console.log("Album ID:", albumId);
    
    if (!albumId) {
        imgDetail.innerHTML = '<p>错误：未指定相册ID</p>';
        return;
    }

    // send album_id to PHP
    let response = await fetch(`view_album_get_photoes.php?album_id=${albumId}`);
    photoes = await response.json();



   
    prevBtn = document.createElement('button');
    prevBtn.id = "prevBtn";
    prevBtn.textContent = "Previous";
    imgDetail.appendChild(prevBtn);

    const photoCard = document.createElement('div');
    photoCard.className = 'photo_item';

    photoTitle = document.createElement('h3');
    photoCard.appendChild(photoTitle);
    photoTime=document.createElement('h4');
    photoCard.appendChild(photoTime);
    img = document.createElement('img');
    imgContainer = document.createElement('div');
    imgContainer.id = "img-container";
    

    //img.src = photo.photo_path;
    //img.alt = photo.photo_name;
    img.id = "album-image";
    photoCard.appendChild(imgContainer);
    imgContainer.appendChild(img);
    // console.log("API Response:", photoes);
    // console.log("Type of photoes:", typeof photoes);
    // console.log("Is Array?", Array.isArray(photoes));
    // console.log("Length:", photoes.length);
    // console.log("First item:", photoes[0]);

    //title.textContent = photo.photo_name;

    imgDetail.appendChild(photoCard);


    nextBtn = document.createElement('button');
    nextBtn.id = "nextBtn";
    nextBtn.textContent = "Next";



    imgDetail.appendChild(nextBtn);

    if (photoes.length > 0) {
        img.src = photoes[0].photo_path;
        img.alt = photoes[0].photo_name;
    }

    backBtn = document.getElementById("backBtn");
    backBtn.addEventListener('click', function () {
        window.location.href = 'website.php';
    })


    // prevBtn = document.getElementById('prevBtn');
    // nextBtn = document.getElementById('nextBtn');
    //img = document.getElementById('album-image');}

    clickEvents();
}



showPhotoes();

// Button

// const images = ["avatar.jpg", "background-img.jpg"];






function showNextImage() {
    currentIndex++;
    if (currentIndex > photoes.length - 1) {
        currentIndex = 0;
    }
    updateImage();

}

function showPreviousImage() {
    currentIndex--;
    if (currentIndex < 0) {
        currentIndex = photoes.length - 1;
    }
    updateImage();

}


//nextBtn.addEventListener('click', showNextImage);
//prevBtn.addEventListener('click', showPreviousImage);

// document.addEventListener('keydown', function (event) {

//     if (event.key === 'ArrowRight') {
//         showNextImage();
//     } else if (event.key === 'ArrowLeft') {

//         showPreviousImage();
//     }

// })


function updateImage() {
    img.src = photoes[currentIndex].photo_path ;
    img.alt = photoes[currentIndex].photo_name;
    //img.time= photoes[currentIndex].created_at; //add photo 
    photoTitle.textContent = "image name:"+photoes[currentIndex].photo_name;  // 更新名称
    photoTime.textContent = "upload time:"+photoes[currentIndex].created_at;  // 更新上传时间
    
}



function clickEvents() {
    prevBtn.addEventListener('click', showPreviousImage);
    nextBtn.addEventListener('click', showNextImage);

    document.addEventListener('keydown', function (event) {
        if (event.key === 'ArrowRight') {
            showNextImage();
        } else if (event.key === 'ArrowLeft') {
            showPreviousImage();
        }
    });
}


// showNextImage();
// showPreviousImage();

