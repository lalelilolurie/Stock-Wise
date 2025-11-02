document.addEventListener("DOMContentLoaded", () => {
  // ---------- GLOBAL VARIABLES ----------
  const FETCH_URL = "/admin/products/fetch"; // GET - load all products
  const STORE_URL = "/admin/products"; // POST - create new product
  const UPDATE_URL = (id) => `/admin/products/${id}`; // PUT - update product
  const DELETE_URL = (id) => `/admin/products/${id}`; // DELETE - delete product

  let products = [];
  let editId = null;

  const addBtn = document.querySelector(".add-product-btn");
  const tableBody = document.querySelector("tbody");

  // ---------- CREATE MODALS ----------
  const modalContainer = document.createElement("div");
  modalContainer.innerHTML = `
    <div class="modal-overlay hidden"></div>

    <!-- ADD/EDIT PRODUCT MODAL -->
    <div class="modal hidden" id="productModal">
      <h2 id="modalTitle">Add Product</h2>
      <form id="productForm">
        <label for="productName">Product Name</label>
        <input type="text" id="productName" required>

        <label for="stock">Stock</label>
        <input type="number" id="stock" min="0" required>

        <label for="description">Description</label>
        <textarea id="description"></textarea>

        <label for="supplier">Supplier</label>
        <input type="text" id="supplier" required>

        <label for="date">Date</label>
        <input type="date" id="date" required>

        <div class="modal-actions">
          <button type="submit" class="save-btn">Save</button>
          <button type="button" id="cancelProduct" class="cancel-btn">Cancel</button>
        </div>
      </form>
    </div>

    <!-- DELETE CONFIRMATION MODAL -->
    <div class="modal hidden" id="deleteModal">
      <h2>Are you sure you want to DELETE this product?</h2>
      <div class="modal-actions">
        <button id="confirmDelete" class="delete-btn">Delete</button>
        <button id="cancelDelete" class="cancel-btn">Cancel</button>
      </div>
    </div>
  `;
  document.body.appendChild(modalContainer);

  const overlay = document.querySelector(".modal-overlay");
  const productModal = document.getElementById("productModal");
  const deleteModal = document.getElementById("deleteModal");
  const form = document.getElementById("productForm");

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

  document.getElementById("cancelProduct").addEventListener("click", () => closeModal(productModal));
  document.getElementById("cancelDelete").addEventListener("click", () => closeModal(deleteModal));
  overlay.addEventListener("click", () => {
    closeModal(productModal);
    closeModal(deleteModal);
  });

  // ---------- LOAD PRODUCTS ----------
  function loadProducts() {
    fetch(FETCH_URL)
      .then(res => res.json())
      .then(data => {
        products = Array.isArray(data) ? data : [];
        renderTable();
      })
      .catch(err => console.error("Error loading products:", err));
  }

  // ---------- RENDER TABLE ----------
  function renderTable() {
    tableBody.innerHTML = "";
    if (products.length === 0) {
      tableBody.innerHTML = `<tr><td colspan="7">No products found.</td></tr>`;
      return;
    }

    products.forEach((p, i) => {
      const row = document.createElement("tr");
      row.dataset.id = p.id;
      row.innerHTML = `
        <td>${i + 1}</td>
        <td>${p.productname}</td>
        <td>${p.stock}</td>
        <td>${p.description || ""}</td>
        <td>${p.supplier}</td>
        <td>${p.date}</td>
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

  // ---------- ADD PRODUCT ----------
  addBtn.addEventListener("click", () => {
    editId = null;
    document.getElementById("modalTitle").textContent = "Add Product";
    openModal(productModal);
  });

  // ---------- SAVE PRODUCT ----------
  form.addEventListener("submit", (e) => {
    e.preventDefault();

    const productData = {
      productname: document.getElementById("productName").value.trim(),
      stock: parseInt(document.getElementById("stock").value),
      description: document.getElementById("description").value.trim(),
      supplier: document.getElementById("supplier").value.trim(),
      date: document.getElementById("date").value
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
      body: JSON.stringify(productData)
    })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          loadProducts(); // reload products table
          closeModal(productModal);
        } else {
          alert("Error saving product: " + (data.error || "Unknown"));
          console.error(data);
        }
      })
      .catch(err => console.error("Error saving product:", err));
  });

  // ---------- EDIT & DELETE PRODUCT ----------
  tableBody.addEventListener("click", (e) => {
    // Edit
    if (e.target.classList.contains("edit-btn")) {
      const row = e.target.closest("tr");
      const id = row.dataset.id;
      const product = products.find(p => p.id == id);

      if (!product) return;

      editId = id;
      document.getElementById("modalTitle").textContent = "Edit Product";
      document.getElementById("productName").value = product.productname;
      document.getElementById("stock").value = product.stock;
      document.getElementById("description").value = product.description;
      document.getElementById("supplier").value = product.supplier;
      document.getElementById("date").value = product.date;

      openModal(productModal);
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
            products = products.filter(p => p.id != id);
            renderTable();
            closeModal(deleteModal);
          })
          .catch(err => console.error("Error deleting product:", err));
      };
    }
  });

  // ---------- INITIAL LOAD ----------
  loadProducts();
});
