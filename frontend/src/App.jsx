import { useEffect, useState } from 'react'
import { apiFetch, API_URL } from './api.js'
import { entities } from './entities.js'
import './App.css'

export default function App() {
  const [key, setKey] = useState('areas')
  const entity = entities.find((item) => item.key === key)
  const [rows, setRows] = useState([])
  const [form, setForm] = useState({})
  const [editingId, setEditingId] = useState(null)
  const [error, setError] = useState('')
  const [image, setImage] = useState(null)
  const [imageUrl, setImageUrl] = useState('')
  const [publicId, setPublicId] = useState('')
  const [uploading, setUploading] = useState(false)

  async function load(endpoint = entity.endpoint) {
    try {
      setRows(await apiFetch(endpoint))
    } catch (err) {
      setError(err.message)
    }
  }

  useEffect(() => {
    load()
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [])

  function changeResource(nextKey) {
    setKey(nextKey)
    setRows([])
    setForm({})
    setEditingId(null)
    setError('')
    load(entities.find((item) => item.key === nextKey).endpoint)
  }

  async function save(event) {
    event.preventDefault()
    const body = {}
    for (const field of entity.fields) {
      const value = form[field.name] ?? ''
      body[field.name] = field.type === 'number' ? (value === '' ? null : Number(value)) : value
    }
    setError('')
    try {
      await apiFetch(entity.endpoint + (editingId ? `/${editingId}` : ''), {
        method: editingId ? 'PUT' : 'POST',
        body,
      })
      setForm({})
      setEditingId(null)
      load()
    } catch (err) {
      setError(err.message)
    }
  }

  async function remove(id) {
    if (!window.confirm('¿Eliminar este registro?')) return
    setError('')
    try {
      await apiFetch(`${entity.endpoint}/${id}`, { method: 'DELETE' })
      load()
    } catch (err) {
      setError(err.message)
    }
  }

  function edit(row) {
    setEditingId(row.id)
    setForm(Object.fromEntries(entity.fields.map((field) => [field.name, row[field.name] ?? ''])))
  }

  async function uploadImage() {
    if (!image) return
    setError('')
    setUploading(true)
    const data = new FormData()
    data.append('imagen', image)
    try {
      const result = await apiFetch('/upload-image', { method: 'POST', body: data })
      setImageUrl(result.url)
      setPublicId(result.public_id || '')
    } catch (err) {
      setError(err.message)
    } finally {
      setUploading(false)
    }
  }

  return (
    <div className="app">
      <h1>AdminSena</h1>
      <p className="sub">API HTTPS: {API_URL}</p>

      <label className="resource">
        Recurso
        <select value={key} onChange={(event) => changeResource(event.target.value)}>
          {entities.map((item) => (
            <option key={item.key} value={item.key}>{item.label}</option>
          ))}
        </select>
      </label>

      {error && <p className="error">{error}</p>}

      <section className="upload">
        <h2>Adjuntar imagen</h2>
        <input
          type="file"
          accept="image/png,image/jpeg,image/webp"
          onChange={(event) => setImage(event.target.files?.[0] || null)}
        />
        <button type="button" onClick={uploadImage} disabled={!image || uploading}>
          {uploading ? 'Subiendo...' : 'Subir a Cloudinary'}
        </button>
        {imageUrl && (
          <div className="upload-result">
            <img src={imageUrl} alt="Imagen subida" />
            <p><a href={imageUrl} target="_blank" rel="noreferrer">Ver imagen</a></p>
            <code>{publicId}</code>
          </div>
        )}
      </section>

      <form className="form" onSubmit={save}>
        <h2>{editingId ? 'Editar' : 'Nuevo'} {entity.singular}</h2>
        {entity.fields.map((field) => (
          <input
            key={field.name}
            type={field.type}
            placeholder={field.label}
            value={form[field.name] ?? ''}
            onChange={(event) => setForm({ ...form, [field.name]: event.target.value })}
          />
        ))}
        <button type="submit">Guardar</button>
        {editingId && (
          <button type="button" onClick={() => { setEditingId(null); setForm({}) }}>
            Cancelar
          </button>
        )}
      </form>

      <table>
        <thead>
          <tr>
            <th>ID</th>
            {entity.fields.map((field) => <th key={field.name}>{field.label}</th>)}
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          {rows.map((row) => (
            <tr key={row.id}>
              <td>{row.id}</td>
              {entity.fields.map((field) => <td key={field.name}>{row[field.name] ?? '—'}</td>)}
              <td>
                <button type="button" onClick={() => edit(row)}>Editar</button>
                <button type="button" onClick={() => remove(row.id)}>Eliminar</button>
              </td>
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  )
}
