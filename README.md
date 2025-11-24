# Mini CRUD AJAX con Login y Sociograma

Este proyecto es un sistema de gestión de usuarios con **creación, edición, eliminación y listado en tiempo real usando AJAX**, además de un módulo adicional de **Sociograma**. Todo se maneja mediante PHP y JSON, sin necesidad de recargar la página.

---

## Tecnologías utilizadas

- **Frontend:** HTML5, CSS3, JavaScript (fetch API)  
- **Backend:** PHP 8  
- **Almacenamiento:** JSON (simula base de datos)  
- **Seguridad:** Login con control de roles (`admin` / `user`)  
- **Extras:** Formularios dinámicos, validación de campos, mensajes de estado.

---

## Estructura del proyecto

```text
mini_crud_ajax_v2/
│
├─ docker/
│ └─ apache.conf
│
├─ .vscode/
│ ├─ extensions.json
│ └─ settings.json
│
├─ .dockerignore
├─ docker-compose.yml
├─ Dockerfile # (opcional)
│
├─ src/
├─ api.php # Lógica de acciones CRUD (no público)
├─ auth.php # Lógica de login/logout/me (no público)
│
├─ storage/
│ └─ data.json # Persistencia (protegido por Apache)
│
└─ public/
│ └─ api.php # Front-controller público → requiere ../api.php
│ └─ auth.php # Front-controller público → requiere ../auth.php
│ └─ index_ajax.html
│ └─ login.php
│ └─ sociograma.php
│ └─ logout.php
│ └─ assets/
│  ├─ css/
│  │ └─ styles.css
│  └─ js/
│    └─ main.js
│    └─ login.js

```

---

## Funcionalidades principales

### CRUD de Usuarios
- **Agregar usuario:** mediante formulario con AJAX. Se valida:
  - Nombre (máx. 60 caracteres)
  - Email (único y válido)
  - Contraseña (mín. 8 caracteres)
  - Rol (`admin` o `user`)
- **Editar usuario:** carga los datos en el mismo formulario. Cambios reflejados en la tabla y JSON.
- **Eliminar usuario:** eliminación con confirmación y actualización en la tabla.
- **Listado de usuarios:** tabla dinámica con actualización en tiempo real.

### Sociograma
- Formulario para registrar información personal, preferencias de colaboración, roles, comunicación, herramientas, bienestar y logística.
- Validación de campos y persistencia mediante `old_field()` y `field_error()`.
- Integrable al CRUD actual para manejar usuarios con perfil sociograma.

### Seguridad
- Login obligatorio para acceder al CRUD o al Sociograma.
- Roles diferenciados: solo los `admin` pueden ver y modificar usuarios.
- Control de sesiones y cierre de sesión seguro.

---

## Instalación

1. Clonar el repositorio en tu servidor local (XAMPP, WAMP, LAMP, etc.):

```bash
git clone https://tu-repo.git
```

2. Asegurarte de tener PHP 8+ y habilitar json y mbstring.
3. Configurar permisos de escritura en la carpeta donde se almacenan los JSON (data/users.json).
- Abrir en el navegador:
  http://localhost/index.php

  Usuario admin por defecto:
  Email: admin@monlau.com
  Contraseña: Admin123!

### Uso

- Agregar nuevo usuario: rellenar el formulario y presionar “Agregar usuario”.
- Editar usuario: clic en el botón “Editar”, modificar datos y presionar “Guardar cambios”.
- Eliminar usuario: clic en “Eliminar” y confirmar.
- Sociograma: rellenar campos adicionales para registrar información del usuario.

### Notas importantes

- Los IDs de los usuarios son incrementales y únicos, evitando conflictos si se elimina un usuario.
- Los passwords se guardan encriptados con password_hash().
- El sistema funciona sin base de datos, usando un archivo JSON como almacenamiento.
- Para producción, se recomienda migrar a MySQL y aplicar medidas de seguridad adicionales.

### Estructura de archivos JSON (usuarios)
```bash
[
  {
    "id": 1,
    "nombre": "Ana Pérez",
    "email": "ana@example.com",
    "password": "$2y$10$...",
    "rol": "admin"
  }
]
```