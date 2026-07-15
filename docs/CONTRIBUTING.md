# Guía de Contribución

## Introducción

¡Gracias por tu interés en contribuir al Sistema de Papeletas de Salida! Esta guía te ayudará a entender cómo participar en el desarrollo del proyecto de manera efectiva y consistente.

## Tabla de Contenidos

1. [Configuración del Entorno de Desarrollo](#configuración-del-entorno-de-desarrollo)
2. [Estándares de Código](#estándares-de-código)
3. [Flujo de Trabajo Git](#flujo-de-trabajo-git)
4. [Tipos de Contribuciones](#tipos-de-contribuciones)
5. [Proceso de Pull Request](#proceso-de-pull-request)
6. [Testing](#testing)
7. [Documentación](#documentación)
8. [Reporte de Bugs](#reporte-de-bugs)
9. [Código de Conducta](#código-de-conducta)

## Configuración del Entorno de Desarrollo

### Requisitos Previos

- PHP 7.4+ (recomendado 8.0+)
- Composer
- MySQL 8.0+ o SQL Server 2016+
- Git
- Node.js 14+ (para assets frontend)

### Configuración Inicial

```bash
# 1. Fork del repositorio
git clone https://github.com/tu-usuario/PapeletasSalida.git
cd PapeletasSalida

# 2. Instalar dependencias
composer install
npm install

# 3. Configurar entorno de desarrollo
cp common/config/main-local.php.dist common/config/main-local.php
cp common/config/params-local.php.dist common/config/params-local.php

# 4. Configurar base de datos
php yii migrate --interactive=0

# 5. Configurar permisos (Linux/Mac)
chmod -R 777 frontend/runtime backend/runtime console/runtime
chmod -R 777 frontend/web/assets backend/web/assets
```

### Variables de Entorno

Crear archivo `.env` en la raíz del proyecto:

```env
# Base de datos
DB_DSN=mysql:host=localhost;dbname=papeletas_dev
DB_USERNAME=root
DB_PASSWORD=

# Debug
YII_DEBUG=true
YII_ENV=dev

# JWT
JWT_SECRET=tu-clave-secreta-muy-larga-y-segura

# Email (para testing)
SMTP_HOST=localhost
SMTP_PORT=1025
SMTP_USERNAME=
SMTP_PASSWORD=
```

## Estándares de Código

### PHP (PSR-12)

Seguimos el estándar PSR-12 para PHP:

```php
<?php

namespace app\controllers;

use yii\web\Controller;
use yii\filters\AccessControl;

/**
 * Controlador para gestión de papeletas
 * 
 * @author Nombre Apellido <email@example.com>
 * @since 1.0
 */
class PapeletasController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    /**
     * Lista las papeletas del funcionario
     * 
     * @return string
     */
    public function actionIndex()
    {
        // Implementación...
    }
}
```

### JavaScript (ES6+)

```javascript
/**
 * Validador de formularios de papeletas
 * 
 * @class PapeletaValidator
 */
class PapeletaValidator {
    /**
     * Constructor
     * 
     * @param {string} formSelector - Selector del formulario
     */
    constructor(formSelector) {
        this.form = document.querySelector(formSelector);
        this.init();
    }

    /**
     * Inicializar validador
     * 
     * @private
     */
    init() {
        if (!this.form) {
            console.error('Formulario no encontrado');
            return;
        }

        this.bindEvents();
    }

    /**
     * Vincular eventos
     * 
     * @private
     */
    bindEvents() {
        this.form.addEventListener('submit', (e) => {
            if (!this.validate()) {
                e.preventDefault();
            }
        });
    }

    /**
     * Validar formulario
     * 
     * @returns {boolean}
     */
    validate() {
        // Implementación de validación...
        return true;
    }
}
```

### CSS/SCSS

```css
/* Componente: Tarjeta de papeleta */
.papeleta-card {
    background: #fff;
    border: 1px solid #e3e6f0;
    border-radius: 0.35rem;
    box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
    margin-bottom: 1rem;
    padding: 1.25rem;
}

.papeleta-card__header {
    border-bottom: 1px solid #e3e6f0;
    margin-bottom: 1rem;
    padding-bottom: 0.75rem;
}

.papeleta-card__title {
    color: #5a5c69;
    font-size: 1.1rem;
    font-weight: 600;
    margin: 0;
}

.papeleta-card__status {
    display: inline-block;
    font-size: 0.875rem;
    font-weight: 500;
    padding: 0.25rem 0.5rem;
    border-radius: 0.25rem;
}

.papeleta-card__status--pendiente {
    background-color: #fff3cd;
    color: #856404;
}

.papeleta-card__status--aprobada {
    background-color: #d1edff;
    color: #0c5460;
}
```

### SQL

```sql
-- Comentario descriptivo de la consulta
-- Obtener papeletas con información del funcionario y reglas de negocio
SELECT 
    p.id,
    p.tipo_salida,
    p.fecha_salida,
    p.hora_salida,
    p.hora_regreso,
    p.estado,
    
    -- Información del funcionario
    f.nombres,
    f.apellidos,
    f.cedula,
    f.departamento,
    
    -- Cálculo de horas
    CASE 
        WHEN p.hora_regreso IS NOT NULL 
        THEN DATEDIFF(MINUTE, p.hora_salida, p.hora_regreso) / 60.0
        ELSE 0
    END AS horas_solicitadas
    
FROM papeletas_salida p
    INNER JOIN personas f ON p.funcionario_id = f.id
WHERE p.deleted_at IS NULL
    AND p.fecha_salida >= DATEADD(MONTH, -1, GETDATE())
ORDER BY p.fecha_salida DESC, p.created_at DESC;
```

## Flujo de Trabajo Git

### Ramas

Utilizamos el flujo GitFlow:

- `main` - Producción
- `develop` - Desarrollo principal
- `feature/*` - Nuevas características
- `bugfix/*` - Corrección de bugs
- `hotfix/*` - Correcciones urgentes
- `release/*` - Preparación de releases

### Convenciones de Commits

Seguimos la convención [Conventional Commits](https://www.conventionalcommits.org/):

```
<tipo>[alcance opcional]: <descripción>

[cuerpo opcional]

[footer opcional]
```

**Tipos válidos:**
- `feat`: Nueva característica
- `fix`: Corrección de bug
- `docs`: Cambios en documentación
- `style`: Cambios de formato (espacios, puntos y coma, etc.)
- `refactor`: Refactorización de código
- `test`: Agregar o modificar tests
- `chore`: Cambios en build, herramientas auxiliares, etc.

**Ejemplos:**

```bash
git commit -m "feat(papeletas): agregar validación de reglas de negocio"
git commit -m "fix(qr): corregir generación de códigos QR"
git commit -m "docs(api): actualizar documentación de endpoints"
git commit -m "test(validation): agregar tests para validador de horas"
```

### Workflow

```bash
# 1. Crear rama feature
git checkout develop
git pull origin develop
git checkout -b feature/validacion-reglas-negocio

# 2. Desarrollar y commitear
git add .
git commit -m "feat(validation): implementar validación de horas acumuladas"

# 3. Push y crear PR
git push origin feature/validacion-reglas-negocio
# Crear Pull Request en GitHub
```

## Tipos de Contribuciones

### 1. Nuevas Características

- Implementar funcionalidades solicitadas en issues
- Mejorar la experiencia de usuario
- Optimizar rendimiento
- Agregar integraciones

### 2. Corrección de Bugs

- Resolver issues reportados
- Corregir problemas de compatibilidad
- Arreglar problemas de seguridad

### 3. Documentación

- Mejorar documentación existente
- Crear nuevos tutoriales
- Traducir documentación
- Actualizar ejemplos de código

### 4. Testing

- Agregar tests unitarios
- Crear tests de integración
- Mejorar cobertura de tests
- Automatizar testing

## Proceso de Pull Request

### Checklist Pre-PR

- [ ] El código sigue los estándares establecidos
- [ ] Se han agregado tests para nueva funcionalidad
- [ ] Los tests existentes pasan
- [ ] La documentación ha sido actualizada
- [ ] No hay conflictos con la rama base
- [ ] El commit message sigue las convenciones

### Plantilla de PR

```markdown
## Descripción
Breve descripción de los cambios realizados.

## Tipo de cambio
- [ ] Bug fix
- [ ] Nueva característica
- [ ] Breaking change
- [ ] Documentación

## Testing
- [ ] Tests unitarios agregados/actualizados
- [ ] Tests de integración agregados/actualizados
- [ ] Tests manuales realizados

## Screenshots (si aplica)
Agregar capturas de pantalla de cambios UI.

## Checklist
- [ ] Mi código sigue los estándares del proyecto
- [ ] He realizado self-review de mi código
- [ ] He comentado mi código en áreas complejas
- [ ] He actualizado la documentación correspondiente
- [ ] Mis cambios no generan nuevas advertencias
- [ ] He agregado tests que prueban mi corrección/característica
- [ ] Tests nuevos y existentes pasan localmente
```

### Proceso de Review

1. **Automated Checks**: CI/CD ejecuta tests automáticamente
2. **Code Review**: Al menos un mantenedor debe revisar
3. **Testing**: Probar cambios en entorno de staging
4. **Approval**: Obtener aprobación antes de merge
5. **Merge**: Usar "Squash and merge" para mantener historial limpio

## Testing

### Tests Unitarios (PHP)

```php
<?php

namespace tests\unit\models;

use app\models\PapeletasSalida;
use app\models\Personas;
use Codeception\Test\Unit;

/**
 * Tests para modelo PapeletasSalida
 */
class PapeletasSalidaTest extends Unit
{
    /**
     * Test validación de horas
     */
    public function testValidacionHoras()
    {
        $papeleta = new PapeletasSalida([
            'hora_salida' => '14:00',
            'hora_regreso' => '16:00',
        ]);
        
        $this->assertEquals(2.0, $papeleta->getHorasSolicitadas());
    }

    /**
     * Test validación de reglas de negocio
     */
    public function testValidacionReglasNegocio()
    {
        $funcionario = new Personas(['id' => 1]);
        $papeleta = new PapeletasSalida([
            'funcionario_id' => 1,
            'tipo_salida' => 'particular',
            'fecha_salida' => date('Y-m-d'),
        ]);
        
        $this->assertTrue($papeleta->validate());
    }
}
```

### Tests Funcionales

```php
<?php

namespace tests\functional;

use FunctionalTester;

/**
 * Tests funcionales para papeletas
 */
class PapeletasCest
{
    /**
     * Test crear papeleta
     */
    public function testCrearPapeleta(FunctionalTester $I)
    {
        $I->amLoggedInAs('funcionario@example.com');
        $I->amOnPage('/papeletas/create');
        
        $I->selectOption('tipo_salida', 'particular');
        $I->fillField('fecha_salida', date('Y-m-d', strtotime('+1 day')));
        $I->fillField('hora_salida', '14:00');
        $I->fillField('hora_regreso', '16:00');
        $I->fillField('motivo', 'Cita médica');
        
        $I->click('Crear Papeleta');
        
        $I->seeCurrentUrlEquals('/papeletas');
        $I->see('Papeleta creada exitosamente');
    }
}
```

### Tests JavaScript

```javascript
describe('PapeletaValidator', () => {
    let validator;
    let form;

    beforeEach(() => {
        // Setup DOM
        document.body.innerHTML = `
            <form id="papeleta-form">
                <select name="tipo_salida">
                    <option value="particular">Particular</option>
                </select>
                <input name="fecha_salida" type="date">
                <input name="hora_salida" type="time">
                <input name="hora_regreso" type="time">
            </form>
        `;
        
        validator = new PapeletaValidator('#papeleta-form');
        form = document.getElementById('papeleta-form');
    });

    test('debe validar que hora regreso sea posterior a hora salida', () => {
        form.hora_salida.value = '16:00';
        form.hora_regreso.value = '14:00';
        
        expect(validator.validate()).toBe(false);
    });

    test('debe permitir horas válidas', () => {
        form.hora_salida.value = '14:00';
        form.hora_regreso.value = '16:00';
        
        expect(validator.validate()).toBe(true);
    });
});
```

### Ejecutar Tests

```bash
# Tests PHP
vendor/bin/codecept run unit
vendor/bin/codecept run functional

# Tests con cobertura
vendor/bin/codecept run --coverage

# Tests JavaScript
npm test
npm run test:watch
```

## Documentación

### Documentar Código

```php
/**
 * Calcula las horas acumuladas de un funcionario en un período
 * 
 * @param int $funcionarioId ID del funcionario
 * @param string $tipoSalida Tipo de salida (particular, SR, PI)
 * @param string $fechaInicio Fecha de inicio del período (Y-m-d)
 * @param string $fechaFin Fecha de fin del período (Y-m-d)
 * @return array Contiene horas_acumuladas y cantidad_solicitudes
 * @throws \InvalidArgumentException Si los parámetros son inválidos
 * 
 * @example
 * $resultado = $this->calcularHorasAcumuladas(123, 'particular', '2025-07-01', '2025-07-31');
 * echo $resultado['horas_acumuladas']; // 2.5
 */
public function calcularHorasAcumuladas($funcionarioId, $tipoSalida, $fechaInicio, $fechaFin)
{
    // Implementación...
}
```

### Documentar API

```php
/**
 * @OA\Post(
 *     path="/api/papeletas",
 *     summary="Crear nueva papeleta",
 *     tags={"Papeletas"},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"funcionario_id", "tipo_salida", "fecha_salida"},
 *             @OA\Property(property="funcionario_id", type="integer", example=123),
 *             @OA\Property(property="tipo_salida", type="string", example="particular"),
 *             @OA\Property(property="fecha_salida", type="string", format="date", example="2025-07-20")
 *         )
 *     ),
 *     @OA\Response(
 *         response=201,
 *         description="Papeleta creada exitosamente"
 *     )
 * )
 */
```

## Reporte de Bugs

### Plantilla de Issue

```markdown
**Descripción del Bug**
Descripción clara y concisa del bug.

**Pasos para Reproducir**
1. Ir a '...'
2. Hacer clic en '....'
3. Scrollear hacia abajo hasta '....'
4. Ver error

**Comportamiento Esperado**
Descripción clara de lo que debería pasar.

**Screenshots**
Si aplica, agregar screenshots para explicar el problema.

**Información del Entorno:**
 - OS: [e.g. Windows 10]
 - Browser: [e.g. Chrome 91]
 - PHP Version: [e.g. 8.0]
 - Yii Version: [e.g. 2.0.45]

**Información Adicional**
Cualquier otro contexto sobre el problema.
```

### Etiquetas de Issues

- `bug` - Comportamiento no deseado
- `enhancement` - Nueva característica
- `documentation` - Mejoras en documentación
- `help wanted` - Se necesita ayuda externa
- `good first issue` - Bueno para nuevos contribuidores
- `priority:high` - Alta prioridad
- `priority:medium` - Media prioridad
- `priority:low` - Baja prioridad

## Código de Conducta

### Nuestros Estándares

- Usar lenguaje acogedor e inclusivo
- Respetar diferentes puntos de vista y experiencias
- Aceptar críticas constructivas graciosamente
- Enfocarse en lo que es mejor para la comunidad
- Mostrar empatía hacia otros miembros

### Comportamientos Inaceptables

- Uso de lenguaje o imágenes sexualizadas
- Trolling, comentarios insultantes/despectivos
- Acoso público o privado
- Publicar información privada de otros sin permiso
- Otra conducta que sea inapropiada en un entorno profesional

### Aplicación

Los mantenedores del proyecto tienen el derecho y la responsabilidad de remover, editar o rechazar comentarios, commits, código, ediciones de wiki, issues y otras contribuciones que no estén alineadas con este Código de Conducta.

## Recursos Adicionales

### Enlaces Útiles

- [Documentación de Yii2](https://www.yiiframework.com/doc/guide/2.0/en)
- [PSR-12 Coding Standard](https://www.php-fig.org/psr/psr-12/)
- [Conventional Commits](https://www.conventionalcommits.org/)
- [Semantic Versioning](https://semver.org/)

### Herramientas Recomendadas

- **IDE**: PhpStorm, VS Code
- **Debug**: Xdebug
- **Database**: MySQL Workbench, phpMyAdmin
- **API Testing**: Postman, Insomnia
- **Git GUI**: SourceTree, GitKraken

### Contacto

- **Email**: desarrollo@tudominio.com
- **Slack**: #papeletas-desarrollo
- **GitHub Issues**: Para reportar bugs o solicitar características

---

*Guía de Contribución v1.0 - Julio 2025*

¡Gracias por contribuir al Sistema de Papeletas de Salida! 🎉
