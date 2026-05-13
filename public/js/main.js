const sidebar = document.querySelector("nav"),
sidebarToggle = document.querySelector(".sidebar-toggle");

// Side bare toggole

// Uplead candidate image 
function dragNdrop(event) {
    let fileName = URL.createObjectURL(event.target.files[0]);
    let preview = document.getElementById("preview");
    let previewImg = document.createElement("img");
    previewImg.setAttribute("src", fileName);
    preview.innerHTML = "";
    preview.appendChild(previewImg);
}


// Hide infos for varification 
function check() {
    let checkBox = document.getElementById("terms-checkbox");
    let btn = document.getElementById("hide");

    if (checkBox.checked == true){
        btn.style.display = "block";
    } else {
        btn.style.display = "none";
    }
}