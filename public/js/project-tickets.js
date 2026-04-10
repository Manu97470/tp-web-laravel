const projectTabButtons = document.querySelectorAll("[data-project-tab-button]");

if (projectTabButtons.length > 0) {
  const detailsPanel = document.querySelector('[data-project-tab-panel="details"]');
  const ticketsPanel = document.querySelector('[data-project-tab-panel="tickets"]');
  const ticketsMessage = document.querySelector("#project-tickets-message");
  const ticketsList = document.querySelector("#project-tickets-list");
  const ticketsTabButton = document.querySelector('[data-project-tab-button="tickets"]');
  let ticketsLoaded = false;

  const showPanel = (panelName) => {
    if (detailsPanel) {
      detailsPanel.hidden = panelName !== "details";
    }

    if (ticketsPanel) {
      ticketsPanel.hidden = panelName !== "tickets";
    }
  };

  const resetTicketsDisplay = () => {
    ticketsMessage.hidden = true;
    ticketsMessage.textContent = "";
    ticketsList.innerHTML = "";
  };

  const renderTickets = (tickets) => {
    ticketsList.innerHTML = "";

    tickets.forEach((ticket) => {
      const row = document.createElement("tr");
      const ticketLink = document.createElement("a");
      const titleCell = document.createElement("td");
      const statusCell = document.createElement("td");
      const priorityCell = document.createElement("td");
      const typeCell = document.createElement("td");

      ticketLink.href = `/tickets/${ticket.id}`;
      ticketLink.textContent = ticket.title;

      titleCell.appendChild(ticketLink);
      statusCell.textContent = ticket.status;
      priorityCell.textContent = ticket.priority;
      typeCell.textContent = ticket.facturable ? "Facturable" : "Inclus";

      row.appendChild(titleCell);
      row.appendChild(statusCell);
      row.appendChild(priorityCell);
      row.appendChild(typeCell);

      ticketsList.appendChild(row);
    });
  };

  const loadTickets = async () => {
    if (ticketsLoaded || !ticketsTabButton) {
      return;
    }

    const apiUrl = new URL(ticketsTabButton.dataset.apiUrl, window.location.origin);
    apiUrl.searchParams.set("project_id", ticketsTabButton.dataset.projectId);

    resetTicketsDisplay();
    ticketsMessage.hidden = false;
    ticketsMessage.textContent = "Chargement des tickets...";

    try {
      const response = await fetch(apiUrl, {
        headers: {
          Accept: "application/json",
        },
      });

      const data = await response.json();

      if (!response.ok) {
        throw new Error(data.message || "Impossible de recuperer les tickets.");
      }

      if (!Array.isArray(data.tickets) || data.tickets.length === 0) {
        ticketsMessage.textContent = "Aucun ticket lie a ce projet.";
        ticketsLoaded = true;
        return;
      }

      renderTickets(data.tickets);
      ticketsMessage.hidden = true;
      ticketsLoaded = true;
    } catch (error) {
      ticketsMessage.textContent = error.message;
    }
  };

  projectTabButtons.forEach((button) => {
    button.addEventListener("click", async () => {
      const panelName = button.dataset.projectTabButton;

      showPanel(panelName);

      if (panelName === "tickets") {
        await loadTickets();
      }
    });
  });
}
