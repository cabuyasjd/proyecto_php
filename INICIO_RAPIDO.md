# 🚀 GUÍA RÁPIDA DE INICIO - Sistema de Gestión de Productos

## ⚡ Inicio Rápido (5 minutos)

### Paso 1: Verificar XAMPP
```
1. Abre el Panel de Control de XAMPP
2. Inicia "Apache" (servidor web)
3. Inicia "MySQL" (base de datos)
```

### Paso 2: Iniciar el Servidor
```batch
OPCIÓN A (AUTOMÁTICA - Recomendada):
1. Ve a: c:\xampp\htdocs\proyecto_php
2. Haz doble click en: start-server.bat
3. Espera a que aparezca "Started Laravel development server"

OPCIÓN B (MANUAL):
1. Abre PowerShell
2. Ejecuta: cd c:\xampp\htdocs\proyecto_php
3. Ejecuta: C:\xampp\php\php.exe artisan serve
4. Verás: "Laravel development server started: http://127.0.0.1:8000"
```

### Paso 3: Acceder al Sistema
```
Abre tu navegador web y ve a: http://localhost:8000
```

---

## 📋 Lo Que Se Implementó

### ✅ Base de Datos (MySQL)
- Base de datos: **cabuyasjd**
- Tabla: **products** (id, name, quantity, category)
- 8 productos de ejemplo pre-cargados

### ✅ Funcionalidades CRUD

| Operación | Acceso | Descripción |
|-----------|--------|-------------|
| **Listar** | http://localhost:8000 | Ver todos los productos en tabla |
| **Crear** | Botón "➕ Nuevo Producto" | Agregar nuevo producto con formulario |
| **Editar** | Botón "✏️ Editar" | Modificar datos del producto |
| **Eliminar** | Botón "🗑️ Eliminar" | Borrar producto con confirmación |

### ✅ Validaciones Implementadas

**Campo Nombre:**
- Máximo 100 caracteres
- Solo letras, números, espacios y guiones
- Obligatorio

**Campo Cantidad:**
- Número entero entre 1 y 999999
- Obligatorio

**Campo Categoría:**
- Máximo 50 caracteres
- Solo letras, números y espacios
- Obligatorio

---

## 🎮 Cómo Usar

### Crear un Producto

```
1. Click en "➕ Nuevo Producto"
2. Llena los campos:
   - Nombre: "iPhone 15 Pro"
   - Cantidad: "50"
   - Categoría: "Teléfonos"
3. Click en "✓ Guardar Producto"
4. ¡Producto creado! Aparece en el listado
```

### Editar un Producto

```
1. En el listado, haz click en "✏️ Editar"
2. Modifica los datos que desees
3. Click en "✓ Actualizar Producto"
4. ¡Producto actualizado!
```

### Eliminar un Producto

```
1. En el listado, haz click en "🗑️ Eliminar"
2. Confirma cuando te pregunte
3. ¡Producto eliminado!
```

---

## 📚 Documentación

En el proyecto encontrarás:

1. **SETUP_GUIDE.md** - Guía completa de instalación (4000+ palabras)
2. **VALIDACIONES.md** - Documentación detallada de validaciones (5000+ palabras)
3. **RESUMEN_EJECUTIVO.md** - Resumen del proyecto y requisitos cumplidos

---

## 🛠️ Requisitos Técnicos

- ✅ PHP 8.1+ (XAMPP lo incluye)
- ✅ MySQL 5.7+ (XAMPP lo incluye)
- ✅ Composer (ya está configurado en el proyecto)

---

## 🔒 Características de Seguridad

- ✅ Validaciones en servidor (Laravel)
- ✅ Protección CSRF en formularios
- ✅ Prevención SQL Injection (Eloquent ORM)
- ✅ Mensajes de error seguros
- ✅ Validaciones con expresiones regulares

---

## 💻 Tecnologías Usadas

| Tecnología | Versión | Propósito |
|-----------|---------|----------|
| Laravel | 11.x | Framework PHP MVC |
| MySQL | 5.7+ | Base de datos |
| Bootstrap | 5 | Framework CSS |
| Blade | 11.x | Motor de templates |
| PHP | 8.1+ | Lenguaje de programación |

---

## 🎨 Estándar de Codificación

El proyecto sigue **PSR-12**:
- Clases: PascalCase (ProductController)
- Métodos: camelCase (storeProduct)
- Variables: descriptivas ($productName)
- Comentarios: claros y detallados
- Indentación: 4 espacios

---

## 📊 Estructura de Carpetas

