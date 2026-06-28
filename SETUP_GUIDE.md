# 📦 Sistema de Gestión de Productos - Laravel + MySQL

## 📋 Descripción

Sistema completo de gestión de productos desarrollado con **Laravel** y **MySQL**. Implementa operaciones CRUD (Crear, Leer, Actualizar, Eliminar) con validaciones completas, interfaz responsiva y estándar de codificación PSR-12.

---

## ✨ Características

- ✅ **CRUD Completo:** Crear, leer, actualizar y eliminar productos
- ✅ **Validaciones Avanzadas:** Campos requeridos, máximos caracteres, formato de datos
- ✅ **Interfaz Responsiva:** Diseño con Bootstrap 5
- ✅ **Base de Datos MySQL:** Integración completa con MySQL
- ✅ **Estándar PSR-12:** Codificación limpia y profesional
- ✅ **Comentarios Claros:** Documentación en el código
- ✅ **Mensajes de Éxito/Error:** Retroalimentación amigable al usuario

---

## 🗄️ Base de Datos

### Base de datos: `cabuyasjd`

### Tabla: `products`

```sql
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    quantity INT NOT NULL,
    category VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

**Campos:**
- `id` (INT, AUTO_INCREMENT, PRIMARY KEY): Identificador único
- `name` (VARCHAR(100)): Nombre del producto
- `quantity` (INT): Cantidad disponible
- `category` (VARCHAR(50)): Categoría del producto
- `created_at` (TIMESTAMP): Fecha de creación
- `updated_at` (TIMESTAMP): Fecha de última actualización

---

## 🛠️ Requisitos Previos

- **PHP 8.1+** (incluido en XAMPP)
- **MySQL 5.7+** (incluido en XAMPP)
- **Composer** (gestor de dependencias de PHP)
- **XAMPP** (Apache, MySQL, PHP en un paquete)

---

## 🚀 Cómo Iniciar el Proyecto

### 1. **Verificar que XAMPP esté corriendo**

- Abre XAMPP Control Panel
- Inicia **Apache** y **MySQL**

### 2. **Navegar al directorio del proyecto**

```bash
cd c:\xampp\htdocs\proyecto_php
```

### 3. **Instalar dependencias**

```bash
composer install
```

### 4. **Configurar el archivo .env**

El archivo `.env` ya está configurado con:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cabuyasjd
DB_USERNAME=root
DB_PASSWORD=
```

### 5. **Generar clave de aplicación (si es necesario)**

```bash
C:\xampp\php\php.exe artisan key:generate
```

### 6. **Ejecutar servidor de desarrollo**

```bash
C:\xampp\php\php.exe artisan serve
```

El servidor estará disponible en: **http://localhost:8000**

---

## 📱 Uso de la Aplicación

### **Pantalla Principal - Listado**
- Muestra todos los productos en una tabla
- Información: ID, Nombre, Categoría, Cantidad
- Estadísticas: Total de productos, Stock total, Promedio

### **Crear Producto**
- Accede a: **http://localhost:8000/products/create**
- Rellena el formulario:
  - **Nombre:** Máximo 100 caracteres
  - **Cantidad:** Número entre 1 y 999999
  - **Categoría:** Máximo 50 caracteres
- Click en "Guardar Producto"

### **Editar Producto**
- Click en el botón **"✏️ Editar"** en la fila del producto
- Modifica los datos
- Click en "Actualizar Producto"

### **Eliminar Producto**
- Click en el botón **"🗑️ Eliminar"** en la fila del producto
- Confirma la eliminación en el diálogo

---

## ✔️ Validaciones Implementadas

### Campo: Nombre
- ✓ Obligatorio
- ✓ Máximo 100 caracteres
- ✓ Solo acepta: letras, números, espacios, guiones y acentos

### Campo: Cantidad
- ✓ Obligatorio
- ✓ Debe ser un número entero
- ✓ Mínimo: 1
- ✓ Máximo: 999999

