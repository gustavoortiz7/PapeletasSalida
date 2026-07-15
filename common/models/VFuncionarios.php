<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "VFuncionarios".
 *
 * @property int $IdFuncionario
 * @property string $IdPersona
 * @property string|null $CodigoLugarEmision
 * @property string|null $NombreCompleto
 * @property string $NroItem
 * @property int $IdNivelSalarial
 * @property string|null $CodigoCategoriaNivelSalarial
 * @property int $IdUnidad
 * @property string|null $Unidad
 * @property int $IdCargo
 * @property string|null $NombreCargo
 * @property string|null $NombreCortoCargo
 * @property string $CodigoSectorTrabajo
 * @property string|null $CodigoCondicionLaboral
 * @property string|null $NroMemorandum
 * @property string $FechaIngreso
 * @property string|null $FechaSalida
 * @property string $FechaInicioCargo
 * @property string|null $FechaFinalCargo
 * @property string|null $Observaciones
 * @property string|null $FechaCalculoVacacion
 * @property string|null $FechaCalificacion
 * @property string|null $CodigoMateriaDocente
 * @property int $RecursosPropios
 * @property string|null $Sexo
 * @property string|null $FechaNacimiento
 * @property float|null $AniosAntiguedad
 */
class VFuncionarios extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'VFuncionarios';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['CodigoLugarEmision', 'NombreCompleto', 'CodigoCategoriaNivelSalarial', 'Unidad', 'NombreCargo', 'NombreCortoCargo', 'CodigoCondicionLaboral', 'NroMemorandum', 'FechaSalida', 'FechaFinalCargo', 'Observaciones', 'FechaCalculoVacacion', 'FechaCalificacion', 'CodigoMateriaDocente', 'Sexo', 'FechaNacimiento', 'AniosAntiguedad'], 'default', 'value' => null],
            [['IdFuncionario', 'IdPersona', 'NroItem', 'IdNivelSalarial', 'IdUnidad', 'IdCargo', 'CodigoSectorTrabajo', 'FechaIngreso', 'FechaInicioCargo', 'RecursosPropios'], 'required'],
            [['IdFuncionario', 'IdNivelSalarial', 'IdUnidad', 'IdCargo', 'RecursosPropios'], 'integer'],
            [['FechaIngreso', 'FechaSalida', 'FechaInicioCargo', 'FechaFinalCargo', 'FechaCalculoVacacion', 'FechaCalificacion'], 'safe'],
            [['Observaciones'], 'string'],
            [['AniosAntiguedad'], 'number'],
            [['IdPersona', 'NroMemorandum'], 'string', 'max' => 15],
            [['CodigoLugarEmision', 'CodigoCategoriaNivelSalarial'], 'string', 'max' => 2],
            [['NombreCompleto'], 'string', 'max' => 102],
            [['NroItem'], 'string', 'max' => 10],
            [['Unidad', 'NombreCortoCargo'], 'string', 'max' => 200],
            [['NombreCargo'], 'string', 'max' => 300],
            [['CodigoSectorTrabajo', 'CodigoCondicionLaboral'], 'string', 'max' => 3],
            [['CodigoMateriaDocente'], 'string', 'max' => 12],
            [['Sexo'], 'string', 'max' => 1],
            [['FechaNacimiento'], 'string', 'max' => 30],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'IdFuncionario' => 'Id Funcionario',
            'IdPersona' => 'Id Persona',
            'CodigoLugarEmision' => 'Codigo Lugar Emision',
            'NombreCompleto' => 'Nombre Completo',
            'NroItem' => 'Nro Item',
            'IdNivelSalarial' => 'Id Nivel Salarial',
            'CodigoCategoriaNivelSalarial' => 'Codigo Categoria Nivel Salarial',
            'IdUnidad' => 'Id Unidad',
            'Unidad' => 'Unidad',
            'IdCargo' => 'Id Cargo',
            'NombreCargo' => 'Nombre Cargo',
            'NombreCortoCargo' => 'Nombre Corto Cargo',
            'CodigoSectorTrabajo' => 'Codigo Sector Trabajo',
            'CodigoCondicionLaboral' => 'Codigo Condicion Laboral',
            'NroMemorandum' => 'Nro Memorandum',
            'FechaIngreso' => 'Fecha Ingreso',
            'FechaSalida' => 'Fecha Salida',
            'FechaInicioCargo' => 'Fecha Inicio Cargo',
            'FechaFinalCargo' => 'Fecha Final Cargo',
            'Observaciones' => 'Observaciones',
            'FechaCalculoVacacion' => 'Fecha Calculo Vacacion',
            'FechaCalificacion' => 'Fecha Calificacion',
            'CodigoMateriaDocente' => 'Codigo Materia Docente',
            'RecursosPropios' => 'Recursos Propios',
            'Sexo' => 'Sexo',
            'FechaNacimiento' => 'Fecha Nacimiento',
            'AniosAntiguedad' => 'Anios Antiguedad',
        ];
    }
}
