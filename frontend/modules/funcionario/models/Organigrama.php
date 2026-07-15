<?php

namespace frontend\modules\funcionario\models;

use Yii;

/**
 * This is the model class for table "Organigrama".
 *
 * @property int $IdUnidad
 * @property string|null $Descripcion
 * @property int|null $IdPadreUnidad
 * @property int|null $NivelUnidadOrganigrama
 * @property string|null $FechaHoraValidez
 * @property string|null $FechaHoraCreacion
 * @property string $CodigoEstadoUnidad
 * @property string $CodigoUsuario
 * @property string $FechaHoraRegistro
 * @property string|null $Observaciones
 *
 * @property Estados $codigoEstadoUnidad
 * @property Usuarios $codigoUsuario
 * @property ConvocatoriasAdministrativos[] $convocatoriasAdministrativos
 * @property OrganigramaCarreras[] $organigramaCarreras
 * @property SolicitudesPapeletasSalida[] $solicitudesPapeletasSalidas
 */
class Organigrama extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'Organigrama';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['Descripcion', 'IdPadreUnidad', 'NivelUnidadOrganigrama', 'FechaHoraValidez', 'FechaHoraCreacion', 'Observaciones'], 'default', 'value' => null],
            [['IdUnidad', 'CodigoEstadoUnidad', 'CodigoUsuario', 'FechaHoraRegistro'], 'required'],
            [['IdUnidad', 'IdPadreUnidad', 'NivelUnidadOrganigrama'], 'integer'],
            [['FechaHoraValidez', 'FechaHoraCreacion', 'FechaHoraRegistro'], 'safe'],
            [['Observaciones'], 'string'],
            [['Descripcion'], 'string', 'max' => 200],
            [['CodigoEstadoUnidad'], 'string', 'max' => 1],
            [['CodigoUsuario'], 'string', 'max' => 3],
            [['IdUnidad'], 'unique'],
            [['CodigoEstadoUnidad'], 'exist', 'skipOnError' => true, 'targetClass' => Estados::class, 'targetAttribute' => ['CodigoEstadoUnidad' => 'CodigoEstado']],
            [['CodigoUsuario'], 'exist', 'skipOnError' => true, 'targetClass' => Usuarios::class, 'targetAttribute' => ['CodigoUsuario' => 'CodigoUsuario']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'IdUnidad' => 'Id Unidad',
            'Descripcion' => 'Descripcion',
            'IdPadreUnidad' => 'Id Padre Unidad',
            'NivelUnidadOrganigrama' => 'Nivel Unidad Organigrama',
            'FechaHoraValidez' => 'Fecha Hora Validez',
            'FechaHoraCreacion' => 'Fecha Hora Creacion',
            'CodigoEstadoUnidad' => 'Codigo Estado Unidad',
            'CodigoUsuario' => 'Codigo Usuario',
            'FechaHoraRegistro' => 'Fecha Hora Registro',
            'Observaciones' => 'Observaciones',
        ];
    }

    /**
     * Gets query for [[CodigoEstadoUnidad]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCodigoEstadoUnidad()
    {
        return $this->hasOne(Estados::class, ['CodigoEstado' => 'CodigoEstadoUnidad']);
    }

    /**
     * Gets query for [[CodigoUsuario]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCodigoUsuario()
    {
        return $this->hasOne(Usuarios::class, ['CodigoUsuario' => 'CodigoUsuario']);
    }

    /**
     * Gets query for [[ConvocatoriasAdministrativos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getConvocatoriasAdministrativos()
    {
        return $this->hasMany(ConvocatoriasAdministrativos::class, ['IdUnidad' => 'IdUnidad']);
    }

    /**
     * Gets query for [[OrganigramaCarreras]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOrganigramaCarreras()
    {
        return $this->hasMany(OrganigramaCarreras::class, ['IdUnidad' => 'IdUnidad']);
    }

    /**
     * Gets query for [[SolicitudesPapeletasSalidas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSolicitudesPapeletasSalidas()
    {
        return $this->hasMany(SolicitudesPapeletasSalida::class, ['idUnidad' => 'IdUnidad']);
    }

}
