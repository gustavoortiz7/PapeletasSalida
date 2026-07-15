<?php

namespace common\models;

use Yii;
use yii\web\IdentityInterface;
use yii\base\Exception;
use common\models\Personas;
use common\models\PRActividades;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "Usuarios".
 *
 * @property string $CodigoUsuario
 * @property string $IdPersona
 * @property string $Llave
 * @property string|null $IdRol
 * @property string|null $GestionEvalDocente
 * @property string|null $Login
 * @property string|null $Pwd
 * @property string|null $Foto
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

class Usuarios extends ActiveRecord implements IdentityInterface
{
    const STATUS_ACTIVE = 1;
    const STATUS_DELETED = 2;

    private $_user = false;
    private $_sessionKeys = ['Roles','Nombres','Apellidos'];
    private $authKey;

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
            [['CodigoUsuario','IdPersona','Login','Pwd','Llave','Foto'], 'string'],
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
            'Login' => 'Login',
            'Pwd' => 'Contrasenia',
            'Llave' => 'Llave',
            'IdRol' => 'Id Rol',
        ];
    }

    public function __get($name)
    {
        if (!in_array($name, $this->_sessionKeys)) {
            return parent::__get($name);
        } else {
            return \Yii::$app->session->get("user.$name");
        }
    }


    /**
     * PHP setter magic method.
     * This method is overridden so that AR attributes can be accessed like properties.
     * @param string $name property name
     * @param mixed $value property value
     */
    public function __set($name, $value)
    {
        if (!in_array($name, $this->_sessionKeys)) {
            parent::__set($name, $value);
        } else {
            \Yii::$app->session->set("user.$name", $value);
        }
    }

    /**
     * Finds an identity by the given token.
     * @param mixed $token the token to be looked for
     * @param mixed $type the type of the token. The value of this parameter depends on the implementation.
     * For example, [[\yii\filters\auth\HttpBearerAuth]] will set this parameter to be yii\filters\auth\HttpBearerAuth.
     * @return IdentityInterface|null the identity object that matches the given token.
     * Null should be returned if such an identity cannot be found
     * or the identity is not in an active state (disabled, deleted, etc.)
     */
    public static function findIdentity($id)
    {
        return static::findOne(["CodigoUsuario" => $id]);
    }

    /**
     * @inheritdoc
     */
    public function getAuthKey()
    {
        return $this->auth_key;
    }

    /**
     * @inheritdoc
     */
    public function validateAuthKey($authKey)
    {
        return $this->getAuthKey() === $authKey;
    }

    /**
     * @inheritdoc
     */
    public function getId()
    {
        return $this->getPrimaryKey();
    }

    /**
     * @inheritdoc
     */
    public static function findIdentityByAccessToken($token, $type = null)
    {
        return static::find()
            ->where(["Llave" => $token])
            ->one();
        //        throw new NotSupportedException('"findIdentityByAccessToken" is not implemented.');
    }

     /**
     * Logs in a user using the provided data from SI.
     *
     * @return boolean whether the user is logged in successfully
     */
    public function login()
    {
        if ($this->validate()) {
            return \Yii::$app->user->login($this);
        } else {
            return false;
        }
    }

    /**
     * Finds user by [[CodigoUsuario]]
     *
     * @return User|null
     */
    public function getUser()
    {
        if ($this->_user === false) {
            $this->_user = $this->findIdentity($this->CodigoUsuario);
        }
        return $this->_user;
    }

    public static function getUserPersona($user)
    {
        try {
            $conexion = \Yii::$app->db;
            $sql = "select CodigoUsuario, IdPersona, dbo.ObtenerNombreCompletoPersona(IdPersona) as NombreCompleto 
                    from Usuarios 
                    where CodigoUsuario ='$user'";
            $command = $conexion->createCommand($sql);
            $res = $command->queryOne();
        } catch (Exception $e) {
            \Yii::error("Error : " . $e);
            throw new Exception("Error : " . $e);
        }
        return $res;
    }

    public function chargeFromBd($llave)
    {
        $modelUsuarios = parent::find()
            ->where([
                "Llave" => $llave,
            ])
            ->one();

        if (!is_null($modelUsuarios)) {
            $modelPersonas = Personas::find()
                ->select(["IdPersona", "Nombres", "Paterno", "Materno"])
                ->where([
                    "IdPersona" => $modelUsuarios->IdPersona,
                ])
                ->one();
        } else {
            throw new \yii\web\ForbiddenHttpException("El usuario no existe");
        }

        if (!isset($modelPersonas)) {
            throw new \yii\web\ForbiddenHttpException("La persona es incorrectos");
        }

        $this->setAttributes($modelUsuarios->getAttributes());
        $this->IdPersona = $modelPersonas->IdPersona;
        $this->Apellidos = trim($modelPersonas->Paterno) . " " . trim($modelPersonas->Materno);
        $this->Nombres = utf8_encode(trim($modelPersonas->Nombres));
    }
    public function getPersona()
    {
        return $this->hasOne(Personas::class, [
            "IdPersona" => "IdPersona",
        ]);
    }
    //public function getRoles()
    //{
    //    return $this->hasMany(Roles::class, [
    //        "CodigoRol" => "CodigoRol",
    //    ])->viaTable("UsuariosRoles", ["CodigoUsuario" => "CodigoUsuario"]);
    //}

    public function hasRole($CodigoRolName)
    {
        foreach ($this->roles as $role) {
            if ($role->CodigoRol === $CodigoRolName) {
                return true;
            }
        }
        return false;
    }
    public function hasRoleFlujo($CodigoProceso, $IdActividad)
    {
        $usuarioRoles = PRUsuariosRoles::find()
            ->where(["CodigoUsuario" => $this->CodigoUsuario])
            ->select("IdRol")
            ->column();

        $roleActividades = PRActividades::find()
            ->where([
                "CodigoProceso" => $CodigoProceso,
                "IdActividad" => $IdActividad,
            ])
            ->select("IdRol")
            ->column();
        if (!empty(array_intersect($roleActividades, $usuarioRoles))) {
            return true;
        } else {
            return false;
        }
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
