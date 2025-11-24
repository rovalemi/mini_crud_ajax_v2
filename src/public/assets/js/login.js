const formLogin = document.getElementById("formLogin");
const msg = document.getElementById("msg");

function mostrarMensaje(tipo, texto) {
    msg.className = tipo;
    msg.textContent = texto;

    setTimeout(() => {
        msg.className = "";
        msg.textContent = "";
    }, 2500);
}

formLogin.addEventListener("submit", async (e) => {
    e.preventDefault();

    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value.trim();

    console.log(email, password);

    if (!email || !password) {
        mostrarMensaje("error", "Todos los campos son obligatorios.");
        return;
    }

    try {
        const res = await fetch("/auth.php?action=login", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ email, password })
        });

        const data = await res.json();
        if (!data.ok) throw new Error(data.error);

        // data.data -> usuario con rol
        // const rol = data.data.rol;

        window.location.href = "/index.php";

        // if (rol === "admin") {
        //     window.location.href = "index_ajax.html";
        // } else {
        //     window.location.href = "sociograma.php";
        // }

    } catch (err) {
        mostrarMensaje("error", err.message);
    }
});