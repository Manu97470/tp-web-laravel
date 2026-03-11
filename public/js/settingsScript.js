const f = document.querySelector("#settings-form");
f.addEventListener("submit", function(event) {
    event.preventDefault();
    const name = document.querySelector("#name");
    const email = document.querySelector("#email");
    const password = document.querySelector("#password");
    const type = document.querySelector("#type");
    if(name.value == "" || email.value == "" || password.value == "" ) {
        console.log("Il manque des informations personnelles");
        return;
    }
    alert("Informations mises à jour");
    window.location.href = "dashboard.php";
});