const projectTabButtons = document.querySelectorAll("[data-project-tab-button]");

if (projectTabButtons.length > 0) {
  const detailsPanel = document.querySelector('[data-project-tab-panel="details"]');
  const ticketsPanel = document.querySelector('[data-project-tab-panel="tickets"]');
  const ticketsMessage = document.querySelector("#project-tickets-message");
  const ticketsList = document.querySelector("#project-tickets-list");
  const ticketsTabButton = document.querySelector('[data-project-tab-button="tickets"]');
  const ticketModal = document.querySelector("#project-ticket-modal");
  const closeTicketModalButton = document.querySelector("#close-project-ticket-modal");
  const ticketModalTitle = document.querySelector("#project-ticket-modal-title");
  const ticketModalStatus = document.querySelector("#project-ticket-modal-status");
  const ticketModalPriority = document.querySelector("#project-ticket-modal-priority");
  const ticketModalFacturable = document.querySelector("#project-ticket-modal-facturable");
  const ticketModalDescription = document.querySelector("#project-ticket-modal-description");
  let ticketsLoaded = false;

  function showPanel(panelName) {
    if (detailsPanel) {
      const isDetailsPanelActive = panelName === "details";
      detailsPanel.classList.toggle("is-active", isDetailsPanelActive);
      detailsPanel.hidden = !isDetailsPanelActive;
    }

    if (ticketsPanel) {
      const isTicketsPanelActive = panelName === "tickets";
      ticketsPanel.classList.toggle("is-active", isTicketsPanelActive);
      ticketsPanel.hidden = !isTicketsPanelActive;
    }

    projectTabButtons.forEach(function (button) {
      const isActive = button.dataset.projectTabButton === panelName;
      button.classList.toggle("is-active", isActive);
      button.setAttribute("aria-selected", isActive ? "true" : "false");
    });
  }

  function resetTicketsDisplay() {
    ticketsMessage.hidden = true;
    ticketsMessage.textContent = "";
    ticketsList.innerHTML = "";
  }

  function openTicketModal(ticket) {
    if (
      !ticketModal ||
      !ticketModalTitle ||
      !ticketModalStatus ||
      !ticketModalPriority ||
      !ticketModalFacturable ||
      !ticketModalDescription
    ) {
      return;
    }

    ticketModalTitle.textContent = ticket.title;
    ticketModalStatus.textContent = ticket.status;
    ticketModalPriority.textContent = ticket.priority;
    ticketModalFacturable.textContent = ticket.facturable ? "Facturable" : "Inclus";
    ticketModalDescription.textContent = ticket.description || "Aucune description disponible.";
    ticketModal.showModal();
  }

  function renderTickets(tickets) {
    ticketsList.innerHTML = "";

    tickets.forEach(function (ticket) {
      const row = document.createElement("tr");
      const titleCell = document.createElement("td");
      const titleLink = document.createElement("a");
      const statusCell = document.createElement("td");
      const priorityCell = document.createElement("td");
      const typeCell = document.createElement("td");
      const collaboratorsCell = document.createElement("td");
      const actionsCell = document.createElement("td");

      row.dataset.ticketId = ticket.id;
      row.dataset.usersCount = ticket.users_count;

      titleLink.href = "#";
      titleLink.textContent = ticket.title;
      titleLink.className = "ui-link";
      titleLink.addEventListener("click", function (event) {
        event.preventDefault();
        openTicketModal(ticket);
      });
      titleCell.appendChild(titleLink);
      statusCell.textContent = ticket.status;
      priorityCell.textContent = ticket.priority;
      typeCell.textContent = ticket.facturable ? "Facturable" : "Inclus";
      collaboratorsCell.textContent = ticket.users_count ?? 0;

      if (ticket.has_access) {
        const viewLink = document.createElement("a");
        viewLink.href = `/tickets/${ticket.id}`;
        viewLink.textContent = "Voir";
        viewLink.className = "ui-link";
        actionsCell.appendChild(viewLink);
      } else if (ticket.status === "closed") {
        actionsCell.textContent = "Pas accès";
      } else {
        const joinLink = document.createElement("a");
        joinLink.href = "#";
        joinLink.textContent = "Rejoindre";
        joinLink.className = "ui-link";
        joinLink.dataset.joinTicket = "true";
        joinLink.dataset.ticketId = ticket.id;
        actionsCell.appendChild(joinLink);
      }

      const removeButton = document.createElement("button");
      removeButton.type = "button";
      removeButton.textContent = "Supprimer du projet";
      removeButton.className = "ui-button ui-button-danger";
      removeButton.dataset.removeFromProject = "true";
      removeButton.dataset.ticketId = ticket.id;

      if (actionsCell.childNodes.length > 0) {
        actionsCell.appendChild(document.createTextNode(" "));
      }

      actionsCell.appendChild(removeButton);

      row.appendChild(titleCell);
      row.appendChild(statusCell);
      row.appendChild(priorityCell);
      row.appendChild(typeCell);
      row.appendChild(collaboratorsCell);
      row.appendChild(actionsCell);

      ticketsList.appendChild(row);
    });
  }

  async function loadTickets() {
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
  }

  projectTabButtons.forEach(function (button) {
    button.addEventListener("click", async function () {
      const panelName = button.dataset.projectTabButton;

      showPanel(panelName);

      if (panelName === "tickets") {
        await loadTickets();
      }
    });
  });

  if (ticketModal && closeTicketModalButton) {
    closeTicketModalButton.addEventListener("click", function () {
      ticketModal.close();
    });
  }

  showPanel("details");
}
