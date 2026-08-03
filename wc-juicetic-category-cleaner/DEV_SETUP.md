# Entorno de desarrollo — WC-Category-MGR (WC Juicetic Category Cleaner)

Resumen rápido

1. Requisitos
- Docker o LocalWP
- PHP 7.4+ (compatible con WP local)
- Composer (opcional)
- WP-CLI, PHPUnit (para tests)

2. Levantar un entorno con Docker (ejemplo breve)
- Copiar .env.example a .env y ajustar puertos
- docker-compose up -d
- wp core install --url="http://localhost:8000" --title="Dev" --admin_user=admin --admin_password=pass --admin_email=dev@example.com
- wp plugin activate woocommerce
- En el panel de WP activar el plugin `wc-juicetic-category-cleaner`

3. Importar datos de prueba
- Desde el repo: `wp eval-file wc-juicetic-category-cleaner/dev-categories.php` o importar el JSON según el script provisto.

4. Tests
- Instalar dependencias de dev y PHPUnit según README (si aplica).
- Ejecutar: `vendor/bin/phpunit tests` (si existen tests)

5. Tips
- Usar WP-CLI para inspeccionar terms: `wp term list product_cat --format=json`.
- Hacer snapshots antes de merges: `wp db export before-merge.sql`.

6. Contacto
- Añadir aquí notas del autor y how to reach.
