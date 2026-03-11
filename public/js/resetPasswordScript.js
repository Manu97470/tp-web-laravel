

const f = document.querySelector("#reset-password-form");
f.addEventListener("submit", function(event) {
    event.preventDefault();
    var erreur = 0;
    const userid = document.querySelector("#userid");
    if(userid.value == "") {
        console.log("utilisateur non renseigné");
        document.querySelector("#userid-error").classList.remove("titanic");
        erreur++;
    }
    else {
        document.querySelector("#userid-error").classList.add("titanic");
    }
    if(erreur === 0) {
        this.submit();
        
    
    } 
} 
);