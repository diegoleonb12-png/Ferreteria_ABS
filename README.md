# Ferretería ABS Chipaque — Proyecto Laravel

Compatible con Laravel 11 / 12 (PHP 8.2+, MySQL). Las migraciones replican el script
`BSDD Ferreteria chipaque.sql` (mismas tablas, columnas y llaves foráneas).

## 1. Instalación

```bash
composer create-project laravel/laravel ferreteria-abs
cd ferreteria-abs
composer require barryvdh/laravel-dompdf
```

Copia `app/`, `database/`, `resources/` y `routes/` de este zip dentro del proyecto
(acepta sobrescribir `routes/web.php`, `DatabaseSeeder.php` y la migración `0001_01_01_000000_create_users_table.php`).

Edita `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=ferreteria_abs_chipaque_db
DB_USERNAME=root
DB_PASSWORD=

AUTH_MODEL=App\Models\Usuario
SESSION_DRIVER=file
CACHE_STORE=file
```

Crea la base de datos vacía y migra:

```bash
mysql -u root -e "CREATE DATABASE ferreteria_abs_chipaque_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
php artisan migrate:fresh --seed
php artisan serve
```

Ingresa con teléfono **3000000000** y contraseña **admin123**.

> Si prefieres usar el script SQL original en lugar de las migraciones: impórtalo, NO corras `migrate`,
> y deja `SESSION_DRIVER=file`. Ojo: la última línea del script (`create user 'diegob'@'localhost'`)
> está incompleta; necesita `IDENTIFIED BY '...'` y un `GRANT`, y termina con `;`.

## 2. Qué incluye

| Requisito | Dónde |
|---|---|
| Registro a BD | `AuthController@register` (contraseña encriptada con bcrypt, cast `hashed` en `Usuario`) |
| Inicio de sesión | `AuthController@login` (fachada `Auth`, `@csrf`, sesión regenerada). Se inicia con el teléfono. |
| CRUD de ventas que actualiza inventario | `VentaController` + `movimientos` |
| Reportes PDF y Excel | `ReporteController` (ventas PDF/Excel, inventario PDF, factura PDF) |
| Control de versiones | Ver sección 4 |

### Reglas de negocio (inventario)
- Crear venta → descuenta stock y registra movimiento `SALIDA` por producto.
- Editar venta → ajusta solo la diferencia (`SALIDA` si se llevan más, `ENTRADA` si devuelven).
- Eliminar venta → la mercancía vuelve al stock (`ENTRADA`).
- Nunca se permite vender más que el stock ni dejar stock negativo.
- Entrada de mercancía, salida y ajuste manual desde la pantalla **Inventario**
  (`AJUSTE` usa cantidad con signo: negativa resta).
- Stock bajo: `stock <= 5` (constante `Producto::STOCK_MINIMO`).
- `ventas` no guarda total: se calcula con `detalles_ventas` (cantidad × precio_unitario).
- El precio de cada línea queda congelado en `precio_unitario` al vender.

## 3. Estructura
- `app/Models`: Usuario, Categoria, Marca, Presentacion, MetodoPago, Producto, Movimiento, Venta, DetalleVenta
- `app/Http/Controllers`: Auth, Venta, Producto, Inventario, Reporte y 4 catálogos (heredan de `CatalogoController`)
- `resources/views`: layouts, auth, ventas, productos, inventario, catalogos, reportes (PDF)

## 4. Control de versiones (GitHub)

```bash
git init
git branch -M main
git add .
git commit -m "Proyecto base Laravel"
git remote add origin https://github.com/TU_USUARIO/ferreteria-abs.git
git push -u origin main
```

Haz un commit por cada avance, por ejemplo:
1. `Migraciones y modelos según BSDD`
2. `Registro e inicio de sesión`
3. `CRUD de catálogos (categorías, marcas, presentaciones, métodos de pago)`
4. `CRUD de productos`
5. `Inventario y movimientos`
6. `CRUD de ventas con actualización de inventario`
7. `Reportes PDF y Excel`
8. `Documentación: HU y diagrama de clases`

Mejor trabajar en ramas (`git checkout -b feature/ventas`) y unirlas a `main` con Pull Request.
El `.gitignore` de Laravel ya excluye `.env` y `vendor/`.
# Ferreteria_ABS
