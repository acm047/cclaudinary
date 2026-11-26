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

  async function load(endpoint = entity.endpoint) {
    try {
      setRows(await apiFetch(endpoint))
      setError('')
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
    load(entities.find((item) => item.key === nextKey).endpoint)
  }

  async function save(event) {
    event.preventDefault()
    const body = {}
    for (const field of entity.fields) {
      const value = form[field.name] ?? ''
      body[field.name] = field.type === 'number' ? (value === '' ? null : Number(value)) : value
    }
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
