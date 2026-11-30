# AdminSena — frontend

React + Vite simple: un selector de recurso, un formulario y una tabla con
Crear / Listar / Editar / Eliminar para las 7 tablas.

## Peticiones HTTPS

Todas las llamadas usan `fetch` contra `VITE_API_URL` (ver `.env`):

```
https://api.proyectoadminsena.test/api
```

El backend se sirve por el VirtualHost SSL de XAMPP (puerto 443). El certificado
local tiene el nombre del dominio y está registrado en el almacén de confianza
del usuario, así que el navegador no muestra avisos.

## Subir imagen a Cloudinary

El panel tiene un selector de archivo. El campo se envía como `multipart/form-data`
al endpoint `POST /api/upload-image` (nombre del campo: `imagen`). Acepta
JPG, PNG y WEBP de hasta 5 MB y responde con `url` y `public_id`.

Antes de probar la subida real, completa en `backend/.env`:

```
CLOUDINARY_CLOUD_NAME=tu_cloud_name
CLOUDINARY_API_KEY=tu_api_key
CLOUDINARY_API_SECRET=tu_api_secret
```

Luego ejecuta `php artisan config:clear` para que Laravel lea los cambios.

## Ejecutar

```powershell
cd C:\xampp\htdocs\adminSena\frontend
npm run dev
```

Abrir `http://localhost:5173`.

Para comprobar: `npm run lint` y `npm run build`.
