# Prueba automatizada de todos los endpoints (equivalente a ejecutar la colección de Postman).
# Uso: php artisan serve --host=127.0.0.1 --port=8000
#      .\postman\run_api_tests.ps1

$base = 'http://127.0.0.1:8000/api'
$script:pass = 0
$script:fail = 0

function Invoke-Api {
    param(
        [string]$Method,
        [string]$Path,
        [object]$Body,
        [int]$Expected = 200
    )

    $params = @{
        Method = $Method
        Uri = "$base$Path"
        UseBasicParsing = $true
        Headers = @{ Accept = 'application/json' }
    }
    if ($null -ne $Body) {
        $params.ContentType = 'application/json'
        $params.Body = ($Body | ConvertTo-Json -Depth 5 -Compress)
    }

    try {
        $response = Invoke-WebRequest @params
        $code = [int]$response.StatusCode
        $text = $response.Content
    } catch {
        $code = 0
        if ($_.Exception.Response -and $_.Exception.Response.StatusCode) {
            $rawCode = [string]$_.Exception.Response.StatusCode
            if ($rawCode -match '^\d+$') { $code = [int]$rawCode }
        }
        if ($code -eq 0 -and $_.Exception.Message -match '\((\d{3})\)') {
            $code = [int]$Matches[1]
        }
        $text = $_.ErrorDetails.Message
    }

    $ok = ($code -eq $Expected)
    if ($ok) { $script:pass++ } else { $script:fail++ }
    $preview = $text
    if ($preview.Length -gt 110) { $preview = $preview.Substring(0, 110) + '...' }
    $flag = if ($ok) { 'PASS' } else { 'FAIL' }
    Write-Host ("[{0}] {1,-6} {2,-52} {3} (esperado {4}) {5}" -f $flag, $Method, $Path, $code, $Expected, $preview)

    return $text
}

Write-Host "=== 1. GET: listados, filtros, orden y paginación ==="
Invoke-Api GET '/' | Out-Null
foreach ($resource in @('areas', 'training-centers', 'teachers', 'courses', 'course-teachers', 'computers', 'apprentices')) {
    Invoke-Api GET "/$resource" | Out-Null
    Invoke-Api GET "/${resource}?perPage=1" | Out-Null
}
Invoke-Api GET '/areas?included=courses,courses.teachers' | Out-Null
Invoke-Api GET '/areas?filter[name]=software' | Out-Null
Invoke-Api GET '/areas?sort=-name' | Out-Null
Invoke-Api GET '/teachers?included=area,trainingCenter,courses' | Out-Null
Invoke-Api GET '/courses?included=area,teachers,apprentices' | Out-Null
Invoke-Api GET '/courses?filter[course_number]=001' | Out-Null
Invoke-Api GET '/apprentices?included=course,computer' | Out-Null
Invoke-Api GET '/computers?included=apprentices' | Out-Null

Write-Host "`n=== 2. GET: registros individuales (datos sembrados) ==="
foreach ($endpoint in @('areas/1', 'training-centers/1', 'teachers/1', 'courses/1', 'course-teachers/1', 'computers/1', 'apprentices/1')) {
    Invoke-Api GET "/$endpoint" | Out-Null
}

Write-Host "`n=== 3. GET: consultas con relaciones ==="
foreach ($query in @('areas-con-cursos', 'cursos-con-profesores', 'aprendices-por-curso', 'profesores-por-area', 'computadoras-con-aprendices')) {
    Invoke-Api GET "/consultas/$query" | Out-Null
}

Write-Host "`n=== 4. CRUD completo: crear -> ver -> actualizar -> eliminar ==="
$area = (Invoke-Api POST '/areas' @{ name = 'QA Área' } 201 | ConvertFrom-Json).data
$center = (Invoke-Api POST '/training-centers' @{ name = 'QA Centro'; location = 'Cali' } 201 | ConvertFrom-Json).data
$teacher = (Invoke-Api POST '/teachers' @{ name = 'QA Profesor'; email = 'qa@sena.edu.co'; area_id = $area.id; training_center_id = $center.id } 201 | ConvertFrom-Json).data
$course = (Invoke-Api POST '/courses' @{ course_number = 'QA-1'; day = 'Jueves'; area_id = $area.id; training_center_id = $center.id } 201 | ConvertFrom-Json).data
$relation = (Invoke-Api POST '/course-teachers' @{ course_id = $course.id; teacher_id = $teacher.id } 201 | ConvertFrom-Json).data
$computer = (Invoke-Api POST '/computers' @{ number = 'QA-PC'; brand = 'Dell' } 201 | ConvertFrom-Json).data
$apprentice = (Invoke-Api POST '/apprentices' @{ name = 'QA Aprendiz'; email = 'qa-aprendiz@example.com'; cell_number = '3000000000'; course_id = $course.id; computer_id = $computer.id } 201 | ConvertFrom-Json).data

Invoke-Api GET "/areas/$($area.id)" | Out-Null
Invoke-Api GET "/teachers/$($teacher.id)" | Out-Null
Invoke-Api GET "/apprentices/$($apprentice.id)" | Out-Null

Invoke-Api PUT "/areas/$($area.id)" @{ name = 'QA Área editada' } | Out-Null
Invoke-Api PUT "/training-centers/$($center.id)" @{ location = 'Medellín' } | Out-Null
Invoke-Api PUT "/teachers/$($teacher.id)" @{ name = 'QA Profesor editado' } | Out-Null
Invoke-Api PUT "/courses/$($course.id)" @{ day = 'Viernes' } | Out-Null
Invoke-Api PUT "/course-teachers/$($relation.id)" @{ teacher_id = $teacher.id } | Out-Null
Invoke-Api PUT "/computers/$($computer.id)" @{ brand = 'HP' } | Out-Null
Invoke-Api PUT "/apprentices/$($apprentice.id)" @{ cell_number = '3111111111' } | Out-Null

Invoke-Api DELETE "/apprentices/$($apprentice.id)" | Out-Null
Invoke-Api DELETE "/course-teachers/$($relation.id)" | Out-Null
Invoke-Api DELETE "/computers/$($computer.id)" | Out-Null
Invoke-Api DELETE "/courses/$($course.id)" | Out-Null
Invoke-Api DELETE "/teachers/$($teacher.id)" | Out-Null
Invoke-Api DELETE "/training-centers/$($center.id)" | Out-Null
Invoke-Api DELETE "/areas/$($area.id)" | Out-Null

Write-Host "`n=== 5. Validación (422) y recurso inexistente (404) ==="
Invoke-Api POST '/areas' @{} 422 | Out-Null
Invoke-Api GET '/areas/999999' -Expected 404 | Out-Null

Write-Host "`nRESULTADO: $script:pass correctas, $script:fail fallidas"
if ($script:fail -gt 0) { exit 1 }
