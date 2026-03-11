

const f = document.querySelector("#new-password-form");
f.addEventListener("submit", function(event) {
    event.preventDefault();
    var erreur = 0;
    const newpwd = document.querySelector("#new-password-input");
    const confirmpwd = document.querySelector("#confirm-new-password-input");
    if(newpwd.value == "" || confirmpwd.value == "") {
        console.log("Il manque le mot de passe ou la confirmation");
        document.querySelector("#new-password-error").classList.remove("titanic");
        erreur++;
    }else {
        document.querySelector("#new-password-error").classList.add("titanic");
    }
    if(newpwd.value.length <= 4) {
        console.log("mot de passe trop court");
        document.querySelector("#new-password-error").classList.remove("titanic");
        erreur++;
    }else {
        document.querySelector("#new-password-error").classList.add("titanic");
    }
    if(newpwd.value !== confirmpwd.value) {
        console.log("les mots de passe ne correspondent pas");
        document.querySelector("#confirm-new-password-error").classList.remove("titanic");
        erreur++
    }else {
        document.querySelector("#confirm-new-password-error").classList.add("titanic");
    }
    if(erreur === 0) {
        this.submit();
    }
});