# 🏫 SuperAula - Sistema de Gestión Escolar

Sistema de gestión integral para una escuela primaria especial, diseñado para digitalizar la administración de alumnos, personal y el seguimiento pedagógico cualitativo de los estudiantes.

## 📋 Descripción del Proyecto

SuperAula nace para resolver las necesidades específicas de una institución educativa especial. A diferencia de un sistema escolar tradicional, el enfoque está puesto en el **seguimiento pedagógico cualitativo** (no en calificaciones numéricas) y en la **integridad de los datos históricos** a lo largo de los ciclos lectivos.

El sistema está dividido en tres módulos principales:
- **Gestión de Personal:** Alta, baja lógica y asignación de roles (Director/a, Secretario/a, Coordinador/a, Maestro/a).
- **Gestión de Alumnos:** Alta de alumnos con sus tutores, registros médicos (documentos adjuntos) y matriculación en cursos/talleres.
- **Seguimiento Pedagógico (Informes):** Panel para que el maestro registre informes de progreso por trimestre, y para que la coordinación/dirección audite el historial completo del alumno por ciclo lectivo.

## 🚀 Tecnologías Utilizadas

- **Backend:** PHP 8.x / Laravel 11/12
- **Frontend:** AdminLTE 3 (Bootstrap 4), Blade, JavaScript (jQuery)
- **Base de Datos:** MySQL / MariaDB
- **Control de Acceso:** Spatie Laravel Permission (Roles y Middlewares)
- **Tablas Dinámicas:** DataTables (Server-Side Processing para búsquedas eficientes)
- **Alertas:** SweetAlert2
- **Gestión de Archivos:** Laravel Storage (Fotos de personas y documentos PDF)
- **Generación de PDF / Impresión:** Vistas de impresión optimizadas con CSS `@media print`
- **Herramientas de desarrollo:** Composer, NPM, Vite, Git

## 👥 Roles y Permisos

El sistema implementa una arquitectura de control de acceso basada en roles (RBAC):

| Rol | Permisos Principales |
| :--- | :--- |
| **Directora / Secretaria** | Acceso total al sistema (Personal, Designaciones, Matrículas, Alumnos). Pueden dar de baja/reactivar usuarios. |
| **Coordinadora** | Gestión de Alumnos, Matrículas y acceso al panel de seguimiento de informes pedagógicos. |
| **Maestro** | Acceso exclusivo a "Mis Cursos" (designaciones del ciclo actual), listado de alumnos por taller/curso y creación/lectura de informes pedagógicos. |

## 📸 Capturas de Pantalla

![Dashboard de Administración](docs/screenshots/dashboard.png)
*Panel principal con estadísticas de la institución.*

![Panel de Mis Cursos](docs/screenshots/mis-cursos.png)
*Vista del rol Maestro con sus designaciones del ciclo actual.*

![Historial de Informes](docs/screenshots/historial-informes.png)
*Acordeón de historial pedagógico por ciclo lectivo y materia.*

![Gestión de Personal](docs/screenshots/personal.png)
*Listado de personal con roles y switch de activos/inactivos.*

## ⚙️ Cómo Instalar y Correr el Proyecto

Seguí estos pasos para correr el proyecto en tu entorno local:

### Requisitos previos
- PHP >= 8.1
- Composer
- Node.js y NPM
- MySQL o MariaDB (XAMPP, Laragon, etc.)

### Pasos

1. **Clonar el repositorio:**
   ```bash
   git clone https://github.com/TU-USUARIO/superaula-portfolio.git
   cd superaula-portfolio
   ```
2. **Instalar dependencias de PHP:**
    ```bash
    composer install
    ```
3. **Instalar dependencias de JavaScript:**
    ```bash
    npm install
    ```
4. **Configurar el archivo de entorno:**
    ```bash
    cp .env.example .env
    ```
    Editá .env y configurá tu conexión a la base de datos:
   ```bash
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=superaula
    DB_USERNAME=root
    DB_PASSWORD=
   ```
5. **Generar la clave de la aplicación:**
    ```bash
    php artisan key:generate
    ```
6. **Crear el enlace simbólico para los archivos:**
    ```bash
    php artisan storage:link
    ```
7. **Ejecutar las migraciones y seeders:**
    ```bash
    php artisan migrate:fresh --seed
    ```
8. **Compilar los assets del frontend:**
    ```bash
    npm run build
    ```
9. **Iniciar el servidor:**
    ```bash
    php artisan serve
    ```
    Y en otra terminal (si querés modo desarrollo con recarga automática):
   ```bash
   npm run dev
   ```
10. Acceder al sistema:
    Abrí tu navegador en `http://127.0.0.1:8000`.

## 👤 Usuarios de Prueba (Seeders)

| Email	| Rol | Contraseña |
| :--- | :--- | :--- |
| directora@gmail.com |	Directora |	12345678 |

## 🏗️ Decisiones de Diseño Destacadas

Baja Lógica: No se borran registros físicos. Se utiliza estado = 'inactivo' y SoftDeletes en matrículas/designaciones para preservar la auditoría y el historial.

Seguimiento Cualitativo: Los informes pedagógicos no usan notas numéricas, sino estados como En Desarrollo, Progreso Favorable y Requiere Acompañamiento.

Búsqueda Server-Side: La tabla de tutores utiliza procesamiento del lado del servidor para mantener el rendimiento incluso con grandes volúmenes de datos.

Impresión Limpia: Las vistas de informes incluyen reglas @media print para imprimir solo el documento sin la interfaz del sistema.

Seguridad en Profundidad: Se ocultan botones según el rol en la UI (Blade) y se protegen las rutas con middlewares de Spatie.




