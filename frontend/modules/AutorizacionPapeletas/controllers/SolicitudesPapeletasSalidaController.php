<?php

namespace frontend\modules\AutorizacionPapeletas\controllers;

use Yii;
use common\models\SolicitudesPapeletasSalida;
use frontend\modules\AutorizacionPapeletas\models\SolicitudesPapeletasSalidaSearch;
use frontend\modules\AutorizacionPapeletas\models\RRHHDelegacionesAutorizacion;
use common\models\AsistenciaAdministrativos;
use common\models\PRTramites;
use common\models\VFuncionarios;
use common\models\PRUsuariosRoles;
use common\models\PRActividades;
use common\models\PRFlujosTramites;
use common\models\PapeletasSalida;
use Jose\Component\KeyManagement\JWKFactory;
use Jose\Component\Signature\Serializer\CompactSerializer as JwsCompactSerializer;
use Jose\Component\Signature\JWSVerifier;
use Jose\Component\Signature\Algorithm\RS256;
use Jose\Component\Core\AlgorithmManager;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\Response;

/**
 * SolicitudesPapeletasSalidaController implements the CRUD actions for SolicitudesPapeletasSalida model.
 */
class SolicitudesPapeletasSalidaController extends Controller
{
    public $identity;

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    public function __construct($id, $module, $config = [])
    {
        parent::__construct($id, $module, $config);
        if (!\Yii::$app->user->isGuest) {
            $this->identity = \Yii::$app->user->getIdentity();
        }
    }

