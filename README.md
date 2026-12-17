# 🚗 AutoSpa Premium — Sistema Web de Gestión para Autolavado

Aplicación web full-stack desarrollada para la gestión integral de un autolavado. Incluye un portal público informativo con consumo de API de clima en tiempo real y un panel administrativo protegido con autenticación segura, dashboard de métricas y operaciones CRUD completas.

> **Nota de evolución:** Este proyecto inició como una entrega académica y fue refactorizado de forma independiente para implementar estándares de seguridad en backend, diseño responsivo moderno y flujos operativos reales.

---

## ✨ Características Principales

### 🌐 Portal Público
* **Clima en Tiempo Real (API REST):** Consumo asíncrono de la API de **Open-Meteo** mediante `fetch` y `async/await` (con manejo de errores `try/catch`) para mostrar la temperatura actual y recomendaciones dinámicas de lavado.
* **Formulario de Contacto Validado:** Validación en cliente con **jQuery**, expresiones regulares para correo electrónico y alertas interactivas con **SweetAlert2**.
* **Diseño Moderno:** Tipografía **Poppins** (Google Fonts), transiciones suaves y componentes estilizados con CSS3.

### 🔐 Panel Administrativo
* **Autenticación Segura:** Migración de consultas tradicionales a **Consultas Preparadas (`mysqli_prepare`)** contra Inyección SQL y encriptación de contraseñas con **hashing bcrypt** (`password_hash` / `password_verify`).
* **Dashboard con KPIs en Vivo:** Tarjetas informativas alimentadas mediante consultas de agregación en SQL (`COUNT`).
* **Gestión Completa de Solicitudes (CRUD):**
  * **Crear:** Registro de citas con carga y validación de comprobantes de pago.
  * **Leer y Filtrar:** Tabla dinámica con **buscador en tiempo real** (JavaScript) por cliente, placas o vehículo, y vista previa de recibos en nueva pestaña.
  * **Actualizar:** Control de flujo de trabajo mediante estados (`Pendiente`, `En Proceso`, `Listo`) validados por lista blanca en servidor.
  * **Eliminar:** Borrado de registros con confirmación modal mediante **SweetAlert2**.

---

## 🛠️ Tecnologías Utilizadas

* **Frontend:** HTML5, CSS3 (Flexbox), JavaScript (ES6+), jQuery, SweetAlert2, Google Fonts.
* **Backend:** PHP 8+, Sesiones nativas, Prepared Statements (`mysqli`).
* **Base de Datos:** MySQL / MariaDB.
* **APIs Externas:** Open-Meteo API.

---

## 🚀 Instalación y Ejecución Local

1. Clona este repositorio dentro de tu servidor local (por ejemplo, `C:/xampp/htdocs/`):
   ```bash
   git clone [https://github.com/DANIEL-GLEZ/autospa-premium.git](https://github.com/DANIEL-GLEZ/autospa-premium.git)
   ```
2. Inicia **Apache** y **MySQL** desde el panel de XAMPP.
3. Abre **phpMyAdmin**, crea una base de datos nueva e importa el archivo `autospa_db.sql` incluido en este repositorio.
4. Verifica las credenciales de conexión en `login/conexion.php`.
5. Abre tu navegador y entra a:
   * **Sitio público:** `http://localhost/autospa-premium/`
   * **Panel admin:** `http://localhost/autospa-premium/login/`

---

## 📸 Capturas de Pantalla

### Portal Público y Clima en Tiempo Real
<img width="1833" height="753" alt="principal" src="https://github.com/user-attachments/assets/2124c766-b49e-4bb8-8fc1-2bff6a749566" />

### Panel Administrativo (Dashboard)
<img width="1820" height="897" alt="iniciopágina" src="https://github.com/user-attachments/assets/8c426dc6-59a7-4dc9-8653-ac98ecc6607a" />

### Gestión de Solicitudes (Buscador y Estados)
<img width="1837" height="717" alt="ver_solicitudes" src="https://github.com/user-attachments/assets/6bb19274-7d8f-4af5-bfef-a06f34b3cef7" />
