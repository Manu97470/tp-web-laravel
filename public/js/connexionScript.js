


const f = document.querySelector("#connexion-connection-form");
f.addEventListener("submit", function(event) {
    event.preventDefault();
    var erreur = 0;
    var requiredFieldsFilled = true;
    const a = document.querySelector("#userid-error");
    const b = document.querySelector("#password-required-error");
    const c = document.querySelector("#password-error");
    const d = document.querySelector("#userid-invalid-error");
    a.classList.add("titanic");
    b.classList.add("titanic");
    c.classList.add("titanic");
    const userid = document.querySelector("#userid");
    const userpwd = document.querySelector("#password");
    console.log(userid.value,userpwd.value);
    // if(userid.value === "" || userpwd.value === "") {
    //     console.log("Il manque l'username ou le mot de passe");
    //     //alert("Il manque l'username ou le mot de passe");
    //     a.classList.remove("titanic");
    //     b.classList.remove("titanic");
    //     c.classList.add("titanic");
    //     userid.value = "";
    //     userpwd.value = "";
    //     return;
    // }
    if(userid.value === "") {
        console.log("identifiant requis");
        //alert("identifiant requis");
        a.classList.remove("titanic");  
        userid.value = "";
        requiredFieldsFilled = false;
        erreur++;
    }
    if(userpwd.value === "") {
        console.log("mot de passe requis");
        //alert("mot de passe requis");
        b.classList.remove("titanic");
        userpwd.value = "";
        requiredFieldsFilled = false;
        erreur++;
    }
    if(!requiredFieldsFilled) {

        erreur++;
    }
    if(userpwd.value.length < 4) {
        console.log("mot de passe trop court");
        //alert("mot de passe trop court");
        c.classList.remove("titanic");
        //c.innerHTML = "Mot de passe trop court (minimum 4 caractères)";
        
        userpwd.value = "";
        erreur++;
    }
    if(erreur === 0) {
        this.submit();
    }
    else {
        
        userpwd.value = "";
        console.log("identifiant inconnu");
        //alert("identifiant inconnu");
    }
});

