```php id="file04"
</div>

<script>
document.addEventListener("DOMContentLoaded",function(){

if(localStorage.getItem("darkmode")=="on"){
document.body.classList.add("dark");
}

});

function darkMode(){

document.body.classList.toggle("dark");

if(document.body.classList.contains("dark")){
localStorage.setItem("darkmode","on");
}else{
localStorage.removeItem("darkmode");
}

}
</script>
```
