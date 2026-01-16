console.log('website.js loaded');



//  let responce1 = await fetch("webSitecreateAlbum.php");
//  let albums1 = await responce1.json();
    


async function showAlbums() {
    const albumsDiv = document.getElementById('albums-container');
    //clear html's albums
    albumsDiv.innerHTML = '';

    //get data from php 
    let responce = await fetch("websitedata.php");
    let albums = await responce.json();

    albums.forEach(album => {

        const albumCard = document.createElement('div');
        albumCard.className = 'album-item';
        if (album.first_img_path) {

            const img = document.createElement('img');
            img.src = album.first_img_path;
            img.alt = album.album_name;
            albumCard.appendChild(img);
        }
        else {
            const placeholder = document.createElement('div');
            placeholder.className = 'no-image';
            placeholder.textContent = 'no image';
            albumCard.appendChild(placeholder);
        }

        const title = document.createElement('h3');
        title.textContent = album.album_name;
        albumCard.appendChild(title);
        const des = document.createElement('p');
        des.textContent = album.description;
        albumCard.appendChild(des);
        albumsDiv.appendChild(albumCard);
        albumCard.dataset.albumId = album.id;

    });
}


function clickAlbum() {
    const albumsDiv = document.getElementById('albums-container');
    console.log('container:', albumsDiv);
    console.log('1111');


    albumsDiv.addEventListener("click", function (event) {

        console.log('22222');

        let target = event.target;

        while (target && !target.classList.contains('album-item')) {
            target = target.parentElement;
        }

        if (!target) {
            return;
        }

        const albumId = target.dataset.albumId;

        // turn to photopage
        window.location.href = 'view_album.php?album_id=' + albumId;
    });
}


const btnCreate = document.getElementById('btnCreate');
const cModal = document.getElementById('modal');

btnCreate.addEventListener('click', function () {
    cModal.style.display = 'block';
})
const btnClose = document.getElementById('btnClose');


btnClose.addEventListener('click', function () {
    cModal.style.display = 'none';
})

const albumName = document.getElementById('inputName');
const albumDes = document.getElementById('textDes');
const btnCreal = document.getElementById('btnCreal');


btnCreal.addEventListener('click', function () {
    cModal.style.display = 'none';

    const albumDiv = document.getElementById('albums-container');
    const albumcard = document.createElement('div');
    albumcard.className = 'album-item';

    const title = document.createElement('h3');
    title.textContent = albumName.value;
    albumcard.appendChild(title);
    const des = document.createElement('p');
    des.textContent = albumDes.value;
    albumcard.appendChild(des);
    albumDiv.appendChild(albumcard);

})


showAlbums();
clickAlbum();





