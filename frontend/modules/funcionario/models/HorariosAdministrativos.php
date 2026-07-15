<?php

namespace frontend\modules\funcionario\models;

use Yii;

/**
 * This is the model class for table "HorariosAdministrativos".
 *
 * @property string $IdPersona
 * @property string $CodigoTipoHorario
 * @property string $CodigoTurno
 * @property string $Dia
 * @property string $FechaHoraInicio
 * @property string|null $FechaHoraFinal
 * @property string|null $CodigoTipocontrolAsistencia
 * @property int|null $idPuntoControl
 * @property string|null $CodigoUsuario
 * @property string|null $FechaHoraRegistro
 */
class HorariosAdministrativos extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'HorariosAdministrativos';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['FechaHoraFinal', 'CodigoTipocontrolAsistencia', 'idPuntoControl', 'CodigoUsuario'], 'default', 'value' => null],
            [['FechaHoraRegistro'], 'default', 'value' => 'etdate('],
            [['IdPersona', 'CodigoTipoHorario', 'CodigoTurno', 'Dia', 'FechaHoraInicio'], 'required'],
            [['FechaHoraInicio', 'FechaHoraFinal', 'FechaHoraRegistro'], 'safe'],
            [['idPuntoControl'], 'integer'],
            [['IdPersona'], 'string', 'max' => 15],
            [['CodigoTipoHorario', 'Dia', 'CodigoUsuario'], 'string', 'max' => 3],
            [['CodigoTurno', 'CodigoTipocontrolAsistencia'], 'string', 'max' => 1],
            [['CodigoTipoHorario', 'CodigoTurno', 'Dia', 'FechaHoraInicio', 'IdPersona'], 'unique', 'targetAttribute' => ['CodigoTipoHorario', 'CodigoTurno', 'Dia', 'FechaHoraInicio', 'IdPersona']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'IdPersona' => 'Id Persona',
            'CodigoTipoHorario' => 'Codigo Tipo Horario',
            'CodigoTurno' => 'Codigo Turno',
            'Dia' => 'Dia',
            'FechaHoraInicio' => 'Fecha Hora Inicio',
            'FechaHoraFinal' => 'Fecha Hora Final',
            'CodigoTipocontrolAsistencia' => 'Codigo Tipocontrol Asistencia',
            'idPuntoControl' => 'Id Punto Control',
            'CodigoUsuario' => 'Codigo Usuario',
            'FechaHoraRegistro' => 'Fecha Hora Registro',
        ];
    }

}
