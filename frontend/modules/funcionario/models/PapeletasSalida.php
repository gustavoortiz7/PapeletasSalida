<?php

namespace frontend\modules\funcionario\models;

use Yii;

/**
 * This is the model class for table "PapeletasSalida".
 *
 * @property string $IdPersona
 * @property int $IdUnidad
 * @property string $TipoSalida
 * @property string $HoraSalida
 * @property string|null $HoraRetorno
 * @property string $FechaSalida
 * @property string|null $Observaciones
 * @property float|null $ContadorHrs
 * @property string|null $codigoEstado
 */
class PapeletasSalida extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'PapeletasSalida';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['HoraRetorno', 'Observaciones', 'ContadorHrs', 'codigoEstado'], 'default', 'value' => null],
            [['IdPersona', 'IdUnidad', 'TipoSalida', 'HoraSalida', 'FechaSalida'], 'required'],
            [['IdUnidad'], 'integer'],
            [['FechaSalida'], 'safe'],
            [['ContadorHrs'], 'number'],
            [['IdPersona'], 'string', 'max' => 15],
            [['TipoSalida'], 'string', 'max' => 3],
            [['HoraSalida'], 'string', 'max' => 50],
            [['HoraRetorno'], 'string', 'max' => 10],
            [['Observaciones'], 'string', 'max' => 200],
            [['codigoEstado'], 'string', 'max' => 1],
            [['FechaSalida', 'HoraSalida', 'IdPersona', 'IdUnidad', 'TipoSalida'], 'unique', 'targetAttribute' => ['FechaSalida', 'HoraSalida', 'IdPersona', 'IdUnidad', 'TipoSalida']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'IdPersona' => 'Id Persona',
            'IdUnidad' => 'Id Unidad',
            'TipoSalida' => 'Tipo Salida',
            'HoraSalida' => 'Hora Salida',
            'HoraRetorno' => 'Hora Retorno',
            'FechaSalida' => 'Fecha Salida',
            'Observaciones' => 'Observaciones',
            'ContadorHrs' => 'Contador Hrs',
            'codigoEstado' => 'Codigo Estado',
        ];
    }

}
