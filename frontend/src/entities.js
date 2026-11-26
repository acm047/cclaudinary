// Configuración de los 7 recursos CRUD y de los endpoints GET adicionales.
export const entities = [
  {
    key: 'areas',
    label: 'Áreas',
    singular: 'área',
    endpoint: '/areas',
    filterField: 'name',
    fields: [{ name: 'name', label: 'Nombre', type: 'text', required: true }],
  },
  {
    key: 'training-centers',
    label: 'Centros de formación',
    singular: 'centro de formación',
    endpoint: '/training-centers',
    filterField: 'name',
    fields: [
      { name: 'name', label: 'Nombre', type: 'text', required: true },
      { name: 'location', label: 'Ubicación', type: 'text', required: true },
    ],
  },
  {
    key: 'teachers',
    label: 'Profesores',
    singular: 'profesor',
    endpoint: '/teachers',
    filterField: 'name',
    fields: [
      { name: 'name', label: 'Nombre', type: 'text', required: true },
      { name: 'email', label: 'Correo', type: 'email', required: true },
      { name: 'area_id', label: 'ID del área', type: 'number', required: true, hint: 'Ej. 1' },
      { name: 'training_center_id', label: 'ID del centro', type: 'number', required: true, hint: 'Ej. 1' },
    ],
  },
  {
    key: 'courses',
    label: 'Cursos',
    singular: 'curso',
    endpoint: '/courses',
    filterField: 'course_number',
    fields: [
      { name: 'course_number', label: 'Número de curso', type: 'text', required: true },
      { name: 'day', label: 'Día', type: 'text', required: true },
      { name: 'area_id', label: 'ID del área', type: 'number', required: true, hint: 'Ej. 1' },
      { name: 'training_center_id', label: 'ID del centro', type: 'number', required: true, hint: 'Ej. 1' },
    ],
  },
  {
    key: 'course-teachers',
    label: 'Curso - Profesor',
    singular: 'relación curso-profesor',
    endpoint: '/course-teachers',
    filterField: 'course_id',
    fields: [
      { name: 'course_id', label: 'ID del curso', type: 'number', required: true, hint: 'Ej. 1' },
      { name: 'teacher_id', label: 'ID del profesor', type: 'number', required: true, hint: 'Ej. 1' },
    ],
  },
  {
    key: 'computers',
    label: 'Computadoras',
    singular: 'computadora',
    endpoint: '/computers',
    filterField: 'number',
    fields: [
      { name: 'number', label: 'Número', type: 'text', required: true },
      { name: 'brand', label: 'Marca', type: 'text', required: true },
    ],
  },
  {
    key: 'apprentices',
    label: 'Aprendices',
    singular: 'aprendiz',
    endpoint: '/apprentices',
    filterField: 'name',
    fields: [
      { name: 'name', label: 'Nombre', type: 'text', required: true },
      { name: 'email', label: 'Correo', type: 'email', required: true },
      { name: 'cell_number', label: 'Celular', type: 'text', required: true },
      { name: 'course_id', label: 'ID del curso', type: 'number', required: true, hint: 'Ej. 1' },
      { name: 'computer_id', label: 'ID de la computadora', type: 'number', nullable: true, hint: 'Opcional' },
    ],
  },
]
