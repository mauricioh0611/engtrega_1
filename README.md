# 📋 CRUD Básico - PHP + SQLite

[![GitHub](https://img.shields.io/badge/Repositorio-GitHub-181717?style=flat&logo=github)](https://github.com/mauricioh0611/engtrega_1.git)

Aplicación web CRUD (Crear, Leer, Actualizar, Eliminar) desarrollada en **PHP** con base de datos **SQLite** para la gestión de tareas.

## 📑 Tabla de Contenidos

- [Descripción](#-descripción)
- [Requisitos](#-requisitos)
- [Instalación](#-instalación)
- [Ejecución](#-ejecución)
- [Estructura del Proyecto](#-estructura-del-proyecto)
- [Funcionalidades](#-funcionalidades)
- [Base de Datos](#-base-de-datos)
- [Capturas de Pantalla](#-capturas-de-pantalla)
- [Tecnologías](#-tecnologías)
- [Licencia](#-licencia)

## 📖 Descripción

Este proyecto implementa un sistema CRUD básico para la gestión de tareas. Permite crear, visualizar, editar y eliminar tareas, así como cambiar su estado entre "pendiente" y "completada". La aplicación utiliza **SQLite** como motor de base de datos, lo que la hace portable y no requiere configuración adicional de servidores de base de datos.

> Proyecto desarrollado para el **Módulo de Integración Continua**.

## ✅ Requisitos

- **PHP** 8.0 o superior
- Extensión **PDO** habilitada (viene incluida por defecto en PHP)
- Extensión **SQLite3** habilitada
- **Composer** (opcional, no requerido para este proyecto)

Para verificar que tienes PHP instalado correctamente:

```bash
php -v
```

## 🔧 Instalación

### 1. Clonar el repositorio

```bash
git clone https://github.com/mauricioh0611/engtrega_1.git
cd engtrega_1
```

### 2. Iniciar el servidor de desarrollo

```bash
php -S localhost:8080
```

### 3. Acceder a la aplicación

Abre tu navegador y visita:

```
http://localhost:8080
```

> ⚠️ La base de datos se crea automáticamente al ejecutar la aplicación por primera vez.

## 🚀 Ejecución

### Servidor de desarrollo

```bash
php -S localhost:8080
```

### Puerto personalizado

```bash
php -S localhost:3000
```

### Escuchando en todas las interfaces

```bash
php -S 0.0.0.0:8080
```

## 📁 Estructura del Proyecto

```
crud-php-sqlite/
├── 📄 index.php          # Aplicación principal (CRUD + UI)
├── 📄 db.php             # Conexión a la base de datos SQLite
├── 📄 style.css          # Estilos de la interfaz
├── 📄 .gitignore         # Archivos ignorados por Git
├── 📄 README.md          # Documentación del proyecto
├── 🗄️ database.sqlite    # Base de datos (se genera automáticamente)
└── 📁 .git/              # Repositorio Git
```

## ✨ Funcionalidades

### ➕ Crear Tarea
- Formulario con campos: título (obligatorio) y descripción (opcional)
- Validación del lado del servidor

### 📋 Listar Tareas
- Tabla con todas las tareas registradas
- Visualización de ID, título, descripción, estado y fecha de creación
- Ordenadas por fecha de creación descendente

### ✏️ Actualizar Tarea
- Editar título, descripción y estado
- Formulario reutilizable para crear/editar
- Botón de cancelar para volver al listado

### 🗑️ Eliminar Tarea
- Confirmación antes de eliminar
- Eliminación directa desde el listado

### ✅ Cambio Rápido de Estado
- Marcar como completada/pendiente con un solo clic
- Feedback visual inmediato

### 🎨 Interfaz de Usuario
- Diseño moderno con gradiente
- Mensajes de notificación con animaciones
- Diseño responsive adaptado a móviles
- Badges de estado con colores semánticos

## 🗄️ Base de Datos

### Esquema de la tabla `tareas`

| Campo        | Tipo          | Descripción                        |
|-------------|---------------|------------------------------------|
| `id`        | INTEGER (PK)  | Identificador único (autoincremental) |
| `titulo`    | TEXT (NOT NULL)| Título de la tarea                 |
| `descripcion` | TEXT         | Descripción detallada de la tarea  |
| `estado`    | TEXT (DEFAULT 'pendiente') | Estado: `pendiente` o `completada` |
| `created_at` | DATETIME (DEFAULT CURRENT_TIMESTAMP) | Fecha de creación |

### Tecnología
- **SQLite** - Base de datos embebida sin necesidad de servidor
- **PDO** - Capa de abstracción para la conexión a la base de datos
- La base de datos se almacena en el archivo `database.sqlite`

## 📸 Capturas de Pantalla

> *Disponible próximamente*

## 🛠️ Tecnologías

| Tecnología | Versión | Propósito |
|------------|---------|-----------|
| PHP        | 8.5.4   | Lenguaje de programación backend |
| SQLite     | 3.x     | Motor de base de datos embebido |
| HTML5      | -       | Estructura de la interfaz |
| CSS3       | -       | Estilos y diseño responsive |
| PDO        | -       | Conexión segura a la base de datos |

### Flujo de Commits

```
├── 📌 chore: inicializar repositorio Git con .gitignore
├── 📌 feat: agregar conexión a base de datos SQLite con PDO
├── 📌 feat: implementar CRUD completo con interfaz de usuario
├── 📌 style: agregar estilos CSS modernos y responsive
└── 📌 docs: agregar README con documentación del proyecto
```

## 👥 Integrantes

| Nombre | Rol |
|--------|-----|
| **Nelson Enriquez Aguilar** | Desarrollador |
| **Alvaro Holguin Vega** | Desarrollador |
| **Mauricio Hurtado** | Desarrollador |
| **Nestor Antonio Romero Guerrero** | Desarrollador |

## 📄 Licencia

Este proyecto está bajo la **Licencia MIT**. Consulta el archivo `LICENSE` para más información.

---

<p align="center">
  <strong>Politecnico GranColombiano</strong><br>
  <strong>Módulo de Integración Continua</strong><br>
  Desarrollado para fines educativos
</p>
