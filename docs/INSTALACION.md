# Instalación en Supabase y PHP 8.2

1. Copia `.env.example` a `.env` y completa `DB_PASSWORD`, `SUPABASE_ANON_KEY` y una `APP_KEY` aleatoria. No subas ese archivo a Git.
2. En Supabase ejecuta `database/schema.sql` en el SQL Editor. Crea primero los tres usuarios de prueba desde **Authentication → Users**; Supabase Auth almacena y cifra sus contraseñas.
3. Inserta el perfil de cada usuario en `public.usuarios` con su UUID de `auth.users`, rol y gerencia. Por ejemplo: `insert into public.usuarios(auth_id,nombre,email,rol) values ('UUID','Administrador','admin@mesa.com','admin');`.
4. Instala dependencias con `composer install` y sirve el directorio `public` como raíz web. En desarrollo: `php -S localhost:8000 -t public`.
5. Revisa las URLs de redirección de Supabase Auth y agrega la URL de tu aplicación.

GitHub Pages no ejecuta PHP. Para desplegarlo se requiere un hosting PHP 8.2 (por ejemplo Render, Railway, Fly.io o un servidor propio) y apuntar el DocumentRoot a `public/`.
