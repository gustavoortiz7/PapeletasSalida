<?php

namespace frontend\modules\funcionario\models;

use Yii;

/**
 * This is the model class for table "PR_UsuariosRoles".
 *
 * @property string $CodigoUsuario
 * @property int $IdRol
 * @property string|null $sistema
 * @property string|null $CodigoFacultad
 */
class PRUsuariosRoles extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'PR_UsuariosRoles';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['sistema', 'CodigoFacultad'], 'default', 'value' => null],
            [['CodigoUsuario', 'IdRol'], 'required'],
            [['IdRol'], 'integer'],
            [['CodigoUsuario', 'sistema'], 'string', 'max' => 3],
            [['CodigoFacultad'], 'string', 'max' => 2],
            [['CodigoUsuario', 'IdRol'], 'unique', 'targetAttribute' => ['CodigoUsuario', 'IdRol']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'CodigoUsuario' => 'Codigo Usuario',
            'IdRol' => 'Id Rol',
            'sistema' => 'Sistema',
            'CodigoFacultad' => 'Codigo Facultad',
        ];
    }

}