### Campo: Categoría
- ✓ Obligatorio
- ✓ Máximo 50 caracteres
- ✓ Solo acepta: letras, números, espacios y acentos

**Mensajes de Error Personalizados:**
Todos los mensajes están traducidos al español y son amigables con el usuario.

---

## 📂 Estructura del Proyecto

```
proyecto_php/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── ProductController.php      # Controlador CRUD
│   └── Models/
│       └── Product.php                    # Modelo de datos
├── database/
│   ├── migrations/
│   │   └── 0001_01_01_000003_create_products_table.php
│   └── setup.sql                          # Script de setup
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php             # Layout principal
│       └── products/
│           ├── index.blade.php           # Listado
│           ├── create.blade.php          # Crear
│           └── edit.blade.php            # Editar
├── routes/
│   └── web.php                            # Rutas
├── .env                                   # Configuración
└── ...
```

---

## 🎨 Estándar de Codificación - PSR-12

El proyecto sigue completamente el estándar **PSR-12**:

- ✓ **Clases en PascalCase:** `ProductController`, `Product`
- ✓ **Métodos en camelCase:** `storeProduct()`, `updateCategory()`
- ✓ **Variables descriptivas:** `$productName`, `$quantityAvailable`
- ✓ **Indentación:** 4 espacios
- ✓ **Comentarios claros:** En cada sección importante
- ✓ **Type hints:** Tipos de parámetros y retorno

### Ejemplo:
```php
public function store(Request $request): RedirectResponse
{
    // Valida los datos del formulario
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:100'],
        'quantity' => ['required', 'integer', 'min:1'],
        'category' => ['required', 'string', 'max:50'],
    ]);

    // Crea el nuevo producto
    Product::create($validated);

    return redirect()->route('products.index')
                    ->with('success', 'Producto creado exitosamente.');
}
```

---

## 🔍 Ejemplos de Uso

### Crear un producto
1. Navega a `http://localhost:8000/products/create`
2. Completa los campos:
   - Nombre: "iPhone 15 Pro"
   - Cantidad: 50
   - Categoría: "Teléfonos"
3. Haz click en "Guardar Producto"
4. Verás un mensaje de éxito

### Editar un producto
1. En el listado, haz click en "✏️ Editar"
2. Modifica los datos
3. Haz click en "Actualizar Producto"

### Eliminar un producto
1. En el listado, haz click en "🗑️ Eliminar"
2. Confirma en el diálogo de confirmación
3. El producto será eliminado

---

## 📊 Información del Sistema

| Aspecto | Detalles |
|--------|----------|
| Framework | Laravel 11.x |
| PHP | 8.1+ |
| Base de Datos | MySQL 5.7+ |
| CSS Framework | Bootstrap 5 |
| Patrón MVC | Sí |
| PSR-12 | Sí |
| Validaciones | Completas |

---

## 🐛 Solución de Problemas

### Error: "SQLSTATE[HY000] [2002] No such file or directory"
**Solución:** Asegúrate de que MySQL está corriendo en XAMPP

### Error: "Class not found"
**Solución:** Ejecuta `composer install`

### Error: "Application key missing"
**Solución:** Ejecuta `C:\xampp\php\php.exe artisan key:generate`

---

## 📝 Notas Adicionales

- Los productos tienen timestamps automáticos de creación y actualización
- El sistema mantiene índices en campos `name` y `category` para mejor rendimiento
- Las validaciones se realizan tanto en el servidor (Laravel) como se pueden mejorar en el cliente
- Los mensajes de error se muestran de forma amigable en español

---

## 👨‍💻 Autor

Desarrollado como proyecto de gestión de productos con Laravel y MySQL.

---

## 📄 Licencia

Este proyecto es de código abierto y puede ser utilizado libremente.

---

**¡Gracias por usar el Sistema de Gestión de Productos!** 📦✨