```
proyecto_php/
├── app/Http/Controllers/ProductController.php
├── app/Models/Product.php
├── resources/views/products/
│   ├── index.blade.php (Listado)
│   ├── create.blade.php (Crear)
│   └── edit.blade.php (Editar)
├── routes/web.php
├── database/setup.sql
├── .env
├── SETUP_GUIDE.md
├── VALIDACIONES.md
└── RESUMEN_EJECUTIVO.md
```

---

## 🐛 Solución de Problemas

### El servidor no inicia

**Solución:**
```bash
1. Verifica que XAMPP esté corriendo
2. Asegúrate que el puerto 8000 está disponible
3. Intenta: netstat -ano | findstr :8000
4. Si está ocupado, cambia el puerto: 
   C:\xampp\php\php.exe artisan serve --port=8080
```

### Base de datos no conecta

**Solución:**
```bash
1. Verifica que MySQL está activo en XAMPP
2. Comprueba .env tenga las credenciales correctas
3. Ejecuta: C:\xampp\mysql\bin\mysql -u root
```

### Error "Class not found"

**Solución:**
```bash
1. Ve a la carpeta del proyecto
2. Ejecuta: composer install
```

---

## 📱 Pantallas Disponibles

### 1. Inicio (Listado de Productos)
- Tabla con todos los productos
- Botones para editar y eliminar
- Estadísticas: Total, Stock, Promedio
- Botón para crear nuevo

### 2. Crear Producto
- Formulario de 3 campos
- Validaciones en tiempo real
- Mensajes de error amigables
- Botones: Cancelar, Guardar

### 3. Editar Producto
- Formulario pre-completado
- Mismas validaciones
- Botones: Cancelar, Actualizar

### 4. Confirmación
- Dialogo de confirmación antes de eliminar
- Mensajes de éxito después de cada acción

---

## ✨ Datos de Ejemplo

El sistema incluye estos productos pre-cargados:

1. **Laptop Dell XPS 13** - 25 unidades - Electrónica
2. **Mouse Logitech MX Master** - 45 unidades - Accesorios
3. **Monitor LG 27"** - 15 unidades - Electrónica
4. **Teclado Mecánico Corsair** - 30 unidades - Accesorios
5. **Webcam HD 1080p** - 12 unidades - Accesorios
6. **Micrófono Condenser** - 8 unidades - Audio
7. **Silla Gamer** - 5 unidades - Muebles
8. **Escritorio Gaming** - 3 unidades - Muebles

Puedes crear, editar o eliminar cualquiera de estos.

---

## 🎥 Para tu Video de Explicación

### Puntos a Explicar:

1. **Inicio (0:00-1:00)**
   - Mostrar navegación a http://localhost:8000
   - Explicar interfaz principal

2. **Crear Producto (1:00-3:00)**
   - Ir a "Nuevo Producto"
   - Llenar formulario con datos válidos
   - Mostrar validaciones con datos inválidos
   - Guardar y mostrar resultado

3. **Editar Producto (3:00-4:30)**
   - Hacer click en "Editar"
   - Modificar datos
   - Actualizar y mostrar resultado

4. **Eliminar Producto (4:30-5:30)**
   - Hacer click en "Eliminar"
   - Mostrar confirmación
   - Confirmar y mostrar resultado

5. **Validaciones (5:30-7:00)**
   - Probar campo vacío → Error
   - Probar caracteres especiales → Error
   - Probar cantidad fuera de rango → Error
   - Mostrar mensajes de error en español

6. **Conclusión (7:00-7:30)**
   - Mencionar tecnologías: Laravel, MySQL, Bootstrap, PSR-12
   - Agradecer y despedir

---

## 📞 Información de Contacto

**Repositorio GitHub:**
https://github.com/cabuyasjd/proyecto_php.git

**Documentación:**
- SETUP_GUIDE.md (Instalación completa)
- VALIDACIONES.md (Detalle de validaciones)
- RESUMEN_EJECUTIVO.md (Requisitos cumplidos)

---

## ✅ Checklist de Funcionalidades

- [x] CRUD Completo (Create, Read, Update, Delete)
- [x] Validaciones en todos los campos
- [x] Mensajes de error personalizados
- [x] Base de datos MySQL configurada
- [x] Framework Laravel implementado
- [x] Estándar PSR-12 aplicado
- [x] Interfaz responsiva (Bootstrap 5)
- [x] Código comentado y documentado
- [x] 8 productos de ejemplo incluidos
- [x] Scripts de inicio fácil
- [x] Guías de instalación completas

---

**¡Tu sistema está listo para usar! 🎉**

**Próximos pasos:**
1. Abre XAMPP y activa Apache + MySQL
2. Ejecuta start-server.bat
3. Accede a http://localhost:8000
4. ¡Comienza a gestionar productos!

---

Última actualización: 26 de Junio de 2026
