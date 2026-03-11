const addcollaborator = document.querySelector("#addcollaborator");
addcollaborator.addEventListener("click", function(event) {
    console.log("add collab");
});


const f = document.querySelector("#form");
f.addEventListener("submit", function(event) {
    event.preventDefault();
    const title = document.querySelector("#title");
    const description = document.querySelector("#description");
    const priority = document.querySelector("#priority");
    const status = document.querySelector("#type");
    const estimated_time = document.querySelector("#estimate");
    const collabs = document.querySelector("#collabs");

    if(title.value === "" || description.value === "" || priority.value === "" || status.value === "" || estimated_time.value === "") {
        alert("Veuillez remplir tous les champs obligatoires.");
        console.log("form non valide");
        return;
    }
    window.location.href = "tickets.php";
}); 