    /**
     * Lists all SolicitudesPapeletasSalida models.
     * @return mixed
     */
    public function actionIndex()
    {
        // Inicializar la variable para evitar warning
        $esDelegado = false;
        //obtener el usuario simulado de la sesion
        $usuarioSimulado = Yii::$app->session->get('jefeSimulado');
        //verificar si el usuario simulado existe
        if (!$usuarioSimulado) {
            return $this->redirect(['/site/index']); // Redirige al dashboard/inicio general
        }
        // Verificar si el usuario simulado es funcionario
        $funcionario = VFuncionarios::find()
            ->select('NombreCompleto, IdPersona, IdUnidad, Unidad')
            ->where(['IdPersona' => trim($usuarioSimulado['IdPersona']), 'CodigoSectorTrabajo' => 'ADM'])
            ->one();
        if (!$funcionario) {
            Yii::$app->session->setFlash('error', 'El usuario simulado no es funcionario.');
            return $this->redirect(['/site/index']); // Redirige al dashboard/inicio general
        }

        // Verificar si tiene el rol 24 (jefe)
        $rolJefe = PRUsuariosRoles::find()
            ->where(['IdRol' => 24, 'CodigoUsuario' => $usuarioSimulado['CodigoUsuario']])
            ->one();
        if (!$rolJefe) {
            // Si no es jefe, verificar si es delegado activo
            $delegacionActiva = RRHHDelegacionesAutorizacion::find()
                ->where(['IdDelegado' => $usuarioSimulado['IdPersona'], 'Estado' => 'A'])
                ->andWhere(['<=', 'FechaInicio', date('Y-m-d')])
                ->andWhere(['>=', 'FechaFin', date('Y-m-d')])
                ->one();
            if (!$delegacionActiva) {
                Yii::$app->session->setFlash('error', 'No tiene permisos para acceder a este módulo.');
                return $this->redirect(['/site/index']); // Redirige al dashboard/inicio general
            } else {
                $esDelegado = true;
            }
        }

        $nombreCompleto = $funcionario->NombreCompleto;
        $idPersona = $funcionario->IdPersona;
        $unidad = $funcionario->Unidad;

        //mostrar solo las solicitudes con el estado pendiente
        $fechaInicio = date('Y-m-d', strtotime('-1 days')); // Hoy - 1 días
        $fechaFin = date('Y-m-d', strtotime('+1 days')); // Hoy + 1 días

        $searchModel = new SolicitudesPapeletasSalidaSearch();
        $searchModel->idUnidad = $usuarioSimulado['IdUnidad']; // Filtrar solo por la unidad del jefe/delegado
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['in', 'CodigoEstado', ['P', 'A']])
            ->andWhere(['between', 'FechaSalida', $fechaInicio, $fechaFin])
            ->andWhere(['IdUnidad' => $usuarioSimulado['IdUnidad']])
            ->orderBy(['IdTramite' => SORT_DESC]);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'nombreCompleto' => $nombreCompleto,
            'idPersona' => $idPersona,
            'unidad' => $unidad,
            'esDelegado' => $esDelegado,
        ]);
    }

    /**
     * Acción para acceder a una solicitud y ver detalles
     */
    public function actionAcceder($IdTramite)
    {
        $model = $this->findModel($IdTramite);
        // Obtener datos del funcionario
        $funcionario = VFuncionarios::findOne(['IdPersona' => $model->IdPersona]);
        // Obtener descripción de estado
        $estado = $model->estados ? $model->estados->Descripcion : $model->CodigoEstado;
        // Obtener unidad
        $unidad = $funcionario ? $funcionario->Unidad : '';
        // Obtener nombre completo
        $nombreCompleto = $funcionario ? $funcionario->NombreCompleto : '';
        // Obtener descripción de tipo de salida
        $tiposSalida = [
            'SO' => 'Salida Oficial',
            'SU' => 'Salida Seguro Universitario',
            'SP' => 'Salida Particular',
        ];
        $tipoSalidaDesc = isset($tiposSalida[$model->TipoSalida]) ? $tiposSalida[$model->TipoSalida] : $model->TipoSalida;

        return $this->render('acceder', [
            'model' => $model,
            'unidad' => $unidad,
            'nombreCompleto' => $nombreCompleto,
            'estadoDesc' => $estado,
            'tipoSalidaDesc' => $tipoSalidaDesc,
        ]);
    }

    /**
     * Acción para aceptar o rechazar una solicitud (decisión)
     */
    public function actionDecidir($IdTramite)
    {
        Yii::info('ENTRA a actionDecidir con IdTramite=' . $IdTramite, 'app');
        $proveido = Yii::$app->request->post('Proveido');
        $post = Yii::$app->request->post();
        Yii::info(['POST' => $post, 'isAjax' => Yii::$app->request->isAjax], 'app');

        // Verificar permisos de jefe simulado y rol 24
        $usuarioSimulado = Yii::$app->session->get('jefeSimulado');
        if (!$usuarioSimulado) {
            Yii::info('CORTE: No existe el jefe simulado', 'app');
            Yii::$app->session->setFlash('error', 'No existe el jefe simulado.');
            return $this->redirect(['index']);
        }
        // Verificar si el usuario simulado es funcionario
        $funcionario = VFuncionarios::find()
            ->select('NombreCompleto, IdPersona, IdUnidad, Unidad')
            ->where(['IdPersona' => trim($usuarioSimulado['IdPersona']), 'CodigoSectorTrabajo' => 'ADM'])
            ->one();
        if (!$funcionario) {
            Yii::info('CORTE: No es un funcionario', 'app');
            Yii::$app->session->setFlash('error', 'No es un funcionario.');
            return $this->redirect(['index']);
        }
        // Verificar si tiene el rol de jefe (rol 24)
        $rol = PRUsuariosRoles::find()
            ->where(['IdRol' => 24, 'CodigoUsuario' => $usuarioSimulado['CodigoUsuario']])
            ->one();
        if (!$rol) {
            // Si no es jefe, verificar si es delegado activo
            $delegacionActiva = RRHHDelegacionesAutorizacion::find()
                ->where(['IdDelegado' => $usuarioSimulado['IdPersona'], 'Estado' => 'A'])
                ->andWhere(['<=', 'FechaInicio', date('Y-m-d')])
                ->andWhere(['>=', 'FechaFin', date('Y-m-d')])
                ->one();
            if (!$delegacionActiva) {
                Yii::$app->session->setFlash('error', 'No tiene permisos para acceder a este módulo.');
                return $this->redirect(['/site/index']); // Redirige al dashboard/inicio general
            } else {

                Yii::info('CORTE: No tiene permisos para autorizar/rechazar solicitudes', 'app');
                Yii::$app->session->setFlash('error', 'No tiene permisos para autorizar/rechazar solicitudes.');
                return $this->redirect(['index']);
            }
        }

        // Obtener actividad actual para el trámite y rol del jefe (24) usando ActiveRecord
        $flujoPendiente = PRFlujosTramites::find()
            ->where(['IdTramite' => $IdTramite, 'CodigoEstado' => 'P', 'FechaHoraDespacho' => null])
            ->orderBy(['FechaHoraRecepcion' => SORT_DESC])
            ->one();
        if ($flujoPendiente){
            $actividadActual = PRActividades::find()->where(['IdProceso' => $flujoPendiente->IdProceso, 'IdActividad' => $flujoPendiente->IdActividad, 'IdRol' => 24])->one();
        }

        // Log detallado antes del chequeo de actividadActual
        Yii::info([
            'flujoPendiente' => $flujoPendiente,
            'actividadActual' => isset($actividadActual) ? $actividadActual : null
        ], 'app');

        if (!isset($actividadActual) || !$actividadActual) {
            $msg = 'No se encontró la actividad actual para el trámite.';
            if (Yii::$app->request->isAjax) {
                Yii::info('RESPONDE JSON error actividadActual', 'app');
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => false, 'message' => $msg];
            }
            Yii::$app->session->setFlash('error', $msg);
            return $this->redirect(['index']);
        }

        $model = $this->findModel($IdTramite);

        // Separar lógica de aceptar y rechazar
        if (isset($post['aceptar'])) {
            Yii::info('LLEGA a aceptar', 'app');
            // Lógica para aceptar
            $fecha = date('Y-m-d H:i:s');
            // 1. Marcar el flujo actual como despachado/aceptado
            $flujoPendiente->FechaHoraDespacho = $fecha;
            $flujoPendiente->CodigoEstado = 'D';
            $flujoPendiente->Proveido = $proveido;
            // Asignar el usuario que autoriza
            $flujoPendiente->CodigoUsuario = $usuarioSimulado['CodigoUsuario'];
            $flujoPendiente->save(false);

            // 2. Analizar la actividad siguiente
            $actividadSiguiente = $actividadActual->ActividadSiguiente;
            $actividades = [];
            if ($actividadSiguiente && strpos($actividadSiguiente, ':') !== false) {
                // Rama de decisión: tomar la parte antes de ':'
                $actividades = array_map('trim', explode(',', strstr($actividadSiguiente, ':', true)));
            } elseif ($actividadSiguiente) {
                // Siguiente(s) simple(s)
                $actividades = array_map('trim', explode(',', $actividadSiguiente));
            }

            if (count($actividades) > 0 && $actividades[0] !== '') {
                // 3. Crear nuevos flujos para cada siguiente actividad
                foreach ($actividades as $idAct) {
                    $nuevoFlujo = new PRFlujosTramites();
                    $nuevoFlujo->IdTramite = $model->IdTramite;
                    $nuevoFlujo->IdProceso = $flujoPendiente->IdProceso;
                    $nuevoFlujo->IdActividad = trim($idAct);
                    $nuevoFlujo->FechaHoraRecepcion = $fecha;
                    $nuevoFlujo->CodigoEstado = 'P';
                    $nuevoFlujo->CodigoUsuario = $model->CodigoUsuario;
                    $nuevoFlujo->Proveido = "";
                    $nuevoFlujo->save(false);
                }
            } else {
                // 4. Si no hay siguiente, terminar trámite y flujo
                $flujoPendiente->CodigoEstado = 'D';
                $flujoPendiente->FechaHoraDespacho = $fecha;
                $flujoPendiente->Proveido = $proveido;
                $flujoPendiente->save(false);
                $tramite = PRTramites::findOne($model->IdTramite);
                if ($tramite) {
                    $tramite->FechaHoraFinTramite = $fecha;
                    $tramite->CodigoEstado = 'T';
                    $tramite->Observaciones = ($tramite->Observaciones ? $tramite->Observaciones : '') . " - Respuesta: $proveido";
                    $tramite->save(false);
                }
            }
            // 5. Cambiar estado de la solicitud
            $model->CodigoEstado = 'A';
            // Generar token QR solo si no existe
            if (empty($model->token_qr)) {
                do {
                    $token = Yii::$app->security->generateRandomString(32);
                } while (SolicitudesPapeletasSalida::find()->where(['token_qr' => $token])->exists());
                $model->token_qr = $token;
            }
            $model->save(false);
            if (Yii::$app->request->isAjax) {
                Yii::info('RESPONDE JSON aceptar', 'app');
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => true, 'message' => 'Solicitud aceptada.'];
            }
            Yii::$app->session->setFlash('success', 'Solicitud aceptada.');
            return $this->redirect(['index']);
        } elseif (isset($post['rechazar'])) {
            Yii::info('LLEGA a rechazar', 'app');
            // Lógica para rechazar (sin crear flujo anterior, solo rechaza trámite y flujos)
            $fecha = date('Y-m-d H:i:s');
            // 1. Marcar el flujo actual como despachado/rechazado
            $flujoPendiente->FechaHoraDespacho = $fecha;
            $flujoPendiente->CodigoEstado = 'R';
            $flujoPendiente->Proveido = $proveido;
            // Asignar el usuario que rechaza
            $flujoPendiente->CodigoUsuario = $usuarioSimulado['CodigoUsuario'];
            $flujoPendiente->save(false);

            // 2. Actualizar todos los flujos pendientes a 'R'
            PRFlujosTramites::updateAll([
                'CodigoEstado' => 'R'
            ], [
                'IdTramite' => $model->IdTramite,
                'CodigoEstado' => 'P'
            ]);

            // 3. Actualizar el trámite a rechazado
            $tramite = PRTramites::findOne($model->IdTramite);
            if ($tramite) {
                $tramite->FechaHoraFinTramite = $fecha;
                $tramite->CodigoEstado = 'R';
                $tramite->Observaciones = ($tramite->Observaciones ? $tramite->Observaciones : '') . "- Respuesta: $proveido";
                $tramite->save(false);
            }

            // 4. Cambiar estado de la solicitud
            $model->CodigoEstado = 'R';
            $model->Observaciones = $proveido;
            $model->save(false);
            if (Yii::$app->request->isAjax) {
                Yii::info('RESPONDE JSON rechazar', 'app');
                Yii::$app->response->format = Response::FORMAT_JSON;
                return ['success' => true, 'message' => 'Solicitud rechazada.'];
            }
            Yii::$app->session->setFlash('success', 'Solicitud rechazada.');
            return $this->redirect(['index']);
        } else {
            Yii::info('NO es aceptar ni rechazar', 'app');
            return $this->redirect(['index']);
        }

        // Redirigir si se accede directamente
        return $this->redirect(['index']);
    }

    /**
     * Permite finalizar una solicitud aceptada registrando la hora de retorno
     */
    public function actionFinalizarRetorno($IdTramite = null, $token = null, $jwt = null)
    {
        if ($jwt) {
            // Detectar si es JWS (3 partes) o JWE (5 partes)
            $partes = explode('.', $jwt);
            if (count($partes) === 3) {
                // JWS: solo verificar firma
                $publicKey = JWKFactory::createFromKeyFile(
                    \Yii::getAlias('C:/xampp/htdocs/papeletas/PapeletasSalida/certs/public.pem'),
                    null,
                    [
                        'alg' => 'RS256',
                        'use' => 'sig',
                    ]
                );
                $jwtJws = (new JwsCompactSerializer())->unserialize($jwt);
                $verifier = new JWSVerifier(new AlgorithmManager([new RS256()]));
                $isValid = $verifier->verifyWithKey($jwtJws, $publicKey, 0);
                if (!$isValid) {
                    throw new \yii\web\ForbiddenHttpException('JWT inválido (firma no válida).');
                }
                $payload = json_decode($jwtJws->getPayload(), true);
            } elseif (count($partes) === 5) {
                // JWE: descifrar y luego verificar firma
                $privateKey = JWKFactory::createFromKeyFile(
                    \Yii::getAlias('C:/xampp/htdocs/papeletas/PapeletasSalida/certs/private.pem'),
                    null,
                    [
                        'alg' => 'RSA-OAEP',
                        'use' => 'enc',
                    ]
                );
                $jwe = (new \Jose\Component\Encryption\Serializer\CompactSerializer())->unserialize($jwt);
                $decrypter = new \Jose\Component\Encryption\JWEDecrypter(
                    new \Jose\Component\Core\AlgorithmManager([new \Jose\Component\Encryption\Algorithm\KeyEncryption\RSAOAEP()]),
                    new \Jose\Component\Core\AlgorithmManager([new \Jose\Component\Encryption\Algorithm\ContentEncryption\A128CBCHS256()]),
                    new \Jose\Component\Encryption\Compression\CompressionMethodManager([])
                );
                $success = $decrypter->decryptUsingKey($jwe, $privateKey, 0);
                if (!$success) {
                    throw new \yii\web\ForbiddenHttpException('No se pudo descifrar el JWT (JWE).');
                }
                $jwsCompact = $jwe->getPayload();
                $publicKey = JWKFactory::createFromKeyFile(
                    \Yii::getAlias('C:/xampp/htdocs/papeletas/PapeletasSalida/certs/public.pem'),
                    null,
                    [
                        'alg' => 'RS256',
                        'use' => 'sig',
                    ]
                );
                $jwtJws = (new JwsCompactSerializer())->unserialize($jwsCompact);
                $verifier = new JWSVerifier(new AlgorithmManager([new RS256()]));
                $isValid = $verifier->verifyWithKey($jwtJws, $publicKey, 0);
                if (!$isValid) {
                    throw new \yii\web\ForbiddenHttpException('JWT inválido (firma no válida).');
                }
                $payload = json_decode($jwtJws->getPayload(), true);
            } else {
                throw new \yii\web\ForbiddenHttpException('Formato de JWT no soportado.');
            }
            if (!$payload || empty($payload['IdTramite']) || empty($payload['token_qr'])) {
                throw new \yii\web\ForbiddenHttpException('Datos de JWT incompletos.');
            }
            $model = SolicitudesPapeletasSalida::findOne(['IdTramite' => $payload['IdTramite'], 'token_qr' => $payload['token_qr']]);
        } else {
            $model = SolicitudesPapeletasSalida::findOne(['IdTramite' => $IdTramite, 'token_qr' => $token]);
        }
        //$model = SolicitudesPapeletasSalida::findOne(['IdTramite' => $payload['IdTramite'], 'token_qr' => $payload['token_qr']]);
        if (!$model) {
            Yii::$app->session->setFlash('error', 'Solicitud no encontrada o token inválido.');
            return $this->redirect(['index']);
        }

        // Validar que el usuario autenticado sea autorizado (jefe o delegado de la unidad)
        $usuarioSimulado = Yii::$app->session->get('jefeSimulado');
        if (!$usuarioSimulado) {
            Yii::$app->session->setFlash('error', 'No existe el usuario simulado.');
            return $this->redirect(['index']);
        }
        // Verificar si es jefe de la unidad
        $esJefe = PRUsuariosRoles::find()
            ->where(['IdRol' => 24, 'CodigoUsuario' => $usuarioSimulado['CodigoUsuario']])
            ->exists();
        // Verificar si es delegado activo de la unidad
        $esDelegado = RRHHDelegacionesAutorizacion::find()
            ->where([
                'IdDelegado' => $usuarioSimulado['IdPersona'],
                'IdUnidad' => $model->idUnidad,
                'Estado' => 'A'
            ])
            ->andWhere(['<=', 'FechaInicio', date('Y-m-d')])
            ->andWhere(['>=', 'FechaFin', date('Y-m-d')])
            ->exists();
        if (!$esJefe && !$esDelegado) {
            if (Yii::$app->request->isAjax) {
                Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                return ['success' => false, 'message' => 'Solo el jefe o delegado autorizado de la unidad puede finalizar esta solicitud.'];
            }
            Yii::$app->session->setFlash('error', 'Solo el jefe o delegado autorizado de la unidad puede finalizar esta solicitud.');
            return $this->redirect(['/site/index']);
        }

        // Negar acceso si es Salida Particular SR o PI
        if ($model->TipoSalida === 'SP' && in_array($model->SalidaParticular, ['SR', 'PI'])) {
            if (Yii::$app->request->isAjax) {
                Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                return ['success' => false, 'message' => 'No se puede finalizar este tipo de papeleta por este medio. Use el botón especial de finalización sin Retorno/Ingreso.'];
            }
            Yii::$app->session->setFlash('error', 'No se puede finalizar este tipo de papeleta por este medio. Use el botón especial de finalización.');
            return $this->redirect(['index']);
        } else if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return ['success' => true];
        }

        //$model = $this->findModel($IdTramite);
        if ($model->CodigoEstado !== 'A') {
            if (Yii::$app->request->isAjax) {
                Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                return ['success' => false, 'message' => 'Solo se puede finalizar una solicitud aceptada.'];
            }
            Yii::$app->session->setFlash('error', 'Solo se puede finalizar una solicitud aceptada.');
            return $this->redirect(['index']); 
        }
        $funcionario = VFuncionarios::findOne(['IdPersona' => $model->IdPersona]);
        $NombreCompleto = $funcionario ? $funcionario->NombreCompleto : '';
        $unidad = $funcionario ? $funcionario->Unidad : '';
        if (Yii::$app->request->isPost && $model->load(Yii::$app->request->post())) {
            // Validar que la hora de retorno sea mayor que la hora de salida
            if ($model->HoraSalida && $model->HoraRetorno) {
                $hSalida = strtotime($model->HoraSalida);
                $hRetorno = strtotime($model->HoraRetorno);
                if ($hRetorno <= $hSalida) {
                    Yii::$app->session->setFlash('error', 'La hora de retorno debe ser mayor que la hora de salida.');
                    return $this->redirect(Yii::$app->request->url);
                }
            }
            // Obtener el usuario que finaliza (jefeSimulado)
            $usuarioSimulado = Yii::$app->session->get('jefeSimulado');
            // 1. Finalizar el flujo de trámites (poner estado D al flujo pendiente, solo si es la actividad final: IdActividad = 1000)
            $flujoPendiente = PRFlujosTramites::find()
                ->where([
                    'IdTramite' => $model->IdTramite,
                    'CodigoEstado' => 'P',
                    'FechaHoraDespacho' => null,
                    'IdActividad' => 1000
                ])
                ->orderBy(['FechaHoraRecepcion' => SORT_DESC])
                ->one();
            $fecha = date('Y-m-d H:i:s');
            if ($flujoPendiente) {
                $flujoPendiente->CodigoEstado = 'D';
                $flujoPendiente->FechaHoraDespacho = $fecha;
                // Asignar el usuario que finaliza
                if ($usuarioSimulado && !empty($usuarioSimulado['CodigoUsuario'])) {
                    $flujoPendiente->CodigoUsuario = $usuarioSimulado['CodigoUsuario'];
                }
                $flujoPendiente->save(false);
            }
            // 2. Finalizar el trámite (PRTramites)
            $tramite = PRTramites::findOne($model->IdTramite);
            if ($tramite) {
                $tramite->FechaHoraFinTramite = $fecha;
                $tramite->CodigoEstado = 'T';
                $tramite->save(false);
            }
            // 3. Finalizar la solicitud
            $model->CodigoEstado = 'T';
            $model->save(false);
            // 4. Insertar en PapeletasSalida
            $papeleta = new PapeletasSalida();
            $papeleta->IdPersona = $model->IdPersona;
            $papeleta->IdUnidad = $model->idUnidad;
            $papeleta->TipoSalida = $model->TipoSalida;
            $papeleta->SalidaParticular = $model->SalidaParticular; // NUEVO: guardar tipo de salida particular
            $papeleta->HoraSalida = $model->HoraSalida;
            $papeleta->HoraRetorno = $model->HoraRetorno;
            $papeleta->FechaSalida = $model->FechaSalida;
            $papeleta->Observaciones = $model->Observaciones;
            // Calcular contador de horas si ambos existen
            if ($model->HoraSalida && $model->HoraRetorno) {
                $h1 = strtotime($model->HoraSalida);
                $h2 = strtotime($model->HoraRetorno);
                $diff = ($h2 - $h1) / 3600;
                $papeleta->ContadorHrs = $diff > 0 ? round($diff, 2) : null;
            }
            $papeleta->codigoEstado = 'V';
            $papeleta->save(false); // Guardar sin validación para evitar restricción de unicidad
            Yii::$app->session->setFlash('success', 'Hora de retorno registrada, trámite y solicitud finalizados, y papeleta generada.');
            return $this->redirect(['index']);
        }
        return $this->render('finalizar-retorno', [
            'model' => $model,
            'NombreCompleto' => $NombreCompleto,
            'unidad' => $unidad,
        ]);
    }

    /**
     * Reporte de todas las papeletas de salida con filtro por mes y año
     */
    public function actionReportePapeletas()
    {
        $request = Yii::$app->request;
        $mes = $request->get('mes');
        $anio = $request->get('anio');
        $idPersona = $request->get('id_persona');
        $jefeSimulado = Yii::$app->session->get('jefeSimulado');
        $pageSize = $request->get('pageSize', 200);

        $query = PapeletasSalida::find();
        // Filtrar solo por la unidad del jefe/delegado
        if ($jefeSimulado && isset($jefeSimulado['IdUnidad'])) {
            $query->andWhere(['IdUnidad' => $jefeSimulado['IdUnidad']]);
        }
        if ($mes && $anio) {
            $query->andWhere(["and",
                ["=", "MONTH(FechaSalida)", $mes],
                ["=", "YEAR(FechaSalida)", $anio]
            ]);
        } elseif ($mes) {
            $query->andWhere(["=", "MONTH(FechaSalida)", $mes]);
        } elseif ($anio) {
            $query->andWhere(["=", "YEAR(FechaSalida)", $anio]);
        }
        if ($idPersona) {
            $query->andWhere(['IdPersona' => $idPersona]);
        }
        $query->orderBy(['FechaSalida' => SORT_DESC]);

        $dataProvider = new \yii\data\ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => $pageSize,
            ],
        ]);
        return $this->render('reporte-papeletas', [
            'dataProvider' => $dataProvider,
            'mes' => $mes,
            'anio' => $anio,
            'idPersona' => $idPersona,
            // Buscar nombre de la persona si hay filtro
            'nombreCompleto' => $idPersona ? (VFuncionarios::findOne(['IdPersona' => $idPersona])->NombreCompleto ?? null) : null,
        ]);
    }

    /**
     * Finds the SolicitudesPapeletasSalida model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $IdTramite Id Tramite
     * @return SolicitudesPapeletasSalida the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($IdTramite)
    {
        if (($model = SolicitudesPapeletasSalida::findOne($IdTramite)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    /**
     * Finaliza automáticamente papeletas Sin Retorno o Ingreso por asistencia
     */
    public function actionFinalizarPorAsistencia()
    {
        $contadorFinalizadas = 0;
        $contadorNoFinalizadas = 0;
        $hoy = date('Y-m-d');
        $ayer = date('Y-m-d', strtotime('-1 day'));
        $usuarioSimulado = Yii::$app->session->get('jefeSimulado');
        $papeletas = SolicitudesPapeletasSalida::find()
            ->where([
                'CodigoEstado' => 'A',
                'TipoSalida' => 'SP',
                'idUnidad' => $usuarioSimulado['IdUnidad'],
            ])
            ->andWhere(['in', 'FechaSalida', [$hoy, $ayer]])
            ->andWhere(['in', 'SalidaParticular', ['SR', 'PI']])
            ->all();
        $noFinalizadas = [];
        $finalizadas = [];
        // NUEVO: Si no hay papeletas, mostrar mensaje claro
        if (empty($papeletas)) {
            $mensaje = 'No hay papeletas Sin Retorno o Ingreso pendientes para finalizar automáticamente.';
            return $this->renderPartial('_resultadoFinalizacion', [
                'mensaje' => $mensaje,
                'noFinalizadas' => [],
                'finalizadas' => [],
            ]);
        }
        foreach ($papeletas as $papeleta) {
            $finalizar = false;
            // Sin Retorno: SalidaParticular = 'SR' y solo considerar HoraSalida (ya no comparar con HoraRetorno)
            if (
                $papeleta->SalidaParticular === 'SR') {
                $horaPapeleta = strtotime($papeleta->HoraSalida);
                $minutosPapeleta = (int)date('H', $horaPapeleta) * 60 + (int)date('i', $horaPapeleta);
                $asistencia = AsistenciaAdministrativos::find()
                    ->andWhere(["=", new \yii\db\Expression("CAST(HoraRegistroSalida AS DATE)"), $papeleta->FechaSalida])
                    ->andWhere([
                        'IdPersona' => $papeleta->IdPersona,
                    ])
                    ->andWhere([
                        'between',
                        new \yii\db\Expression("(DATEPART(HOUR, HoraRegistroSalida)*60+DATEPART(MINUTE, HoraRegistroSalida))"),
                        $minutosPapeleta - 5,
                        $minutosPapeleta + 5
                    ])
                    ->one();
                if ($asistencia) {
                    $finalizar = true;
                }
            }
            // Ingreso: SalidaParticular = 'PI' y solo considerar HoraSalida (ya no comparar con HoraRetorno)
            if (
                $papeleta->SalidaParticular === 'PI') {
                $horaPapeleta = strtotime($papeleta->HoraRetorno);
                $minutosPapeleta = (int)date('H', $horaPapeleta) * 60 + (int)date('i', $horaPapeleta);
                $asistencia = AsistenciaAdministrativos::find()
                    ->andWhere(["=", new \yii\db\Expression("CAST(HoraRegistroEntrada AS DATE)"), $papeleta->FechaSalida])
                    ->andWhere([
                        'IdPersona' => $papeleta->IdPersona,
                    ])
                    ->andWhere([
                        'between',
                        new \yii\db\Expression("(DATEPART(HOUR, HoraRegistroEntrada)*60+DATEPART(MINUTE, HoraRegistroEntrada))"),
                        $minutosPapeleta - 5,
                        $minutosPapeleta + 5
                    ])
                    ->one();
                if ($asistencia) {
                    $finalizar = true;
                }
            }
            if ($finalizar) {
                $fecha = date('Y-m-d H:i:s');
                // 1. Finalizar el flujo pendiente (solo si es la actividad final: IdActividad = 1000)
                $flujoPendiente = PRFlujosTramites::find()
                    ->where([
                        'IdTramite' => $papeleta->IdTramite,
                        'CodigoEstado' => 'P',
                        'FechaHoraDespacho' => null,
                        'IdActividad' => 1000
                    ])
                    ->orderBy(['FechaHoraRecepcion' => SORT_DESC])
                    ->one();
                if ($flujoPendiente) {
                    $flujoPendiente->CodigoEstado = 'D';
                    $flujoPendiente->FechaHoraDespacho = $fecha;
                    if ($usuarioSimulado && !empty($usuarioSimulado['CodigoUsuario'])) {
                        $flujoPendiente->CodigoUsuario = $usuarioSimulado['CodigoUsuario'];
                    }
                    $flujoPendiente->save(false);
                }
                // 2. Finalizar el trámite (PRTramites)
                $tramite = PRTramites::findOne($papeleta->IdTramite);
                if ($tramite) {
                    $tramite->FechaHoraFinTramite = $fecha;
                    $tramite->CodigoEstado = 'T';
                    $tramite->save(false);
                }
                // 3. Finalizar la solicitud
                $papeleta->CodigoEstado = 'T';
                $papeleta->save(false);
                // 4. Insertar en PapeletasSalida
                $nuevaPapeleta = new PapeletasSalida();
                $nuevaPapeleta->IdPersona = $papeleta->IdPersona;
                $nuevaPapeleta->IdUnidad = $papeleta->idUnidad;
                $nuevaPapeleta->TipoSalida = $papeleta->TipoSalida;
                $nuevaPapeleta->SalidaParticular = $papeleta->SalidaParticular; // NUEVO: guardar tipo de salida particular
                $nuevaPapeleta->HoraSalida = $papeleta->HoraSalida;
                $nuevaPapeleta->HoraRetorno = $papeleta->HoraRetorno;
                $nuevaPapeleta->FechaSalida = $papeleta->FechaSalida;
                $nuevaPapeleta->Observaciones = $papeleta->Observaciones;
                if ($papeleta->HoraSalida && $papeleta->HoraRetorno) {
                    $h1 = strtotime($papeleta->HoraSalida);
                    $h2 = strtotime($papeleta->HoraRetorno);
                    $diff = ($h2 - $h1) / 3600;
                    $nuevaPapeleta->ContadorHrs = $diff > 0 ? round($diff, 2) : null;
                }
                $nuevaPapeleta->codigoEstado = 'V';
                $nuevaPapeleta->save(false);
                $contadorFinalizadas++;
                // Guardar datos de la papeleta finalizada
                $finalizadas[] = [
                    'IdTramite' => $papeleta->IdTramite,
                    'IdPersona' => $papeleta->IdPersona,
                    'FechaSalida' => $papeleta->FechaSalida,
                    'HoraSalida' => $papeleta->HoraSalida,
                    'HoraRetorno' => $papeleta->HoraRetorno,
                    'Observaciones' => $papeleta->Observaciones,
                ];
            } else {
                $contadorNoFinalizadas++;
                $noFinalizadas[] = [
                    'IdTramite' => $papeleta->IdTramite,
                    'IdPersona' => $papeleta->IdPersona,
                    'FechaSalida' => $papeleta->FechaSalida,
                    'HoraSalida' => $papeleta->HoraSalida,
                    'HoraRetorno' => $papeleta->HoraRetorno,
                    'Observaciones' => $papeleta->Observaciones,
                    'motivo' => 'No se encontró registro de asistencia en el rango de hora permitido',
                ];
            }
        }
        $mensaje = "Papeletas finalizadas: $contadorFinalizadas. No finalizadas: $contadorNoFinalizadas.";
        return $this->renderPartial('_resultadoFinalizacion', [
            'mensaje' => $mensaje,
            'noFinalizadas' => $noFinalizadas,
            'finalizadas' => $finalizadas, // NUEVO
        ]);
    }

    /**
     * Acción para mostrar la vista de delegaciones
     */
    public function actionDelegaciones()
    {
        $delegaciones = RRHHDelegacionesAutorizacion::find()->all();
        $rows = [];
        $hoy = date('Y-m-d');
        foreach ($delegaciones as $delegacion) {
            $nombreDelegado = null;
            $idDelegado = trim($delegacion->IdDelegado);
            // Cambiar estado a inactivo si la fecha de fin ya pasó
            if ($delegacion->FechaFin && $delegacion->FechaFin < $hoy && $delegacion->Estado === 'A') {
                $delegacion->Estado = 'I';
                $delegacion->save(false);
            }
            $funcionario = VFuncionarios::find()->where(['IdPersona' => $idDelegado])->one();
            if ($funcionario) {
                $nombreDelegado = $funcionario->NombreCompleto;
            }
            $rows[] = [
                'Id' => $delegacion->Id,
                'IdJefe' => $delegacion->IdJefe,
                'NombreDelegado' => $nombreDelegado,
                'IdUnidad' => $delegacion->IdUnidad,
                'FechaInicio' => $delegacion->FechaInicio,
                'FechaFin' => $delegacion->FechaFin,
                'Estado' => $delegacion->Estado,
            ];
        }
        $dataProvider = new \yii\data\ArrayDataProvider([
            'allModels' => $rows,
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);
        return $this->render('delegaciones', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Crear una nueva delegación
     */
    public function actionCrearDelegacion()
    {
        $model = new RRHHDelegacionesAutorizacion();
        $jefeSimulado = \Yii::$app->session->get('jefeSimulado');
        if ($jefeSimulado && isset($jefeSimulado['IdPersona'])) {
            $model->IdJefe = $jefeSimulado['IdPersona'];
        }
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Delegación creada correctamente.');
            return $this->redirect(['delegaciones']);
        }
        return $this->render('crear_delegacion', [
            'model' => $model,
        ]);
    }

    /**
     * Renovar una delegación: suma 30 días a la fecha de fin y la pone activa
     */
    public function actionRenovarDelegacion($id)
    {
        $model = RRHHDelegacionesAutorizacion::findOne($id);
        if (!$model) {
            throw new \yii\web\NotFoundHttpException('La delegación no existe.');
        }
        $hoy = date('Y-m-d');
        $fechaFinActual = $model->FechaFin ? $model->FechaFin : $hoy;
        // Si la fecha de fin está en el pasado, renovar desde hoy
        if ($fechaFinActual < $hoy) {
            $nuevaFechaFin = date('Y-m-d', strtotime($hoy . ' +7 days'));
        } else {
            $nuevaFechaFin = date('Y-m-d', strtotime($fechaFinActual . ' +7 days'));
        }
        $model->FechaFin = $nuevaFechaFin;
        // Solo activar si la nueva fecha de fin es igual o mayor a hoy
        if ($nuevaFechaFin >= $hoy) {
            $model->Estado = 'A';
            $mensaje = 'Delegación renovada por 7 días y activada.';
        } else {
            $mensaje = 'Delegación renovada, pero sigue inactiva porque la fecha de fin sigue siendo pasada.';
        }
        $model->save(false);
        Yii::$app->session->setFlash('success', $mensaje);
        return $this->redirect(['delegaciones']);
    }

    /**
     * Acción AJAX para buscar personas por nombre, limitado a la unidad del jefe o sus hijas
     */
    public function actionBuscarPersonaUnidad($q = null)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $jefeSimulado = Yii::$app->session->get('jefeSimulado');
        if (!$jefeSimulado || !$q || strlen($q) < 3) {
            return ['results' => []];
        }
        // Obtener la unidad del jefe y sus hijas
        $idUnidadJefe = $jefeSimulado['IdUnidad'];
        $hijas = \common\models\Organigrama::find()->select('IdUnidad')->where(['IdPadreUnidad' => $idUnidadJefe])->column();
        $unidadesPermitidas = array_merge([$idUnidadJefe], $hijas);
        // Buscar personas en esas unidades cuyo nombre coincida
        $personas = \common\models\VFuncionarios::find()
            ->select(['IdPersona', 'NombreCompleto', 'IdUnidad'])
            ->where(['in', 'IdUnidad', $unidadesPermitidas])
            ->andWhere(['like', 'NombreCompleto', $q])
            ->limit(15)
            ->all();
        $results = [];
        foreach ($personas as $p) {
            $results[] = [
                'id' => $p->IdPersona,
                'text' => $p->NombreCompleto,
                'id_unidad' => $p->IdUnidad,
            ];
        }
        return ['results' => $results];
    }

    /**
     * Acción AJAX para actualizar el estado de una delegación a inactivo
     */
    public function actionActualizarDelegacion($id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $model = RRHHDelegacionesAutorizacion::findOne($id);
        if (!$model) {
            return ['success' => false, 'message' => 'No se encontró la delegación.'];
        }
        $model->Estado = 'I';
        if ($model->save(false)) {
            return ['success' => true, 'message' => 'Delegación actualizada a inactiva.'];
        } else {
            return ['success' => false, 'message' => 'No se pudo actualizar la delegación.'];
        }
    }
}
