# ensayo_api_php_puro

Claro Jose 🙌. Te armo un argumento para un archivo **README.md** que documente el backend que te organicé, explicando el objetivo, la estructura y cómo usarlo.

---

# 📝 Proyecto Backend – Mesa de Ayuda (PHP + PDO)

Este proyecto es un **backend en PHP puro** diseñado como base para una aplicación de **mesa de ayuda**.
El sistema permite registrar, consultar, actualizar y eliminar usuarios, y está pensado para escalar fácilmente hacia la gestión de **tickets de soporte técnico**, incluyendo priorización, asignación, seguimiento y cierre de incidencias.

El backend se conecta a una base de datos **MySQL** utilizando **PDO** y sigue una arquitectura modular con separación de responsabilidades:

* **Router (Front Controller)**: gestiona las rutas y métodos HTTP.
* **Controllers**: manejan las solicitudes y respuestas HTTP.
* **Services**: contienen la lógica de negocio y validaciones.
* **DAO (Data Access Object)**: se encarga del acceso seguro a la base de datos mediante `prepared statements`.
* **Config**: contiene la configuración centralizada en un archivo `.env.php`.

---

## 🚀 Tecnologías utilizadas

* **PHP 8+** (sin frameworks, PHP puro).
* **MySQL 5.7+ / 8.0** (modelo relacional).
* **PDO** para conexión segura a la base de datos.
* **JSON** como formato de intercambio de datos.

---

## 📂 Estructura del proyecto

```
backend/
│── config/
│   ├── .env.php          # Variables de entorno (host, db, user, pass)
│   └── Database.php      # Conexión a MySQL con PDO
│
│── controllers/
│   └── UsuarioController.php
│
│── dao/
│   └── UsuarioDAO.php    # Operaciones CRUD en la tabla usuarios
│
│── services/
│   └── UsuarioService.php
│
│── router/
│   └── index.php         # Router básico tipo Front Controller
│
│── public/
│   └── index.php         # Punto de entrada público
```

---

## 📌 Rutas disponibles (Usuarios)

### 1. Listar todos los usuarios

`GET /usuarios`

### 2. Obtener un usuario por ID

`GET /usuarios/{id}`

### 3. Crear un usuario

`POST /usuarios`
Body JSON:

```json
{ "nombre": "Pedro" }
```

### 4. Actualizar un usuario

`PUT /usuarios/{id}`
Body JSON:

```json
{ "nombre": "Pedro Gómez" }
```

### 5. Eliminar un usuario

`DELETE /usuarios/{id}`

---

## 🔒 Seguridad

* Uso de **PDO con sentencias preparadas** para prevenir SQL Injection.
* Posibilidad de integrar **JWT** o tokens de sesión para autenticación.
* Validaciones de entrada básicas en `UsuarioService.php`.
