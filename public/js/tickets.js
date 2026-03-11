const new_ticket = document.querySelector("#newTicket");
new_ticket.addEventListener("click", function (event) {
  window.location.href = "ticketsForm.php";
});

const remove_ticket = document.querySelectorAll(".ticket-btn-delete");
for (let i = 0; i < remove_ticket.length; i++) {
  remove_ticket[i].addEventListener("click", function (event) {
    console.log("delete ticket");
  });
}

const facturableBtn = document.querySelector("#facturableBtn");
let isFacturableFiltered = false;
facturableBtn.addEventListener("click", function (event) {
  //console.log("filter facturable tickets");
  isFacturableFiltered = !isFacturableFiltered;
  const type = document.querySelectorAll(".ticket-tag-type");
  for (let i = 0; i < type.length; i++) {
    if (isFacturableFiltered) {
      if (type[i].textContent === "Facturable") {
        const tr = type[i].parentElement.parentElement;
        tr.classList.remove("titanic");
      } else {
        const tr = type[i].parentElement.parentElement;
        tr.classList.add("titanic");
      }
    } else {
      const tr = type[i].parentElement.parentElement;
      tr.classList.remove("titanic");
    }
  }
});
