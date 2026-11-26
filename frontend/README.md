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

## Ejecutar

```powershell
cd C:\xampp\htdocs\adminSena\frontend
npm run dev
```

Abrir `http://localhost:5173`.

Para comprobar: `npm run lint` y `npm run build`.
