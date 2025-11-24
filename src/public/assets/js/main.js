// -----------------------------------------------
// CONFIG
// -----------------------------------------------
const API_URL = "api.php";

// -----------------------------------------------
// NODOS
// -----------------------------------------------
const tbody = document.getElementById("tbody");
const emptyRow = document.getElementById("fila-estado-vacio");
const form = document.getElementById("formCreate");
const msgBox = document.getElementById("msg-crud");
const tituloForm = document.getElementById("titulo-formulario");

const btnCreate = document.getElementById("boton-agregar-usuario");
const btnUpdate = document.getElementById("boton-guardar-cambios");
const loading = document.getElementById("loading");

const inputNombre = document.getElementById("campo-nombre");
const inputEmail = document.getElementById("campo-email");
const inputPassword = document.getElementById("campo-password");
const inputRol = document.getElementById("campo-rol");

let editingId = null;

// -----------------------------------------------
// HELPERS
// -----------------------------------------------
function showMessage(type, text) {
    msgBox.className = type ? `crud-status ${type}` : "crud-status";
    msgBox.textContent = text;

    if (type) {
        setTimeout(() => {
            msgBox.className = "crud-status";
            msgBox.textContent = "";
        }, 2000);
    }
}

function setLoading(state) {
    // btnCreate.disabled = state;
    // loading.hidden = !state;
}

function escapeHTML(value) {
    return String(value)
        .replaceAll("&", "&amp;")
        .replaceAll("<", "&lt;")
        .replaceAll(">", "&gt;")
        .replaceAll('"', "&quot;")
        .replaceAll("'", "&#39;");
}

// -----------------------------------------------
// CLEAN FORM
// -----------------------------------------------
function clearForm() {
    inputNombre.value = "";
    inputEmail.value = "";
    inputRol.value = "admin";
    inputPassword.value = "";
    inputPassword.disabled = false;
    tituloForm.innerHTML = "Agregar nuevo usuario";
}

// -----------------------------------------------
// RENDER
// -----------------------------------------------
function renderTable(users) {
    tbody.innerHTML = "";

    if (!Array.isArray(users) || users.length === 0) {
        emptyRow.hidden = false;
        return;
    }

    emptyRow.hidden = true;

    users.forEach((user) => {
        const tr = document.createElement("tr");
        tr.innerHTML = `
            <td>${(user.id)}</td>
            <td>${escapeHTML(user.nombre)}</td>
            <td>${escapeHTML(user.email)}</td>
            <td>${escapeHTML(user.rol)}</td>
            <td>
                <button class="editar" data-id="${user.id}">Editar</button>
                <button class="eliminar" data-id="${user.id}">Eliminar</button>
            </td>
        `;
        tbody.appendChild(tr);
    });
}

// -----------------------------------------------
// API CALL WRAPPER
// -----------------------------------------------
async function api(action, body = null) {
    const options = {
        method: body ? "POST" : "GET",
        headers: { "Content-Type": "application/json" },
        body: body ? JSON.stringify(body) : null
    };

    const resp = await fetch(`${API_URL}?action=${action}`, options);
    return resp.json();
}

// -----------------------------------------------
// LOAD DATA
// -----------------------------------------------
async function loadUsers() {
    try {
        const json = await api("list");
        if (!json.ok) throw new Error(json.error);
        renderTable(json.data);
    } catch (e) {
        showMessage("error", e.message);
    }
}

// -----------------------------------------------
// FORM SUBMIT (CREATE OR UPDATE)
// -----------------------------------------------
form.addEventListener("submit", async e => {
    e.preventDefault();

    const nombre = inputNombre.value.trim();
    const email = inputEmail.value.trim();
    const rol = inputRol.value.trim();
    const password = inputPassword.value.trim();

    if (!nombre || !email || !rol || (!editingId && !password)) {
        return showMessage("error", "Completa todos los campos obligatorios");
    }

    const action = editingId ? "update" : "create";

    const data = editingId
        ? { id: editingId, nombre, email, rol }
        : { nombre, email, rol, password };

    console.log(data);

    try {
        setLoading(true);

        const json = await api(action, data);

        if (!json.ok) {
            showMessage("error", json.error);
            return;
        }

        showMessage("success",
            editingId ? "Usuario actualizado" : "Usuario creado"
        );

        form.reset();
        editingId = null;
        btnCreate.hidden = false;
        btnUpdate.hidden = true;
        inputPassword.disabled = false;

        loadUsers();
        clearForm();

    } catch (e) {
        showMessage("error", e.message);
    } finally {
        setLoading(false);
    }
});

// -----------------------------------------------
// UPDATE OR DELETE
// -----------------------------------------------
tbody.addEventListener("click", async (e) => {
    const id = e.target.dataset.id;

    if (e.target.classList.contains("editar")) {
        try {
            const json = await api("list");
            if (!json.ok) throw new Error(json.error);

            const user = json.data.find(u => u.id == id);
            if (!user) return showMessage("error", "Usuario no encontrado");

            editingId = user.id;

            tituloForm.textContent = "Editar usuario";

            inputNombre.value = user.nombre;
            inputEmail.value = user.email;
            inputRol.value = user.rol;
            inputPassword.value = "";
            inputPassword.disabled = true;

            btnCreate.hidden = true;
            btnUpdate.hidden = false;

        } catch (err) {
            showMessage("error", err.message);
        }
    }

    if (e.target.classList.contains("eliminar")) {
        if (!confirm("¿Seguro que deseas eliminar este usuario?")) return;

        try {
            const json = await api("delete", { id });
            if (!json.ok) throw new Error(json.error);

            showMessage("success", "Usuario eliminado");
            loadUsers();

        } catch (err) {
            showMessage("error", err.message);
        }
    }
});

// -----------------------------------------------
// INIT
// -----------------------------------------------
loadUsers();