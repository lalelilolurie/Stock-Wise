document.addEventListener("DOMContentLoaded", () => {
  // ---------- GLOBAL VARIABLES ----------
  const FETCH_URL = "/admin/suppliers/fetch"; // GET - load all suppliers
  const STORE_URL = "/admin/suppliers"; // POST - create new supplier
  const UPDATE_URL = (id) => `/admin/suppliers/${id}`; // PUT - update supplier
  const DELETE_URL = (id) => `/admin/suppliers/${id}`; // DELETE - delete supplier

  let suppliers = [];
  let editId = null;

  const addBtn = document.querySelector(".add-product-btn");
  const tableBody = document.querySelector("tbody");

  // ---------- CREATE MODALS ----------
  const modalContainer = document.createElement("div");
  modalContainer.innerHTML = `
    <div class="modal-overlay hidden"></div>

    <!-- ADD/EDIT SUPPLIER MODAL -->
    <div class="modal hidden" id="supplierModal">
      <h2 id="modalTitle">Add Supplier</h2>
      <form id="supplierForm">
        <label for="supplierName">Supplier Name</label>
        <input type="text" id="supplierName" required>

        <div class="modal-actions">
          <button type="submit" class="save-btn">Save</button>
          <button type="button" id="cancelSupplier" class="cancel-btn">Cancel</button>
        </div>
      </form>
    </div>

    <!-- DELETE CONFIRMATION MODAL -->
    <div class="modal hidden" id="deleteModal">
      <h2>Are you sure you want to DELETE this supplier?</h2>
      <div class="modal-actions">
        <button id="confirmDelete" class="delete-btn">Yes, Delete</button>
        <button id="cancelDelete" class="cancel-btn">Cancel</button>
      </div>
    </div>
  `;
  document.body.appendChild(modalContainer);

  const overlay = document.querySelector(".modal-overlay");
  const supplierModal = document.getElementById("supplierModal");
  const deleteModal = document.getElementById("deleteModal");
  const form = document.getElementById("supplierForm");

  // ---------- MODAL FUNCTIONS ----------
  function openModal(modal) {
    overlay.classList.remove("hidden");
    modal.classList.remove("hidden");
  }

  function closeModal(modal) {
    overlay.classList.add("hidden");
    modal.classList.add("hidden");
    form.reset();
    editId = null;
  }

  document.getElementById("cancelSupplier").addEventListener("click", () => closeModal(supplierModal));
  document.getElementById("cancelDelete").addEventListener("click", () => closeModal(deleteModal));
  overlay.addEventListener("click", () => {
    closeModal(supplierModal);
    closeModal(deleteModal);
  });

  // ---------- LOAD SUPPLIERS ----------
  function loadSuppliers() {
    fetch(FETCH_URL)
      .then(res => res.json())
      .then(data => {
        suppliers = Array.isArray(data) ? data : [];
        renderTable();
      })
      .catch(err => console.error("Error loading suppliers:", err));
  }

  // ---------- RENDER TABLE ----------
  function renderTable() {
    tableBody.innerHTML = "";
    if (suppliers.length === 0) {
      tableBody.innerHTML = `<tr><td colspan="3">No suppliers found.</td></tr>`;
      return;
    }

    suppliers.forEach((s, i) => {
      const row = document.createElement("tr");
      row.dataset.id = s.id;
      row.innerHTML = `
        <td>${i + 1}</td>
        <td>${s.suppliername}</td>
        <td>
          <div class="btn-group">
            <button class="edit-btn">Edit</button>
            <button class="delete-btn">Delete</button>
          </div>
        </td>
      `;
      tableBody.appendChild(row);
    });
  }

  // ---------- ADD SUPPLIER ----------
  addBtn.addEventListener("click", () => {
    editId = null;
    document.getElementById("modalTitle").textContent = "Add Supplier";
    openModal(supplierModal);
  });

  // ---------- SAVE SUPPLIER ----------
  form.addEventListener("submit", (e) => {
    e.preventDefault();

    const supplierData = {
      suppliername: document.getElementById("supplierName").value.trim()
    };

    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    const url = editId ? UPDATE_URL(editId) : STORE_URL;
    const method = editId ? "PUT" : "POST";

    fetch(url, {
      method,
      headers: {
        "X-CSRF-TOKEN": csrfToken,
        "Content-Type": "application/json"
      },
      body: JSON.stringify(supplierData)
    })
      .then(res => res.json())
      .then(() => {
        loadSuppliers();
        closeModal(supplierModal);
      })
      .catch(err => console.error("Error saving supplier:", err));
  });

  // ---------- EDIT & DELETE SUPPLIER ----------
  tableBody.addEventListener("click", (e) => {
    // Edit
    if (e.target.classList.contains("edit-btn")) {
      const row = e.target.closest("tr");
      const id = row.dataset.id;
      const supplier = suppliers.find(s => s.id == id);

      if (!supplier) return;

      editId = id;
      document.getElementById("modalTitle").textContent = "Edit Supplier";
      document.getElementById("supplierName").value = supplier.suppliername;

      openModal(supplierModal);
    }

    // Delete
    if (e.target.classList.contains("delete-btn")) {
      const row = e.target.closest("tr");
      const id = row.dataset.id;

      openModal(deleteModal);
      document.getElementById("confirmDelete").onclick = () => {
        fetch(DELETE_URL(id), {
          method: "DELETE",
          headers: {
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
          },
        })
          .then(res => res.json())
          .then(() => {
            suppliers = suppliers.filter(s => s.id != id);
            renderTable();
            closeModal(deleteModal);
          })
          .catch(err => console.error("Error deleting supplier:", err));
      };
    }
  });

  // ---------- INITIAL LOAD ----------
  loadSuppliers();
});
