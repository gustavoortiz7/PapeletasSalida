<?php

namespace frontend\modules\funcionario\models;

use Yii;

/**
 * This is the model class for table "Personas".
 *
 * @property string $IdPersona
 * @property string|null $CodigoLugarEmision
 * @property string|null $Paterno
 * @property string|null $Materno
 * @property string $Nombres
 * @property string $FechaNacimiento
 * @property string|null $Sexo
 * @property int $IdLugarNacimiento
 * @property string $CodigoUsuario
 * @property string $FechaHoraRegistro
 * @property string|null $Observaciones
 *
 * @property AsistenciaAdministrativos[] $asistenciaAdministrativos
 * @property Autoridades[] $autoridades
 * @property Autoridades[] $autoridades0
 * @property AutorizacionesAsistenciaADM[] $autorizacionesAsistenciaADMs
 * @property Funcionarios[] $funcionarios
 * @property HorariosAdmExcepcionales[] $horariosAdmExcepcionales
 * @property Licencias[] $licencias
 * @property PersonasContrato[] $personasContratos
 * @property PersonasDatosActualizables[] $personasDatosActualizables
 * @property PersonasEstudios[] $personasEstudios
 * @property PersonasPercepcionOtrasInstituciones[] $personasPercepcionOtrasInstituciones
 */
class Personas extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'Personas';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['CodigoLugarEmision', 'Paterno', 'Materno', 'Sexo', 'Observaciones'], 'default', 'value' => null],
            [['IdPersona', 'Nombres', 'FechaNacimiento', 'IdLugarNacimiento', 'CodigoUsuario', 'FechaHoraRegistro'], 'required'],
            [['FechaNacimiento', 'FechaHoraRegistro'], 'safe'],
            [['IdLugarNacimiento'], 'integer'],
            [['IdPersona'], 'string', 'max' => 15],
            [['CodigoLugarEmision'], 'string', 'max' => 2],
            [['Paterno', 'Materno'], 'string', 'max' => 25],
            [['Nombres'], 'string', 'max' => 50],
            [['Sexo'], 'string', 'max' => 1],
            [['CodigoUsuario'], 'string', 'max' => 3],
            [['Observaciones'], 'string', 'max' => 200],
            [['FechaNacimiento', 'Materno', 'Nombres', 'Paterno'], 'unique', 'targetAttribute' => ['FechaNacimiento', 'Materno', 'Nombres', 'Paterno']],
            [['IdPersona'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'IdPersona' => 'Id Persona',
            'CodigoLugarEmision' => 'Codigo Lugar Emision',
            'Paterno' => 'Paterno',
            'Materno' => 'Materno',
            'Nombres' => 'Nombres',
            'FechaNacimiento' => 'Fecha Nacimiento',
            'Sexo' => 'Sexo',
            'IdLugarNacimiento' => 'Id Lugar Nacimiento',
            'CodigoUsuario' => 'Codigo Usuario',
            'FechaHoraRegistro' => 'Fecha Hora Registro',
            'Observaciones' => 'Observaciones',
        ];
    }

    /**
     * Gets query for [[AsistenciaAdministrativos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAsistenciaAdministrativos()
    {
        return $this->hasMany(AsistenciaAdministrativos::class, ['IdPersona' => 'IdPersona']);
    }

}
