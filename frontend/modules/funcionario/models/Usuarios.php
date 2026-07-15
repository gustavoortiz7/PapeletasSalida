<?php

namespace frontend\modules\funcionario\models;

use Yii;

/**
 * This is the model class for table "Usuarios".
 *
 * @property string $CodigoUsuario
 * @property string $IdPersona
 * @property string $Llave
 * @property string|null $IdRol
 * @property string|null $GestionEvalDocente
 *
 * @property AgrupacionConvocatoriasDocentes[] $agrupacionConvocatoriasDocentes
 * @property CargaHoraria[] $cargaHorarias
 * @property Cargos[] $cargos
 * @property CategoriasSalariales[] $categoriasSalariales
 * @property Convocatorias[] $convocatorias
 * @property ConvocatoriasAdministrativos[] $convocatoriasAdministrativos
 * @property ConvocatoriasDocentes[] $convocatoriasDocentes
 * @property Deducciones[] $deducciones
 * @property DeduccionesdeLey[] $deduccionesdeLeys
 * @property EscalasSalariales[] $escalasSalariales
 * @property ExtraordinariasConvocadas[] $extraordinariasConvocadas
 * @property FuncionarioAsignaciones[] $funcionarioAsignaciones
 * @property HDConfiguracionPlanillaAsistenciaDOC[] $hDConfiguracionPlanillaAsistenciaDOCs
 * @property HDFacultadesEdificios[] $hDFacultadesEdificios
 * @property HDHorariosCarrera[] $hDHorariosCarreras
 * @property HDHorariosCarrera[] $hDHorariosCarreras0
 * @property KardexVacacionesLicencias[] $kardexVacacionesLicencias
 * @property MateriasConvocadas[] $materiasConvocadas
 * @property Organigrama[] $organigramas
 * @property PRFlujosTramites[] $pRFlujosTramites
 * @property PRTramites[] $pRTramites
 * @property Percepciones[] $percepciones
 * @property PostulacionesDocentes[] $postulacionesDocentes
 * @property PostulacionesMateriasConvocadas[] $postulacionesMateriasConvocadas
 * @property SolicitudesPapeletasSalida[] $solicitudesPapeletasSalidas
 * @property SolicitudesVacacionesLicencias[] $solicitudesVacacionesLicencias
 * @property TipoObtencionVacacionesLicencias[] $tipoObtencionVacacionesLicencias
 * @property TiposLicencias[] $tiposLicencias
 * @property TiposPlanilla[] $tiposPlanillas
 */
class Usuarios extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'Usuarios';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['IdRol', 'GestionEvalDocente'], 'default', 'value' => null],
            [['CodigoUsuario', 'IdPersona', 'Llave'], 'required'],
            [['CodigoUsuario'], 'string', 'max' => 3],
            [['IdPersona'], 'string', 'max' => 15],
            [['Llave'], 'string', 'max' => 32],
            [['IdRol'], 'string', 'max' => 10],
            [['GestionEvalDocente'], 'string', 'max' => 4],
            [['IdPersona'], 'unique'],
            [['Llave'], 'unique'],
            [['CodigoUsuario'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'CodigoUsuario' => 'Codigo Usuario',
            'IdPersona' => 'Id Persona',
            'Llave' => 'Llave',
            'IdRol' => 'Id Rol',
            'GestionEvalDocente' => 'Gestion Eval Docente',
        ];
    }

    /**
     * Gets query for [[Organigramas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOrganigramas()
    {
        return $this->hasMany(Organigrama::class, ['CodigoUsuario' => 'CodigoUsuario']);
    }

    /**
     * Gets query for [[PRFlujosTramites]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPRFlujosTramites()
    {
        return $this->hasMany(PRFlujosTramites::class, ['CodigoUsuario' => 'CodigoUsuario']);
    }

    /**
     * Gets query for [[PRTramites]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPRTramites()
    {
        return $this->hasMany(PRTramites::class, ['CodigoUsuario' => 'CodigoUsuario']);
    }

    /**
     * Gets query for [[SolicitudesPapeletasSalidas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSolicitudesPapeletasSalidas()
    {
        return $this->hasMany(SolicitudesPapeletasSalida::class, ['CodigoUsuario' => 'CodigoUsuario']);
    }

}
