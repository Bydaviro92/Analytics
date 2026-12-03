# FORJA — tienda de entrenamiento

Tienda online básica en Laravel 13 para ropa deportiva, suplementos y equipamiento de gimnasio. Incluye cuentas de usuario, catálogo filtrable, carrito persistente, pedidos con seguimiento de envío, analíticas de conversión y un panel privado construido con Filament 5.

## Requisitos

- PHP 8.3 o superior
- Composer
- Node.js y npm

## Puesta en marcha

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate --seed
npm.cmd install
npm.cmd run build
php artisan serve
```

El seeder crea categorías de ropa, suplementos y equipamiento, junto con productos de ejemplo. Regístrate desde la tienda para crear una cuenta de cliente.

## Panel de administración

El panel está disponible en `/admin`. Para dar acceso a una cuenta existente, abre Tinker:

```bash
php artisan tinker
```

```php
$user = App\Models\User::where('email', 'tu-correo@example.com')->firstOrFail();
$user->forceFill(['is_admin' => true])->save();
```

El panel permite consultar analíticas y errores, administrar categorías y productos, y actualizar el estado de envío de los pedidos. El acceso se valida en el modelo de usuario; registrarse no concede permisos de administración.

## Analíticas

Se registran eventos `catalog_viewed`, `product_viewed`, `cart_item_added`, `cart_item_updated`, `cart_item_removed`, `cart_viewed`, `checkout_started` y `order_placed`. Las búsquedas guardan la presencia de filtros, no el texto introducido. Los eventos relacionan, cuando corresponde, usuario, producto y pedido, y conservan un identificador anónimo de visitante en la sesión.

## Alcance del pago

El checkout crea pedidos y descuenta existencias dentro de una transacción. No hay integración de pago real ni cargos a tarjetas; los nuevos pedidos comienzan en estado pendiente.

## Pruebas

```bash
php artisan test --compact
```
