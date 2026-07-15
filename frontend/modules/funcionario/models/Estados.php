<?php

namespace frontend\modules\funcionario\models;

use Yii;

/**
 * This is the model class for table "Estados".
 *
 * @property string $CodigoEstado
 * @property string|null $Descripcion
 *
 * @property AgrupacionConvocatoriasDocentes[] $agrupacionConvocatoriasDocentes
 * @property Cargos[] $cargos
 * @property Convocatorias[] $convocatorias
 * @property ConvocatoriasAdministrativos[] $convocatoriasAdministrativos
 * @property ConvocatoriasDocentes[] $convocatoriasDocentes
 * @property Deducciones[] $deducciones
 * @property ExtraordinariasConvocadas[] $extraordinariasConvocadas
 * @property HDFacultadesEdificios[] $hDFacultadesEdificios
 * @property HDHorariosCarrera[] $hDHorariosCarreras
 * @property HDHorariosCarrera[] $hDHorariosCarreras0
 * @property MateriasConvocadas[] $materiasConvocadas
 * @property Organigrama[] $organigramas
 * @property PRFlujosTramites[] $pRFlujosTramites
 * @property PRRequisitos[] $pRRequisitos
 * @property PRTramites[] $pRTramites
 * @property PostulacionesDocentes[] $postulacionesDocentes
 * @property PostulacionesMateriasConvocadas[] $postulacionesMateriasConvocadas
 * @property SolicitudesPapeletasSalida[] $solicitudesPapeletasSalidas
 * @property TiposMemorandums[] $tiposMemorandums
 */
class Estados extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'Estados';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['Descripcion'], 'default', 'value' => null],
            [['CodigoEstado'], 'required'],
            [['CodigoEstado'], 'string', 'max' => 1],
            [['Descripcion'], 'string', 'max' => 50],
            [['CodigoEstado'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'CodigoEstado' => 'Codigo Estado',
            'Descripcion' => 'Descripcion',
        ];
    }

    /**
     * Gets query for [[AgrupacionConvocatoriasDocentes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAgrupacionConvocatoriasDocentes()
    {
        return $this->hasMany(AgrupacionConvocatoriasDocentes::class, ['CodigoEstado' => 'CodigoEstado']);
    }

    /**
     * Gets query for [[Cargos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCargos()
    {
        return $this->hasMany(Cargos::class, ['CodigoEstadoCargo' => 'CodigoEstado']);
    }

    /**
     * Gets query for [[Convocatorias]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getConvocatorias()
    {
        return $this->hasMany(Convocatorias::class, ['Estado' => 'CodigoEstado']);
    }

    /**
     * Gets query for [[ConvocatoriasAdministrativos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getConvocatoriasAdministrativos()
    {
        return $this->hasMany(ConvocatoriasAdministrativos::class, ['CodigoEstado' => 'CodigoEstado']);
    }

    /**
     * Gets query for [[ConvocatoriasDocentes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getConvocatoriasDocentes()
    {
        return $this->hasMany(ConvocatoriasDocentes::class, ['CodigoEstado' => 'CodigoEstado']);
    }

    /**
     * Gets query for [[Deducciones]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDeducciones()
    {
        return $this->hasMany(Deducciones::class, ['EstadoDeduccion' => 'CodigoEstado']);
    }

    /**
     * Gets query for [[ExtraordinariasConvocadas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExtraordinariasConvocadas()
    {
        return $this->hasMany(ExtraordinariasConvocadas::class, ['CodigoEstado' => 'CodigoEstado']);
    }

    /**
     * Gets query for [[HDFacultadesEdificios]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getHDFacultadesEdificios()
    {
        return $this->hasMany(HDFacultadesEdificios::class, ['CodigoEstado' => 'CodigoEstado']);
    }

    /**
     * Gets query for [[HDHorariosCarreras]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getHDHorariosCarreras()
    {
        return $this->hasMany(HDHorariosCarrera::class, ['CodigoEstado' => 'CodigoEstado']);
    }

    /**
     * Gets query for [[HDHorariosCarreras0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getHDHorariosCarreras0()
    {
        return $this->hasMany(HDHorariosCarrera::class, ['CodigoEstado' => 'CodigoEstado']);
    }

    /**
     * Gets query for [[MateriasConvocadas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMateriasConvocadas()
    {
        return $this->hasMany(MateriasConvocadas::class, ['CodigoEstado' => 'CodigoEstado']);
    }

    /**
     * Gets query for [[Organigramas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOrganigramas()
    {
        return $this->hasMany(Organigrama::class, ['CodigoEstadoUnidad' => 'CodigoEstado']);
    }

    /**
     * Gets query for [[PRFlujosTramites]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPRFlujosTramites()
    {
        return $this->hasMany(PRFlujosTramites::class, ['CodigoEstado' => 'CodigoEstado']);
    }

    /**
     * Gets query for [[PRRequisitos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPRRequisitos()
    {
        return $this->hasMany(PRRequisitos::class, ['CodigoEstado' => 'CodigoEstado']);
    }

    /**
     * Gets query for [[PRTramites]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPRTramites()
    {
        return $this->hasMany(PRTramites::class, ['CodigoEstado' => 'CodigoEstado']);
    }

    /**
     * Gets query for [[PostulacionesDocentes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPostulacionesDocentes()
    {
        return $this->hasMany(PostulacionesDocentes::class, ['CodigoEstado' => 'CodigoEstado']);
    }

    /**
     * Gets query for [[PostulacionesMateriasConvocadas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPostulacionesMateriasConvocadas()
    {
        return $this->hasMany(PostulacionesMateriasConvocadas::class, ['CodigoEstado' => 'CodigoEstado']);
    }

    /**
     * Gets query for [[SolicitudesPapeletasSalidas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSolicitudesPapeletasSalidas()
    {
        return $this->hasMany(SolicitudesPapeletasSalida::class, ['CodigoEstado' => 'CodigoEstado']);
    }

    /**
     * Gets query for [[TiposMemorandums]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTiposMemorandums()
    {
        return $this->hasMany(TiposMemorandums::class, ['CodigoEstado' => 'CodigoEstado']);
    }

}
