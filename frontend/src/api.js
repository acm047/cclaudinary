// Todas las peticiones al backend se hacen por HTTPS.
// La URL se puede cambiar con la variable VITE_API_URL (ver .env.example).
export const API_URL = (
  import.meta.env.VITE_API_URL || 'https://api.proyectoadminsena.test/api'
).replace(/\/$/, '')

export async function apiFetch(path, options = {}) {
  const { body, headers, ...rest } = options
  const isFormData = typeof FormData !== 'undefined' && body instanceof FormData

  let response
  try {
    response = await fetch(`${API_URL}${path}`, {
      ...rest,
      headers: {
        Accept: 'application/json',
        ...(!isFormData && body !== undefined ? { 'Content-Type': 'application/json' } : {}),
        ...headers,
      },
      ...(body !== undefined ? { body: isFormData ? body : JSON.stringify(body) } : {}),
    })
  } catch {
    throw new Error(
      'No se pudo conectar con la API HTTPS. Verifica que Apache esté activo y ' +
      'acepta el certificado auto firmado de api.proyectoadminsena.test.'
    )
  }

  const text = await response.text()
  let data = text
  try {
    data = text ? JSON.parse(text) : null
  } catch {
    // La respuesta no es JSON (por ejemplo un error HTML de Apache).
  }

  if (!response.ok) {
    const message =
      data?.message ||
      (data?.errors && Object.values(data.errors).flat().join(' ')) ||
      `Error ${response.status} ${response.statusText}`
    throw new Error(message)
  }

  return data
}
