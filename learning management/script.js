let files = [];

window.onload = function(){

let stored = localStorage.getItem("lectureFiles");

if(stored){
files = JSON.parse(stored);
}

displayFiles();

}

function openUpload(){
document.getElementById("uploadModal").style.display="flex";
}

function closeUpload(){
document.getElementById("uploadModal").style.display="none";
}

function uploadFile(){

let input = document.getElementById("fileInput");
let subject = document.getElementById("subject").value;

let file = input.files[0];

if(!file){
alert("Select a file");
return;
}

let reader = new FileReader();

reader.onload = function(e){

let newFile = {
name:file.name,
subject:subject,
data:e.target.result
};

files.push(newFile);

localStorage.setItem("lectureFiles",JSON.stringify(files));

displayFiles();

};

reader.readAsDataURL(file);

}

function displayFiles(){

let grid = document.getElementById("fileGrid");

if(!grid) return;

grid.innerHTML="";

let filtered = files.filter(file => 
pageSubject === "All" || file.subject === pageSubject
);

filtered.forEach((file,index)=>{

let card = document.createElement("div");
card.className="fileCard";

card.innerHTML=`
<h3>${file.name}</h3>
<p>${file.subject}</p>
<button class="openBtn">Open</button>
<button class="deleteBtn">Delete</button>
`;

card.querySelector(".openBtn").onclick=function(){
window.open(file.data);
};

card.querySelector(".deleteBtn").onclick=function(){
files.splice(index,1);
localStorage.setItem("lectureFiles",JSON.stringify(files));
displayFiles();
};

grid.appendChild(card);

});

}

function toggleFolder(folderId){

let folder = document.getElementById(folderId);

if(folder.style.display === "none"){
folder.style.display = "block";
}else{
folder.style.display = "none";
}

}

function openFile(filename){
    let url = 'view.php?file=' + encodeURIComponent(filename);
    let newWindow = window.open(url, '_blank');
    if (!newWindow || newWindow.closed || typeof newWindow.closed === 'undefined') {
        // popup blocked, fallback to same tab
        window.location.href = url;
    }
}