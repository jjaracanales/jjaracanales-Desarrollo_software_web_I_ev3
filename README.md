# EV3 – Sistema de Gestión de Proyectos con API REST (Laravel 12)

Aplicación web completa para la Evaluación 3 de "Desarrollo de Software Web I". Construida con Laravel 12 (PHP 8.2.29) y MySQL. Evolución de EV2 que incorpora **API REST profesional** con API Resources, autenticación JWT, y CRUD completo tanto para web como API.

## 🚀 Nuevas Funcionalidades EV3

### 📡 **API REST Profesional**
- **API Resources**: Serialización consistente de datos JSON
- **Controlador API separado**: Lógica independiente para API y Web
- **Códigos HTTP estándar**: 200, 201, 204, 404, 422, 500
- **Documentación automática**: Endpoint `/api/estado` con información completa
- **Métodos HTTP completos**: GET, POST, PUT, PATCH, DELETE

### 🔒 **Seguridad Mejorada**
- Autenticación JWT para API y Web
- Middleware de protección en todas las rutas sensibles
- Validación robusta de datos de entrada

### 🎨 **Arquitectura Profesional**
- Separación clara entre controladores Web y API
- API Resources para formateo consistente de respuestas
- Manejo profesional de errores y excepciones

---

## 📋 Requisitos del Sistema
- **PHP**: 8.2.29
- **Composer**: Última versión
- **MySQL**: Servidor en 127.0.0.1:3306
- **Extensiones PHP**: PDO, JSON, OpenSSL

## ⚡ Instalación Rápida

### 1️⃣ **Configuración Inicial**
```bash
# Clonar repositorio
git clone [URL_DEL_REPO]
cd EV3

# Instalar dependencias
composer install

# Configurar entorno
cp .env.example .env
php artisan key:generate
```

### 2️⃣ **Configuración de Base de Datos**
```bash
# Editar .env con credenciales MySQL
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=ev3_proyectos
# DB_USERNAME=tu_usuario
# DB_PASSWORD=tu_password

# Ejecutar migraciones
php artisan migrate
```

### 3️⃣ **Iniciar Aplicación**
```bash
# Levantar servidor
php artisan serve

# Acceder a: http://127.0.0.1:8000
```

---

## 🏗️ Arquitectura del Proyecto

### 📁 **Estructura de Archivos Clave**

```
EV3/
├── 📂 app/
│   ├── 📂 Http/
│   │   ├── 📂 Controllers/
│   │   │   ├── 🆕 Api/
│   │   │   │   └── ProyectoController.php    # 🔥 Controlador API REST
│   │   │   ├── AuthController.php             # Autenticación JWT
│   │   │   ├── HomeController.php             # Página principal
│   │   │   └── ProyectoController.php         # Controlador Web
│   │   ├── 🆕 Resources/
│   │   │   ├── ProyectoResource.php           # 🔥 API Resource individual
│   │   │   └── ProyectoCollection.php         # 🔥 API Resource colección
│   │   └── 📂 Middleware/
│   │       └── JWTAuthMiddleware.php          # Protección JWT
│   ├── 📂 Models/
│   │   ├── Proyecto.php                       # Modelo de proyectos
│   │   └── User.php                           # Modelo de usuarios
│   └── 📂 Services/
│       └── UFService.php                      # Servicio UF Chile
├── �� database/
│   ├── 📂 migrations/
│   │   ├── create_users_table.php
│   │   ├── create_cache_table.php
│   │   ├── create_jobs_table.php
│   │   └── create_proyectos_table.php
│   └── 📂 seeders/
├── 📂 resources/
│   └── 📂 views/
│       ├── 📂 layouts/
│       ├── 📂 auth/
│       ├── 📂 proyectos/
│       ├── 📂 components/
│       └── home.blade.php
├── 📂 routes/
│   ├── api.php                                # 🔥 Rutas API REST
│   └── web.php                                # Rutas Web
└── 📂 public/
    └── index.php
```

### 🔥 **Componentes Nuevos en EV3**

#### **1. API Resources (app/Http/Resources/)**
- **`ProyectoResource.php`**: Formateo JSON individual de proyectos
- **`ProyectoCollection.php`**: Formateo JSON para colecciones con metadatos

#### **2. Controlador API (app/Http/Controllers/Api/)**
- **`ProyectoController.php`**: CRUD completo especializado para API REST

---

## 🌐 API REST - Endpoints Disponibles

### 🔓 **Endpoints Públicos**

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| `GET` | `/api/estado` | Estado y documentación de la API |
| `POST` | `/api/registro` | Registro de nuevos usuarios |
| `POST` | `/api/login` | Autenticación y obtención de JWT |

### 🔒 **Endpoints Protegidos (Requieren JWT)**

