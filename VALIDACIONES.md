# 🔒 Validaciones del Sistema - Documentación Detallada

## 📋 Resumen de Validaciones

El sistema implementa validaciones exhaustivas en cada operación CRUD para garantizar la integridad de los datos. Las validaciones se aplican en el servidor (Laravel) con mensajes de error amigables traducidos al español.

---

## 🎯 Validaciones por Campo

### 1️⃣ Campo: **Nombre del Producto**

| Validación | Detalles | Ejemplo |
|-----------|----------|---------|
| **Requerido** | El campo no puede estar vacío | ❌ Campo vacío → "El nombre del producto es obligatorio." |
| **Tipo de datos** | Debe ser texto (string) | ✅ "Laptop Dell" |
| **Longitud máxima** | Máximo 100 caracteres | ❌ 101 caracteres → "El nombre no puede exceder 100 caracteres." |
| **Formato permitido** | Letras, números, espacios, guiones y acentos | ✅ "iPhone 15 Pro - Edición Especial" |
| | | ❌ "Laptop@Home!!" → "El nombre solo puede contener letras, números, espacios y guiones." |

**Patrón de validación:**
```regex
^[a-zA-Z0-9\s\-\_\.áéíóúñ]+$/i
```

**Casos válidos:**
- ✅ "MacBook Pro M3"
- ✅ "Monitor LG 27\""
- ✅ "Silla Gamer - Roja"
- ✅ "Teclado Mecánico Corsair K95"

**Casos inválidos:**
- ❌ "" (vacío)
- ❌ "Producto@#$" (caracteres especiales no permitidos)
- ❌ "A" × 101 (excede 100 caracteres)

---

### 2️⃣ Campo: **Cantidad**

| Validación | Detalles | Ejemplo |
|-----------|----------|---------|
| **Requerido** | El campo no puede estar vacío | ❌ Campo vacío → "La cantidad es obligatoria." |
| **Tipo de datos** | Debe ser un número entero | ❌ "50.5" → "La cantidad debe ser un número entero." |
| **Valor mínimo** | Mínimo 1 unidad | ❌ "0" o "-5" → "La cantidad debe ser mayor a 0." |
| **Valor máximo** | Máximo 999999 unidades | ❌ "1000000" → "La cantidad no puede exceder 999999 unidades." |

**Rango válido:** 1 - 999999

**Casos válidos:**
- ✅ "1" (una unidad)
- ✅ "50" (cantidad normal)
- ✅ "999999" (máximo permitido)
- ✅ "100000" (cantidad grande)

**Casos inválidos:**
- ❌ "" (vacío)
- ❌ "abc" (no es número)
- ❌ "50.5" (no es entero)
- ❌ "0" (menor que el mínimo)
- ❌ "-10" (número negativo)
- ❌ "1000000" (excede el máximo)

---

### 3️⃣ Campo: **Categoría**

| Validación | Detalles | Ejemplo |
|-----------|----------|---------|
| **Requerido** | El campo no puede estar vacío | ❌ Campo vacío → "La categoría es obligatoria." |
| **Tipo de datos** | Debe ser texto (string) | ✅ "Electrónica" |
| **Longitud máxima** | Máximo 50 caracteres | ❌ 51 caracteres → "La categoría no puede exceder 50 caracteres." |
| **Formato permitido** | Letras, números, espacios y acentos | ✅ "Electrónica & Accesorios" |
| | | ❌ "Electrónica@#$" → "La categoría solo puede contener letras, números y espacios." |

**Patrón de validación:**
```regex
^[a-zA-Z0-9\s\-áéíóúñ]+$/i
```

**Casos válidos:**
- ✅ "Electrónica"
- ✅ "Accesorios"
- ✅ "Muebles"
- ✅ "Audio y Video"
- ✅ "Informática"

**Casos inválidos:**
- ❌ "" (vacío)
- ❌ "Categoría@" (caracteres especiales no permitidos)
- ❌ "A" × 51 (excede 50 caracteres)

---

## 🔄 Flujo de Validación

### Crear Producto

```
Usuario completa formulario
        ↓
Click en "Guardar Producto"
        ↓
Servidor recibe datos (Laravel)
        ↓
Validar Nombre (requerido, max 100, regex)
        ↓ (¿Error?)
Validar Cantidad (requerido, integer, min 1, max 999999)
        ↓ (¿Error?)
Validar Categoría (requerido, max 50, regex)
        ↓ (¿Error?)
❌ SÍ ERRORES → Mostrar formulario con errores
        ↓ (¿Errores?)
✅ NO ERRORES → Guardar en BD
        ↓
Redirigir a listado
        ↓
Mostrar: "Producto creado exitosamente."
```

### Editar Producto

El flujo es idéntico al de crear, pero actualiza un registro existente.

### Eliminar Producto

No hay validación de datos; solo confirmación del usuario.

---

## 💬 Mensajes de Error Personalizados

### Nombre del Producto

```
"El nombre del producto es obligatorio."
"El nombre no puede exceder 100 caracteres."
"El nombre solo puede contener letras, números, espacios y guiones."
```

