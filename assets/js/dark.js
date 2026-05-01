function toggleDark(){
document.body.classList.toggle("dark");
localStorage.setItem("dark", document.body.classList.contains("dark") ? "on":"off");
}

window.onload = function(){
if(localStorage.getItem("dark") === "on"){
document.body.classList.add("dark");
}
}