| Método | Endpoint | Descripción | Códigos |
|--------|----------|-------------|---------|
| `GET` | `/api/proyectos` | Listar todos los proyectos | 200 |
| `POST` | `/api/proyectos` | Crear nuevo proyecto | 201, 422 |
| `GET` | `/api/proyectos/{id}` | Obtener proyecto específico | 200, 404 |
| `PUT` | `/api/proyectos/{id}` | Actualizar proyecto completo | 200, 404, 422 |
| `PATCH` | `/api/proyectos/{id}` | Actualizar proyecto parcial | 200, 404, 422 |
| `DELETE` | `/api/proyectos/{id}` | Eliminar proyecto | 204, 404 |
| `GET` | `/api/usuario` | Información del usuario autenticado | 200 |

### 📊 **Códigos de Respuesta HTTP**
- **200**: Operación exitosa
- **201**: Recurso creado exitosamente
- **204**: Recurso eliminado (sin contenido)
- **404**: Recurso no encontrado
- **422**: Error de validación de datos
- **500**: Error interno del servidor

---

## 🖥️ Interfaz Web - Rutas Disponibles

### 🔓 **Rutas Públicas**
- `/` - Página principal
- `/registro` - Registro de usuarios
- `/login` - Inicio de sesión

### 🔒 **Rutas Protegidas**
- `/proyectos` - Gestión completa de proyectos (CRUD web)
- `/home` - Panel principal del usuario

---

## 🧪 Probando la API

### **1. Obtener estado de la API**
```bash
curl -X GET http://127.0.0.1:8000/api/estado
```

### **2. Registrar usuario**
```bash
curl -X POST http://127.0.0.1:8000/api/registro \
  -H "Content-Type: application/json" \
  -d '{
    "name": "José Jara",
    "email": "jose@example.com",
    "password": "12345678",
    "password_confirmation": "12345678"
  }'
```

### **3. Iniciar sesión**
```bash
curl -X POST http://127.0.0.1:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "jose@example.com",
    "password": "12345678"
  }'
```

### **4. Listar proyectos (requiere JWT)**
```bash
curl -X GET http://127.0.0.1:8000/api/proyectos \
  -H "Authorization: Bearer TU_JWT_TOKEN"
```

### **5. Crear proyecto**
```bash
curl -X POST http://127.0.0.1:8000/api/proyectos \
  -H "Authorization: Bearer TU_JWT_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "nombre": "Sistema ERP",
    "descripcion": "Sistema de gestión empresarial",
    "fecha_inicio": "2025-09-01",
    "fecha_fin": "2025-12-31",
    "presupuesto": 5000000,
    "estado": "En progreso"
  }'
```

---

## 📈 Mejoras Implementadas en EV3

### **🔄 Comparación EV2 vs EV3**

| Característica | EV2 | EV3 |
|----------------|-----|-----|
| **API REST** | Básica | ✅ Profesional con Resources |
| **Códigos HTTP** | Limitados | ✅ Estándar completo |
| **Controladores** | Mixtos | ✅ Separados Web/API |
| **Documentación** | Manual | ✅ Automática en `/api/estado` |
| **Serialización** | Array simple | ✅ API Resources |
| **Métodos HTTP** | GET, POST | ✅ GET, POST, PUT, PATCH, DELETE |
| **Validación** | Básica | ✅ Robusta con mensajes específicos |

### **🚀 Beneficios de la Nueva Arquitectura**
- **Mantenibilidad**: Código más organizado y separado
- **Escalabilidad**: Fácil agregar nuevos endpoints
- **Profesionalismo**: Respuestas JSON consistentes
- **Documentación**: API autodocumentada
- **Estándares**: Cumple con REST API best practices

---

## 🛠️ Tecnologías Utilizadas

- **🐘 Laravel 12**: Framework PHP moderno
- **�� JWT**: Autenticación stateless
- **📊 MySQL**: Base de datos relacional
- **🎨 Blade**: Motor de plantillas
- **🌐 API Resources**: Serialización profesional
- **🔧 Composer**: Gestión de dependencias
- **📱 Responsive Design**: Compatible con móviles

---

## 📝 Guía de Uso

### **Para Desarrolladores**
1. Revisar `/api/estado` para documentación completa
2. Usar API Resources para mantener consistencia
3. Seguir códigos HTTP estándar
4. Implementar validación robusta

### **Para Testing**
1. Probar endpoints con Postman o curl
2. Verificar autenticación JWT
3. Validar códigos de respuesta
4. Confirmar formato JSON consistente

### **Para Demostración**
1. Mostrar `/api/estado` para documentación
2. Demostrar CRUD completo via API
3. Explicar separación Web/API
4. Mostrar manejo de errores

---

## 🎓 Información Académica

**Asignatura**: Desarrollo de Software Web I  
**Evaluación**: EV3 - Sistema de Gestión de Proyectos  
**Estudiante**: José Jara Canales  
**Institución**: Instituto Profesional San Sebastián  
**Año**: 2025  

### **Objetivos Cumplidos**
✅ Implementación de API REST profesional  
✅ Uso de API Resources para serialización  
✅ Separación de controladores Web/API  
✅ Códigos de respuesta HTTP estándar  
✅ Documentación automática de API  
✅ Autenticación JWT funcional  
✅ CRUD completo con validaciones  

---

**📅 Última actualización**: Septiembre 2025