### Cantidad

```
"La cantidad es obligatoria."
"La cantidad debe ser un número entero."
"La cantidad debe ser mayor a 0."
"La cantidad no puede exceder 999999 unidades."
```

### Categoría

```
"La categoría es obligatoria."
"La categoría no puede exceder 50 caracteres."
"La categoría solo puede contener letras, números y espacios."
```

---

## 🛡️ Implementación Técnica

### Controlador (ProductController.php)

```php
public function store(Request $request): RedirectResponse
{
    $validated = $request->validate([
        'name' => [
            'required',
            'string',
            'max:100',
            'regex:/^[a-zA-Z0-9\s\-\_\.áéíóúñ]+$/i',
        ],
        'quantity' => [
            'required',
            'integer',
            'min:1',
            'max:999999',
        ],
        'category' => [
            'required',
            'string',
            'max:50',
            'regex:/^[a-zA-Z0-9\s\-áéíóúñ]+$/i',
        ],
    ], [
        // Mensajes personalizados
        'name.required' => 'El nombre del producto es obligatorio.',
        // ... más mensajes
    ]);

    Product::create($validated);

    return redirect()->route('products.index')
                    ->with('success', 'Producto creado exitosamente.');
}
```

---

## 📊 Tabla de Compatibilidad de Caracteres

| Caracter | Nombre | ✓ Permitido |
|----------|--------|-----------|
| `a-z, A-Z` | Letras | ✓ Todos |
| `0-9` | Números | ✓ Todos |
| ` ` (espacio) | Espacio | ✓ Todos |
| `-` | Guión | ✓ Nombre, Categoría |
| `_` | Guión bajo | ✓ Nombre |
| `.` | Punto | ✓ Nombre |
| `á, é, í, ó, ú` | Acentos | ✓ Todos |
| `ñ` | Eñe | ✓ Todos |
| `@, #, $, %` | Especiales | ❌ Ninguno |
| `(, ), [, ]` | Paréntesis | ❌ Ninguno |
| `&, \|, /` | Símbolos | ❌ Ninguno |

---

## 🎓 Ejemplos de Flujo Completo

### Ejemplo 1: Formulario válido

```
Nombre: "Laptop Dell XPS 13"
Cantidad: 25
Categoría: "Electrónica"

✅ Todas las validaciones pasan
✅ Producto creado
✅ Mensaje: "Producto creado exitosamente."
```

### Ejemplo 2: Nombre vacío

```
Nombre: [vacío]
Cantidad: 50
Categoría: "Electrónica"

❌ Validación falla
❌ Mensaje: "El nombre del producto es obligatorio."
❌ Formulario se muestra nuevamente con datos y errores
```

### Ejemplo 3: Cantidad inválida

```
Nombre: "Monitor LG 27\""
Cantidad: "abc"
Categoría: "Electrónica"

❌ Validación falla
❌ Mensaje: "La cantidad debe ser un número entero."
❌ Formulario se muestra nuevamente
```

### Ejemplo 4: Nombre con caracteres especiales

```
Nombre: "Producto@Home!!"
Cantidad: 100
Categoría: "Accesorios"

❌ Validación falla
❌ Mensaje: "El nombre solo puede contener letras, números, espacios y guiones."
❌ Formulario se muestra nuevamente
```

### Ejemplo 5: Cantidad fuera de rango

```
Nombre: "Producto Válido"
Cantidad: 0
Categoría: "Categoría"

❌ Validación falla
❌ Mensaje: "La cantidad debe ser mayor a 0."
❌ Formulario se muestra nuevamente
```

---

## 🧪 Pruebas Recomendadas

### Campos vacíos
- [ ] Dejar Nombre vacío
- [ ] Dejar Cantidad vacía
- [ ] Dejar Categoría vacía

### Límites de caracteres
- [ ] Nombre con 100 caracteres (✅ debe pasar)
- [ ] Nombre con 101 caracteres (❌ debe fallar)
- [ ] Categoría con 50 caracteres (✅ debe pasar)
- [ ] Categoría con 51 caracteres (❌ debe fallar)

### Cantidad
- [ ] Cantidad: 1 (✅ debe pasar - mínimo)
- [ ] Cantidad: 0 (❌ debe fallar)
- [ ] Cantidad: -1 (❌ debe fallar)
- [ ] Cantidad: 999999 (✅ debe pasar - máximo)
- [ ] Cantidad: 1000000 (❌ debe fallar)
- [ ] Cantidad: 50.5 (❌ debe fallar)

### Caracteres especiales
- [ ] Nombre: "Producto@" (❌ debe fallar)
- [ ] Nombre: "Producto-Válido" (✅ debe pasar)
- [ ] Categoría: "Categoría@" (❌ debe fallar)
- [ ] Categoría: "Categoría Válida" (✅ debe pasar)

---

## 📚 Referencias

- Laravel Validation: https://laravel.com/docs/validation
- PSR-12: https://www.php-fig.org/psr/psr-12/
- Expresiones Regulares PHP: https://www.php.net/manual/en/function.preg-match.php

---

**Documento actualizado:** 2026-06-26
