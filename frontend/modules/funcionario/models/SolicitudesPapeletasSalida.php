<?php

namespace frontend\modules\funcionario\models;

use Yii;

/**
 * This is the model class for table "SolicitudesPapeletasSalida".
 *
 * @property string $IdPersona
 * @property string $TipoSalida
 * @property string $FechaSalida
 * @property string $HoraSalida
 * @property string $HoraRetorno
 * @property string $CodigoEstado
 * @property string $CodigoUsuario
 * @property string|null $Observaciones
 * @property int $IdTramite
 * @property int $idUnidad
 * @property string|null $token_qr
 * @property string|null $SalidaParticular
 *
 * @property Estados $estados
 * @property Organigrama $organigrama
 * @property PRTramites $pRTramites
 * @property Usuarios $usuarios
 */
class SolicitudesPapeletasSalida extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'SolicitudesPapeletasSalida';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['Observaciones'], 'default', 'value' => null],
            [['IdPersona', 'TipoSalida', 'FechaSalida', 'HoraSalida', 'CodigoEstado', 'CodigoUsuario', 'IdTramite', 'idUnidad'], 'required'],
            // Observaciones requerido solo si TipoSalida es SO
            [['Observaciones'], 'required', 'when' => function($model) {
                return $model->TipoSalida === 'SO';
            }, 'whenClient' => "function (attribute, value) { return $('#tiposalida-select').val() === 'SO'; }", 'message' => 'El motivo de salida es obligatorio para Salida Oficial.'],
            [['FechaSalida'], 'safe'],
            [['HoraRetorno'], 'safe'],
            [['Observaciones'], 'string'],
            [['IdTramite', 'idUnidad'], 'integer'],
            [['IdPersona'], 'string', 'max' => 15],
            [['TipoSalida'], 'string', 'max' => 2],
            [['SalidaParticular'], 'string', 'max' => 2], 
            [['HoraSalida', 'HoraRetorno'], 'string', 'max' => 10],
            [['CodigoEstado'], 'string', 'max' => 1],
            [['CodigoUsuario'], 'string', 'max' => 3],
            [['token_qr'], 'string', 'max' => 100],
            [['IdTramite'], 'unique'],
            [['CodigoEstado'], 'exist', 'skipOnError' => true, 'targetClass' => Estados::class, 'targetAttribute' => ['CodigoEstado' => 'CodigoEstado']],
            [['idUnidad'], 'exist', 'skipOnError' => true, 'targetClass' => Organigrama::class, 'targetAttribute' => ['idUnidad' => 'IdUnidad']],
            [['IdTramite'], 'exist', 'skipOnError' => true, 'targetClass' => PRTramites::class, 'targetAttribute' => ['IdTramite' => 'IdTramite']],
            [['CodigoUsuario'], 'exist', 'skipOnError' => true, 'targetClass' => Usuarios::class, 'targetAttribute' => ['CodigoUsuario' => 'CodigoUsuario']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'IdPersona' => 'Id Persona',
            'TipoSalida' => 'Tipo Salida',
            'FechaSalida' => 'Fecha Salida',
            'HoraSalida' => 'Hora Salida',
            'HoraRetorno' => 'Hora Retorno',
            'CodigoEstado' => 'Codigo Estado',
            'CodigoUsuario' => 'Codigo Usuario',
            'Observaciones' => 'Motivo y lugar de Salida',
            'IdTramite' => 'Id Tramite',
            'idUnidad' => 'Id Unidad',
            'token_qr' => 'Token QR',
            'SalidaParticular' => 'Salida Particular',
        ];
    }

    /**
     * Gets query for [[Estados]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEstados()
    {
        return $this->hasOne(Estados::class, ['CodigoEstado' => 'CodigoEstado']);
    }

    /**
     * Gets query for [[Organigrama]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOrganigrama()
    {
        return $this->hasOne(Organigrama::class, ['IdUnidad' => 'idUnidad']);
    }

    /**
     * Gets query for [[PRTramites]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPRTramites()
    {
        return $this->hasOne(PRTramites::class, ['IdTramite' => 'IdTramite']);
    }

    /**
     * Gets query for [[Usuarios]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUsuarios()
    {
        return $this->hasOne(Usuarios::class, ['CodigoUsuario' => 'CodigoUsuario']);
    }

}
