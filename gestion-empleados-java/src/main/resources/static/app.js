(() => {
  "use strict";

  const state = {
    employees: [],
    stats: null,
    query: "",
    department: "",
    status: "",
    selectedDepartment: "",
    pendingDeleteId: null,
    activeView: "dashboard"
  };

  const byId = (id) => document.getElementById(id);
  const employeeDialog = byId("employeeDialog");
  const deleteDialog = byId("deleteDialog");
  const employeeForm = byId("employeeForm");
  const formError = byId("formError");
  const toastRegion = byId("toastRegion");
  const statusLabels = {
    ACTIVE: "Activo",
    ON_LEAVE: "De licencia",
    INACTIVE: "Inactivo"
  };
  const departmentIcons = ["i-grid", "i-chart", "i-users", "i-building"];

  function escapeHtml(value) {
    return String(value ?? "").replace(/[&<>"']/g, (character) => ({
      "&": "&amp;",
      "<": "&lt;",
      ">": "&gt;",
      '"': "&quot;",
      "'": "&#39;"
    })[character]);
  }

  async function request(url, options = {}) {
    const response = await fetch(url, {
      ...options,
      headers: {
        Accept: "application/json",
        ...(options.body ? { "Content-Type": "application/json" } : {}),
        ...options.headers
      }
    });

    if (response.status === 204) return null;

    const contentType = response.headers.get("content-type") || "";
    const body = contentType.includes("application/json")
      ? await response.json()
      : await response.text();

    if (!response.ok) {
      const message = body && typeof body === "object" && body.message
        ? body.message
        : `No se pudo completar la solicitud (${response.status}).`;
      throw new Error(message);
    }
    return body;
  }

  function showBanner(message) {
    let banner = byId("apiErrorBanner");
    if (!banner) {
      banner = document.createElement("div");
      banner.id = "apiErrorBanner";
      banner.className = "error-banner";
      banner.setAttribute("role", "alert");
      const main = document.querySelector(".main-content");
      main.prepend(banner);
    }
    banner.replaceChildren();
    const text = document.createElement("span");
    text.textContent = message;
    const dismiss = document.createElement("button");
    dismiss.type = "button";
    dismiss.textContent = "Cerrar";
    dismiss.addEventListener("click", () => banner.remove());
    banner.append(text, dismiss);
  }

  function clearBanner() {
    byId("apiErrorBanner")?.remove();
  }

  function showToast(message, isError = false) {
    const toast = document.createElement("div");
    toast.className = `toast${isError ? " is-error" : ""}`;
    toast.innerHTML = `<svg class="icon" aria-hidden="true"><use href="#${isError ? "i-close" : "i-check"}"></use></svg>`;
    const text = document.createElement("span");
    text.textContent = message;
    toast.append(text);
    toastRegion.append(toast);
    window.setTimeout(() => toast.remove(), 3600);
  }

  function initials(name) {
    return String(name)
      .trim()
      .split(/\s+/)
      .slice(0, 2)
      .map((part) => part.charAt(0).toLocaleUpperCase("es"))
      .join("");
  }

  function formatDate(date) {
    if (!date) return "—";
    const parsed = new Date(`${date}T00:00:00`);
    if (Number.isNaN(parsed.getTime())) return escapeHtml(date);
    return new Intl.DateTimeFormat("es-AR", {
      day: "2-digit",
      month: "short",
      year: "numeric"
    }).format(parsed);
  }

  function getDepartments() {
    return [...new Set(state.employees.map((employee) => employee.department))]
      .filter(Boolean)
      .sort((a, b) => a.localeCompare(b, "es"));
  }

  function filteredEmployees(departmentOverride) {
    const query = state.query.trim().toLocaleLowerCase("es");
    const department = departmentOverride ?? state.department;
    return state.employees.filter((employee) => {
      const searchable = `${employee.name} ${employee.email} ${employee.role} ${employee.department} ${employee.location}`
        .toLocaleLowerCase("es");
      return (!query || searchable.includes(query))
        && (!department || employee.department === department)
        && (!state.status || employee.status === state.status);
    });
  }

  function employeeRow(employee, index) {
    const status = statusLabels[employee.status] || "Sin estado";
    const statusClass = {
      ACTIVE: "status-active",
      ON_LEAVE: "status-on-leave",
      INACTIVE: "status-inactive"
    }[employee.status] || "status-inactive";
    const safeId = Number(employee.id);
    return `<tr>
      <td><div class="person-cell"><span class="person-avatar" data-tone="${index % 5}">${escapeHtml(initials(employee.name))}</span><span class="person-meta"><strong>${escapeHtml(employee.name)}</strong><small>${escapeHtml(employee.email)}</small></span></div></td>
      <td><span class="department-pill"><i></i>${escapeHtml(employee.department)}</span></td>
      <td>${escapeHtml(employee.location)}</td>
      <td><span class="status-pill ${statusClass}">${escapeHtml(status)}</span></td>
      <td>${formatDate(employee.hireDate)}</td>
      <td><span class="row-actions">
        <button class="row-action" type="button" data-action="edit" data-id="${safeId}" aria-label="Editar ${escapeHtml(employee.name)}" title="Editar"><svg class="icon"><use href="#i-edit"></use></svg></button>
        <button class="row-action" type="button" data-action="delete" data-id="${safeId}" aria-label="Quitar a ${escapeHtml(employee.name)}" title="Quitar"><svg class="icon"><use href="#i-trash"></use></svg></button>
      </span></td>
    </tr>`;
  }

  function renderTable(tbody, employees, limit) {
    if (!tbody) return;
    if (!employees.length) {
      tbody.innerHTML = '<tr><td class="empty-row" colspan="6">No encontramos personas con esos filtros. Probá con otra búsqueda.</td></tr>';
      return;
    }
    const visible = typeof limit === "number" ? employees.slice(0, limit) : employees;
    tbody.innerHTML = visible.map(employeeRow).join("");
  }

  function renderEmployeeTables() {
    const employees = filteredEmployees();
    renderTable(byId("employeeRows"), employees, 5);
    renderTable(byId("directoryRows"), employees);
    byId("tableCount").textContent = employees.length === state.employees.length
      ? `Mostrando ${Math.min(5, employees.length)} de ${employees.length} personas`
      : `${employees.length} ${employees.length === 1 ? "persona encontrada" : "personas encontradas"}`;
    byId("directoryCount").textContent = `${employees.length} ${employees.length === 1 ? "persona" : "personas"}`;
    byId("directoryCountFooter").textContent = `${employees.length} ${employees.length === 1 ? "persona en el directorio" : "personas en el directorio"}`;
    byId("navEmployeeCount").textContent = state.employees.length;
    const rosterEmployees = state.selectedDepartment
      ? filteredEmployees(state.selectedDepartment)
      : [];
    renderTable(byId("departmentRows"), rosterEmployees);
    if (state.selectedDepartment) {
      byId("departmentRosterTitle").textContent = state.selectedDepartment;
      byId("departmentRosterSubtitle").textContent = `${rosterEmployees.length} ${rosterEmployees.length === 1 ? "persona forma" : "personas forman"} parte de esta área.`;
    } else {
      byId("departmentRosterTitle").textContent = "Personas del equipo";
      byId("departmentRosterSubtitle").textContent = "Elegí un departamento para filtrar el directorio.";
    }
  }

  function populateDepartmentControls() {
    const departments = getDepartments();
    ["departmentFilter", "directoryDepartment"].forEach((id) => {
      const select = byId(id);
      const current = state.department;
      select.innerHTML = '<option value="">Todos los departamentos</option>'
        + departments.map((department) => `<option value="${escapeHtml(department)}">${escapeHtml(department)}</option>`).join("");
      select.value = departments.includes(current) ? current : "";
    });
    byId("departmentOptions").innerHTML = departments
      .map((department) => `<option value="${escapeHtml(department)}"></option>`)
      .join("");
  }

  function renderDepartments() {
    const counts = state.stats?.departments || [];
    const max = Math.max(1, ...counts.map((item) => item.employees));
    const list = byId("departmentList");
    list.innerHTML = counts.length
      ? counts.slice(0, 5).map((item) => `<div class="department-row">
          <span class="department-row-name">${escapeHtml(item.department)}</span>
          <span class="department-row-track"><span style="--bar-width:${Math.round(item.employees / max * 100)}%"></span></span>
          <strong class="department-row-count">${item.employees}</strong>
        </div>`).join("")
      : '<p class="department-empty">Todavía no hay departamentos para mostrar.</p>';

    byId("departmentCards").innerHTML = counts.length
      ? counts.map((item, index) => `<button class="department-card${state.selectedDepartment === item.department ? " is-selected" : ""}" type="button" data-department="${escapeHtml(item.department)}">
          <span class="department-card-mark"><svg class="icon"><use href="#${departmentIcons[index % departmentIcons.length]}"></use></svg></span>
          <strong>${item.employees}</strong>
          <h3>${escapeHtml(item.department)}</h3>
          <p>${item.employees === 1 ? "persona en el área" : "personas en el área"}</p>
          <svg class="icon"><use href="#i-arrow"></use></svg>
        </button>`).join("")
      : '<p class="department-empty">Agregá empleados para crear el mapa de áreas.</p>';
    byId("departmentTotal").textContent = `${counts.length} ${counts.length === 1 ? "área" : "áreas"}`;
  }

  function renderReports() {
    const stats = state.stats;
    if (!stats) return;
    document.querySelector("[data-report-total]").textContent = stats.total;
    document.querySelector("[data-report-active]").textContent = stats.active;
    document.querySelector("[data-report-departments]").textContent = stats.departmentCount;
    const max = Math.max(1, ...stats.departments.map((item) => item.employees));
    byId("reportBars").innerHTML = stats.departments.length
      ? stats.departments.map((item) => `<div class="report-bar-row">
          <span class="report-bar-label">${escapeHtml(item.department)}</span>
          <span class="report-bar-track"><span style="--bar-width:${Math.round(item.employees / max * 100)}%"></span></span>
          <strong class="report-bar-value">${item.employees}</strong>
        </div>`).join("")
      : '<p class="department-empty">No hay información suficiente para este informe.</p>';
    const inactive = Math.max(0, stats.total - stats.active - stats.onLeave);
    const statuses = [
      { label: "Activas", value: stats.active },
      { label: "De licencia", value: stats.onLeave },
      { label: "Inactivas", value: inactive }
    ];
    byId("reportStatus").innerHTML = statuses.map((item) => `<div class="report-status-row">
        <i></i><span>${item.label}</span><strong>${item.value}</strong>
        <span class="report-status-track"><span style="--bar-width:${stats.total ? Math.round(item.value / stats.total * 100) : 0}%"></span></span>
      </div>`).join("");
  }

  function renderDashboard() {
    const stats = state.stats;
    if (!stats) return;
    byId("statTotal").textContent = stats.total;
    byId("statActive").textContent = stats.active;
    byId("statLeave").textContent = stats.onLeave;
    byId("statNew").textContent = stats.newHires;
    byId("legendActive").textContent = stats.active;
    byId("legendLeave").textContent = stats.onLeave;
    byId("legendInactive").textContent = Math.max(0, stats.total - stats.active - stats.onLeave);
    const activeRate = stats.total ? Math.round(stats.active / stats.total * 100) : 0;
    const leaveRate = stats.total ? Math.round(stats.onLeave / stats.total * 100) : 0;
    byId("activeRate").textContent = `${activeRate}%`;
    byId("statusDonut").style.setProperty("--active-share", `${activeRate}%`);
    byId("statusDonut").style.setProperty("--leave-share", `${leaveRate}%`);
  }

  function renderAll() {
    populateDepartmentControls();
    renderDashboard();
    renderDepartments();
    renderReports();
    renderEmployeeTables();
  }

  async function refreshData() {
    try {
      const [employees, stats] = await Promise.all([
        request("/api/employees"),
        request("/api/dashboard")
      ]);
      if (!Array.isArray(employees)) {
        throw new Error("El servidor devolvió un directorio con formato inesperado.");
      }
      if (!stats || !Array.isArray(stats.departments)) {
        throw new Error("El servidor devolvió estadísticas con formato inesperado.");
      }
      state.employees = employees;
      state.stats = stats;
      const departments = getDepartments();
      if (!departments.includes(state.department)) state.department = "";
      if (!departments.includes(state.selectedDepartment)) state.selectedDepartment = "";
      clearBanner();
      renderAll();
    } catch (error) {
      showBanner(`No se pudo cargar la información: ${error.message}`);
      byId("employeeRows").innerHTML = `<tr><td class="empty-row" colspan="6">${escapeHtml(error.message)}</td></tr>`;
      byId("directoryRows").innerHTML = `<tr><td class="empty-row" colspan="6">${escapeHtml(error.message)}</td></tr>`;
    }
  }

  function setView(view) {
    if (!document.querySelector(`[data-page="${CSS.escape(view)}"]`)) return;
    state.activeView = view;
    document.querySelectorAll("[data-page]").forEach((page) => {
      const active = page.dataset.page === view;
      page.hidden = !active;
      page.classList.toggle("is-active", active);
    });
    document.querySelectorAll(".nav-link[data-view]").forEach((link) => {
      const active = link.dataset.view === view;
      link.classList.toggle("is-active", active);
      if (active) link.setAttribute("aria-current", "page");
      else link.removeAttribute("aria-current");
    });
    const sectionNames = {
      dashboard: "Resumen",
      employees: "Empleados",
      departments: "Departamentos",
      reports: "Informes"
    };
    byId("currentSection").textContent = sectionNames[view];
    document.body.classList.remove("menu-open");
  }

  function syncSearchInputs(value) {
    state.query = value;
    ["employeeSearch", "directorySearch", "globalSearch"].forEach((id) => {
      const input = byId(id);
      if (input && input.value !== value) input.value = value;
    });
    renderEmployeeTables();
  }

  function syncFilters(department, status) {
    state.department = department;
    state.status = status;
    ["departmentFilter", "directoryDepartment"].forEach((id) => {
      const select = byId(id);
      if (select && select.value !== department) select.value = department;
    });
    ["statusFilter", "directoryStatus"].forEach((id) => {
      const select = byId(id);
      if (select && select.value !== status) select.value = status;
    });
    renderEmployeeTables();
  }

  function setFormError(message) {
    formError.textContent = message;
    formError.hidden = !message;
  }

  function openEmployeeForm(employee) {
    employeeForm.reset();
    setFormError("");
    const fields = employeeForm.elements;
    fields.id.value = employee?.id ?? "";
    fields.name.value = employee?.name ?? "";
    fields.email.value = employee?.email ?? "";
    fields.phone.value = employee?.phone ?? "";
    fields.role.value = employee?.role ?? "";
    fields.department.value = employee?.department ?? "";
    fields.location.value = employee?.location ?? "";
    fields.status.value = employee?.status ?? "ACTIVE";
    fields.hireDate.value = employee?.hireDate ?? new Date().toLocaleDateString("en-CA");
    byId("dialogEyebrow").textContent = employee ? "ACTUALIZAR PERSONA" : "NUEVA PERSONA";
    byId("dialogTitle").textContent = employee ? "Editar información" : "Sumar al equipo";
    byId("saveEmployee").lastChild.textContent = employee ? "Guardar cambios" : "Guardar empleado";
    employeeDialog.showModal();
    fields.name.focus();
  }

  async function saveEmployee(event) {
    event.preventDefault();
    if (!employeeForm.reportValidity()) return;
    const formData = new FormData(employeeForm);
    const id = formData.get("id");
    const employee = Object.fromEntries(formData.entries());
    delete employee.id;
    const saveButton = byId("saveEmployee");
    saveButton.disabled = true;
    setFormError("");
    try {
      await request(id ? `/api/employees/${encodeURIComponent(id)}` : "/api/employees", {
        method: id ? "PUT" : "POST",
        body: JSON.stringify(employee)
      });
      employeeDialog.close();
      await refreshData();
      showToast(id ? "Los datos del empleado se actualizaron." : "El empleado se agregó al equipo.");
    } catch (error) {
      setFormError(error.message);
    } finally {
      saveButton.disabled = false;
    }
  }

  function openDeleteDialog(id) {
    const employee = state.employees.find((item) => item.id === Number(id));
    if (!employee) {
      showToast("No encontramos a esa persona. Actualizá el directorio e intentá de nuevo.", true);
      return;
    }
    state.pendingDeleteId = employee.id;
    byId("deleteCopy").textContent = `${employee.name} dejará de aparecer en el directorio. Esta acción no se puede deshacer.`;
    deleteDialog.showModal();
  }

  async function deleteEmployee() {
    if (state.pendingDeleteId === null) return;
    const button = byId("confirmDelete");
    button.disabled = true;
    try {
      await request(`/api/employees/${encodeURIComponent(state.pendingDeleteId)}`, { method: "DELETE" });
      deleteDialog.close();
      state.pendingDeleteId = null;
      await refreshData();
      showToast("La persona se quitó del directorio.");
    } catch (error) {
      showToast(error.message, true);
    } finally {
      button.disabled = false;
    }
  }

  function handleActionClick(event) {
    const actionButton = event.target.closest("[data-action]");
    if (actionButton) {
      const { action, id } = actionButton.dataset;
      if (action === "add") openEmployeeForm();
      if (action === "edit") {
        const employee = state.employees.find((item) => item.id === Number(id));
        if (employee) openEmployeeForm(employee);
        else showToast("No encontramos a esa persona en el directorio.", true);
      }
      if (action === "delete") openDeleteDialog(id);
      if (action === "close-employee") employeeDialog.close();
      if (action === "close-delete") {
        deleteDialog.close();
        state.pendingDeleteId = null;
      }
      if (action === "menu") document.body.classList.toggle("menu-open");
      if (action === "profile") showToast("Sesión local de administración.");
      if (action === "notifications") showToast("No hay notificaciones nuevas.");
      if (action === "show-note") setView("reports");
      return;
    }

    const viewButton = event.target.closest("[data-view]");
    if (viewButton) {
      setView(viewButton.dataset.view);
      return;
    }

    const departmentCard = event.target.closest("[data-department]");
    if (departmentCard) {
      state.selectedDepartment = departmentCard.dataset.department;
      state.department = state.selectedDepartment;
      populateDepartmentControls();
      renderDepartments();
      renderEmployeeTables();
    }
  }

  function initialize() {
    const dateLabel = new Intl.DateTimeFormat("es-AR", {
      weekday: "long",
      day: "numeric",
      month: "long"
    }).format(new Date());
    byId("currentDate").textContent = `${dateLabel.toLocaleUpperCase("es-AR")} · PANEL DEL EQUIPO`;

    document.addEventListener("click", handleActionClick);
    employeeForm.addEventListener("submit", saveEmployee);
    byId("confirmDelete").addEventListener("click", deleteEmployee);

    ["employeeSearch", "directorySearch", "globalSearch"].forEach((id) => {
      byId(id).addEventListener("input", (event) => syncSearchInputs(event.target.value));
    });

    ["departmentFilter", "directoryDepartment"].forEach((id) => {
      byId(id).addEventListener("change", (event) => {
        state.selectedDepartment = "";
        syncFilters(event.target.value, state.status);
        renderDepartments();
      });
    });

    ["statusFilter", "directoryStatus"].forEach((id) => {
      byId(id).addEventListener("change", (event) => syncFilters(state.department, event.target.value));
    });

    [employeeDialog, deleteDialog].forEach((dialog) => {
      dialog.addEventListener("click", (event) => {
        if (event.target === dialog) dialog.close();
      });
    });

    document.addEventListener("keydown", (event) => {
      if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === "k") {
        event.preventDefault();
        byId("globalSearch").focus();
      }
      if (event.key === "Escape") document.body.classList.remove("menu-open");
    });

    refreshData();
  }

  initialize();
})();
