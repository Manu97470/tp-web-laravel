const f = document.querySelector("#form");
f.addEventListener("submit", function(event) {
    event.preventDefault();
    const name = document.querySelector("#name");
    const client = document.querySelector("#client");
    const manager = document.querySelector("#manager");
    if(name.value == "" || client.value == "" || manager.value == "") {
        console.log("Il manque des informations sur le projet");
        return;
    }
    window.location.href = "projects.php";
    
});