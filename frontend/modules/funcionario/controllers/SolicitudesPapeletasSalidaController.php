<?php

namespace frontend\modules\funcionario\controllers;

use Yii;
use frontend\modules\funcionario\models\SolicitudesPapeletasSalida;
use frontend\modules\funcionario\models\SolicitudesPapeletasSalidaSearch;
use frontend\modules\funcionario\models\PRTramites;
use common\models\VFuncionarios;
use frontend\modules\funcionario\models\PRUsuariosRoles;
use frontend\modules\funcionario\models\PRActividades;
use frontend\modules\funcionario\models\PRProcesos;
use frontend\modules\funcionario\models\PRFlujosTramites;
use frontend\modules\funcionario\models\HorariosAdministrativos;
use frontend\modules\funcionario\models\TiposHorarios;
use common\helpers\JwtHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\VarDumper;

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
        $usuarioSimulado = Yii::$app->session->get('usuarioSimulado');
        if (!$usuarioSimulado) {
            return $this->redirect(['funcionario/default/simulacion-usuario']);
        }
        // Obtener datos del funcionario simulado
        $funcionario = VFuncionarios::find()
            ->select(['NombreCompleto', 'IdPersona', 'Unidad'])
            ->where(['IdPersona' => trim($usuarioSimulado['IdPersona'])])
            ->one();
        $nombreCompleto = $funcionario ? $funcionario->NombreCompleto : '';
        $idPersona = $funcionario ? $funcionario->IdPersona : '';
        $unidad = $funcionario ? $funcionario->Unidad : '';

        $papeletaActual = SolicitudesPapeletasSalida::find()
            ->where(['IdPersona' => trim($usuarioSimulado['IdPersona'])])
            ->andWhere(['in', 'CodigoEstado', ['P', 'A','T','R']])
            ->orderBy(['IdTramite' => SORT_DESC])
            ->one();

        // Obtener zona horaria PHP
        $zonaHoraria = date_default_timezone_get();

        return $this->render('index', [
            'nombreCompleto' => $nombreCompleto,
            'idPersona' => $idPersona,
            'unidad' => $unidad,
            'papeletaActual' => $papeletaActual,
            'zonaHoraria' => $zonaHoraria,
        ]);
    }

    /**
     * Displays a single SolicitudesPapeletasSalida model.
     * @param int $IdTramite Id Tramite
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($IdTramite)
    {
        $model = $this->findModel($IdTramite);
        // Obtener nombre completo del funcionario
        $funcionario = VFuncionarios::find()
            ->select(['NombreCompleto', 'Unidad', 'IdPersona'])
            ->where(['IdPersona' => $model->IdPersona])
            ->one();
        $nombreCompleto = $funcionario ? $funcionario->NombreCompleto : '';
        $nombreUnidad = $funcionario ? $funcionario->Unidad : '';
        return $this->render('view', [
            'model' => $model,
            'nombreCompleto' => $nombreCompleto,
            'nombreUnidad' => $nombreUnidad,
        ]);
    }

    /**
     * Creates a new SolicitudesPapeletasSalida model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        Yii::debug('Inicio de la acción create', __METHOD__);
        //obtener el usuario simulado de la sesion
        $usuarioSimulado = Yii::$app->session->get('usuarioSimulado');
        //verificar si el usuario simulado existe
        if (!$usuarioSimulado) {
            Yii::$app->session->setFlash('error', 'No existe el usuario simulado.');
            return $this->redirect(['funcionario/default/simulacion-usuario']);
        }
        //verificar si el usuario es un funcionario
        $funcionario = VFuncionarios::find()->select('NombreCompleto, IdPersona,IdUnidad,Unidad')->where(['IdPersona' => trim($usuarioSimulado['IdPersona']), 'CodigoSectorTrabajo'=>'ADM'])->one();
        if (!$funcionario) {
            Yii::$app->session->setFlash('error', 'No es un funcionario.');
            return $this->redirect(['funcionario/default/simulacion-usuario']);
        }

        //verificar si el usuario simulado tiene el rol 17
        $rol = PRUsuariosRoles::find()->where(['IdRol' => 17, 'CodigoUsuario' => $usuarioSimulado['CodigoUsuario']])->one();
        if (!$rol) {
            Yii::$app->session->setFlash('error', 'No tiene permisos para crear solicitudes de papeletas de salida.');
            return $this->redirect(['funcionario/default/simulacion-usuario']);
        }
        
        $model = new SolicitudesPapeletasSalida();

        // Obtener tipo de horario actual del funcionario
        $tipoHorario = null;
        $datosTurnos = null;
        $ahora = date('Y-m-d 00:00:00.000');
        $diaActual = strtoupper(date('D'));
        $diasMap = [
            'Mon' => 'LUN',
            'Tue' => 'MAR',
            'Wed' => 'MIE',
            'Thu' => 'JUE',
            'Fri' => 'VIE',
            'Sat' => 'SAB',
            'Sun' => 'DOM',
        ];
        $diaActual = $diasMap[date('D')];
        $dias = ['VIE','JUE','MIE','MAR','LUN'];
        $diasBusqueda = array_unique(array_merge([$diaActual], $dias));
        $horario = [];
        foreach ($diasBusqueda as $dia) {
            $horario = HorariosAdministrativos::find()
                ->where(['IdPersona' => trim($usuarioSimulado['IdPersona'])])
                ->andWhere(['FechaHoraFinal' => null]) // Solo los que son NULL
                ->andWhere(['Dia' => $dia])
                ->orderBy(['FechaHoraInicio' => SORT_DESC])
                ->all();
            if ($horario) {
                break; // Salir del bucle si se encuentra un horario 
            }
        }
        if ($horario) {
            $tipoHorario = $horario[0]->CodigoTipoHorario;
            if (count($horario) === 2) {
                // Dos turnos: mostrar ambos (filtrar solo por tipo de horario)
                $turnos = TiposHorarios::find()
                    ->select(['CodigoTurno', 'HoraEntrada', 'HoraSalida'])
                    ->where(['CodigoTipoHorario' => $tipoHorario])
                    ->orderBy(['CodigoTurno' => SORT_ASC])
                    ->asArray()
                    ->all();
                $datosTurnos = $turnos;
            } elseif (count($horario) === 1) {
                // Un solo turno: filtrar por tipo de horario y código de turno
                $codigoTurno = $horario[0]->CodigoTurno;
                $turnos = TiposHorarios::find()
                    ->select(['CodigoTurno', 'HoraEntrada', 'HoraSalida'])
                    ->where([
                        'CodigoTipoHorario' => $tipoHorario,
                        'CodigoTurno' => $codigoTurno
                    ])
                    ->orderBy(['CodigoTurno' => SORT_ASC])
                    ->asArray()
                    ->all();
                $datosTurnos = $turnos;
            } else {
                $datosTurnos = [];
            }
        }

        

        //solicitud post
        if($model->load(Yii::$app->request->post()) && Yii::$app->request->isPost){
            // --- INICIO AJUSTE PARA GUARDAR SalidaParticular ---
            $tipoSalida = $model->TipoSalida;
            $tipoPapeletaAux = Yii::$app->request->post('tipoPapeletaAux', null);
            if ($tipoSalida === 'SP') {
                if ($tipoPapeletaAux === 'SR') {
                    $model->SalidaParticular = 'SR';
                } elseif ($tipoPapeletaAux === 'I') {
                    $model->SalidaParticular = 'PI';
                } else {
                    $model->SalidaParticular = '';
                }
            } else {
                $model->SalidaParticular = '';
            }
            // --- FIN AJUSTE ---

            $idProceso = PRProcesos::find()->select('IdProceso')->where(['IdProceso' => 22])->scalar();
            if (!$idProceso) {
                Yii::$app->session->setFlash('error', 'No se encontro el proceso.');
                return $this->redirect(['index']);
            }
            //crear el tramite
            $tramite = new PRTramites();
            $tramite->IdProceso = $idProceso;
            $tramite->IdPersona = trim($usuarioSimulado['IdPersona']);
            $tramite->FechaHoraInicioTramite = date('Y-m-d H:i:s');
            $tramite->FechaHoraFinTramite = null;
            $tramite->CodigoEstado = 'V';
            $tramite->Observaciones = null;
            $tramite->CodigoUsuario = trim($usuarioSimulado['CodigoUsuario']);

            if (!$tramite->save()) {
                Yii::error([
                    'model' => 'PRTramites',
                    'attributes' => $tramite->attributes,
                    'errors' => $tramite->getErrors(),
                ], 'app');
                Yii::$app->session->setFlash('error', 'Error al guardar el tramite.');
                return $this->redirect(['index']);
            }
            //verificar si el flujo ya existe
            $flujo = PRFlujosTramites::find()->where(['IdTramite' => $tramite->IdTramite, 'CodigoEstado'=> 'P'])->exists();
            //si no existe el flujo
            if (!$flujo){
                //buscar la actividad inicial del proceso
                $actividad = PRActividades::find()->where(['IdProceso' => $idProceso, 'ActividadAnterior'=>null])->orderBy(['IdActividad' => SORT_ASC])->one();
                //crear el flujo
                if($actividad){
                    $flujo = new PRFlujosTramites();
                    $flujo->IdTramite = $tramite->IdTramite;
                    $flujo->IdProceso = $tramite->IdProceso;
                    $flujo->IdActividad = $actividad->IdActividad;
                    $flujo->FechaHoraRecepcion = date('Y-m-d H:i:s');
                    $flujo->FechaHoraDespacho = null;
                    $flujo->CodigoEstado = 'P';
                    $flujo->CodigoUsuario = $tramite->CodigoUsuario;
                    //guardar el flujo
                    if (!$flujo->save()) {
                        Yii::error([
                            'model' => 'PRFlujosTramites',
                            'attributes' => $flujo->attributes,
                            'errors' => $flujo->getErrors(),
                        ], 'app');
                        Yii::$app->session->setFlash('error', 'Error al guardar el flujo.');
                    }
                }else{
                    Yii::$app->session->setFlash('error', 'no se encontro la actividad inicial.');
                }
            }else{
                Yii::$app->session->setFlash('error', 'Ya existe un flujo activo para este tramite.');
            }
            //verificar si ya existe la solicitud en nuestra tabla
            $Solicitud = SolicitudesPapeletasSalida::find()->where(['IdTramite' => $tramite->IdTramite])->one();
            if ($Solicitud) {
                Yii::$app->session->setFlash('error', 'Ya existe una solicitud para este tramite.');
                return $this->redirect(['index']);
            }

            //Prellenar datos del formulario
            $model->IdTramite = $tramite->IdTramite;
            $model->IdPersona = trim($tramite->IdPersona);
            $model->idUnidad = trim($usuarioSimulado['IdUnidad']);
            $model->CodigoEstado = 'P';
            $model->CodigoUsuario = trim($tramite->CodigoUsuario);

            if($model->save()){
                // Avanzar el flujo a la siguiente actividad automáticamente (solo avance, $anterior = false)
                // 1. Buscar el flujo pendiente actual
                $flujoPendiente = PRFlujosTramites::find()
                    ->where(['IdTramite' => $tramite->IdTramite, 'CodigoEstado' => 'P', 'FechaHoraDespacho' => null])
                    ->orderBy(['FechaHoraRecepcion' => SORT_DESC])
                    ->one();
                if ($flujoPendiente) {
                    // 2. Buscar la actividad actual
                    $actividadActual = PRActividades::find()
                        ->where([
                            'IdProceso' => $flujoPendiente->IdProceso,
                            'IdActividad' => $flujoPendiente->IdActividad,
                            'IdRol' => 17 // Rol del jefe de unidad
                        ])->one();
                    if ($actividadActual && $actividadActual->ActividadSiguiente) {
                        // 3. Puede haber varias siguientes (separadas por coma)
                        $actividadesSiguientes = explode(',', $actividadActual->ActividadSiguiente);
                        $fecha = date('Y-m-d H:i:s');
                        foreach ($actividadesSiguientes as $idActividadSiguiente) {
                            $nuevoFlujo = new PRFlujosTramites();
                            $nuevoFlujo->IdTramite = $tramite->IdTramite;
                            $nuevoFlujo->IdProceso = $flujoPendiente->IdProceso;
                            $nuevoFlujo->IdActividad = trim($idActividadSiguiente);
                            $nuevoFlujo->FechaHoraRecepcion = $fecha;
                            $nuevoFlujo->FechaHoraDespacho = null;
                            $nuevoFlujo->CodigoEstado = 'P';
                            $nuevoFlujo->CodigoUsuario = $tramite->CodigoUsuario;
                            $nuevoFlujo->save(false);
                        }
                        // 4. Marcar el flujo actual como despachado
                        $flujoPendiente->CodigoEstado = 'D';
                        $flujoPendiente->FechaHoraDespacho = $fecha;
                        $flujoPendiente->save(false);
                    }
                }
                return $this->redirect(['index', 'IdTramite' => $model->IdTramite]);
            }else{
                Yii::error([
                    'model' => 'SolicitudesPapeletasSalida',
                    'attributes' => $model->attributes,
                    'errors' => $model->getErrors(),
                ], 'app');
                Yii::$app->session->setFlash('error', 'Error al guardar la solicitud.');
                // Redirigir al formulario vacío para evitar doble historial
                return $this->redirect(['create']);
            }
        }
        //obtener el nombre de la unidad
        $unidad = $funcionario->Unidad;
        $NombreCompleto = $funcionario->NombreCompleto;

        // --- INICIO: Cálculo de horas y permisos usados en el mes actual ---
        $idPersona = trim($usuarioSimulado['IdPersona']);
        $mesActual = date('m');
        $anioActual = date('Y');
        // Horas acumuladas de salida particular
        $horasAcumuladas = (float)\common\models\PapeletasSalida::find()
            ->where([
                'IdPersona' => $idPersona,
                'TipoSalida' => 'SP',
                'CodigoEstado' => 'V',
            ])
            ->andWhere(['MONTH(FechaSalida)' => $mesActual])
            ->andWhere(['YEAR(FechaSalida)' => $anioActual])
            ->sum('ContadorHrs');
        // Formatear a 'H horas M minutos'
        $horas = floor($horasAcumuladas);
        $minutos = round(($horasAcumuladas - $horas) * 60);
        if ($horasAcumuladas > 0) {
            $horasAcumuladasTexto = ($horas > 0 ? $horas . ' hora' . ($horas > 1 ? 's' : '') : '') .
                ($horas > 0 && $minutos > 0 ? ' ' : '') .
                ($minutos > 0 ? $minutos . ' minuto' . ($minutos > 1 ? 's' : '') : '');
        } else {
            $horasAcumuladasTexto = '0 horas';
        }
        // ¿Ya tiene SR este mes?
        $tieneSR = \common\models\PapeletasSalida::find()
            ->where([
                'IdPersona' => $idPersona,
                'TipoSalida' => 'SP',
                'SalidaParticular' => 'SR',
                'CodigoEstado' => 'V',
            ])
            ->andWhere(['MONTH(FechaSalida)' => $mesActual])
            ->andWhere(['YEAR(FechaSalida)' => $anioActual])
            ->count();
        // ¿Ya tiene PI este mes?
        $tienePI = \common\models\PapeletasSalida::find()
            ->where([
                'IdPersona' => $idPersona,
                'TipoSalida' => 'SP',
                'SalidaParticular' => 'PI',
                'CodigoEstado' => 'V',
            ])
            ->andWhere(['MONTH(FechaSalida)' => $mesActual])
            ->andWhere(['YEAR(FechaSalida)' => $anioActual])
            ->count();
        // --- FIN cálculo ---
        // Cantidad de papeletas de salida particular este mes
        $cantidadParticulares = (int)\common\models\PapeletasSalida::find()
            ->where([
                'IdPersona' => $idPersona,
                'TipoSalida' => 'SP',
                'CodigoEstado' => 'V',
            ])
            ->andWhere(['MONTH(FechaSalida)' => $mesActual])
            ->andWhere(['YEAR(FechaSalida)' => $anioActual])
            ->count();

        return $this->render('create', [
            'model' => $model,
            'unidad' => $unidad,
            'NombreCompleto' => $NombreCompleto,
            'datosTurnos' => $datosTurnos, // Pasar a la vista
            'horasAcumuladas' => $horasAcumuladas,
            'horasAcumuladasTexto' => $horasAcumuladasTexto,
            'tieneSR' => $tieneSR,
            'tienePI' => $tienePI,
            'cantidadParticulares' => $cantidadParticulares,
        ]);
    }

    /**
     * Updates an existing SolicitudesPapeletasSalida model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $IdTramite Id Tramite
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($IdTramite)
    {
        $usuarioSimulado = Yii::$app->session->get('usuarioSimulado');
        $funcionario = VFuncionarios::find()->select('NombreCompleto, IdPersona,IdUnidad,Unidad')->where(['IdPersona' => $usuarioSimulado['IdPersona'], 'CodigoSectorTrabajo'=>'ADM'])->one();
        $unidad = $funcionario->Unidad;
        $NombreCompleto = $funcionario->NombreCompleto;
        $model = $this->findModel($IdTramite);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'IdTramite' => $model->IdTramite]);
        }

        return $this->render('update', [
            'model' => $model,
            'unidad' => $unidad,
            'NombreCompleto' => $NombreCompleto,
        ]);
    }

    /**
     * Deletes an existing SolicitudesPapeletasSalida model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $IdTramite Id Tramite
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($IdTramite)
    {
        $this->findModel($IdTramite)->delete();

        return $this->redirect(['index']);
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
     * Lista las papeletas de salida del funcionario autenticado y resalta la actual en ejecución
     */
    public function actionMisPapeletas()
    {
        $searchModel = new SolicitudesPapeletasSalidaSearch();
        $usuarioSimulado = Yii::$app->session->get('usuarioSimulado');
        if (!$usuarioSimulado) {
            return $this->redirect(['funcionario/default/simulacion-usuario']);
        }
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['IdPersona'=> trim($usuarioSimulado['IdPersona'])]);
        $dataProvider->query->orderBy(['IdTramite' => SORT_DESC]);

        // Obtener datos del funcionario simulado
        $funcionario = VFuncionarios::find()
            ->select(['NombreCompleto', 'IdPersona', 'Unidad'])
            ->where(['IdPersona' => trim($usuarioSimulado['IdPersona'])])
            ->one();
        $nombreCompleto = $funcionario ? $funcionario->NombreCompleto : '';
        $idPersona = $funcionario ? $funcionario->IdPersona : '';
        $unidad = $funcionario ? $funcionario->Unidad : '';

        return $this->render('mis-papeletas', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'nombreCompleto' => $nombreCompleto,
            'idPersona' => $idPersona,
            'unidad' => $unidad,
        ]);
    }

    /**
     * Muestra la papeleta como vista pública para QR
     */
    public function actionQrView($IdTramite, $token)
    {
        $model = $this->findModel($IdTramite);
        if ($model->token_qr !== $token) {
            throw new \yii\web\ForbiddenHttpException('Token inválido.');
        }
        // Obtener nombre completo y unidad
        $funcionario = VFuncionarios::find()
            ->select(['NombreCompleto', 'Unidad'])
            ->where(['IdPersona' => $model->IdPersona])
            ->one();
        $nombreCompleto = $funcionario ? $funcionario->NombreCompleto : '';
        $nombreUnidad = $funcionario ? $funcionario->Unidad : '';
        return $this->renderPartial('qr-view', [
            'model' => $model,
            'nombreCompleto' => $nombreCompleto,
            'nombreUnidad' => $nombreUnidad,
        ]);
    }

    /**
     * Descarga una imagen compuesta con QR, logo y datos
     */
    public function actionDescargarQr($IdTramite, $tipo = 'finalizacion')
    {
        $model = $this->findModel($IdTramite);
        $funcionario = VFuncionarios::find()
            ->select(['NombreCompleto', 'IdPersona'])
            ->where(['IdPersona' => $model->IdPersona])
            ->one();
        $nombreCompleto = $funcionario ? $funcionario->NombreCompleto : '';
        // --- GENERACIÓN DE DATOS PARA EL QR SEGÚN TIPO ---
        if ($tipo === 'visualizacion') {
            // Construir URL pública para visualización
            $host = Yii::$app->request->hostInfo;
            $baseUrl = Yii::$app->request->baseUrl;
            $urlQrView = $host . $baseUrl . "/funcionario/solicitudes-papeletas-salida/qr-view?IdTramite=" . $model->IdTramite . "&token=" . urlencode($model->token_qr);
            $qrData = $urlQrView;
        } else {
            // Generar JWT seguro (JWS + JWE) para el QR de finalización
            $jwtQr = JwtHelper::generarJwtSeguro([
                'IdTramite' => $model->IdTramite,
                'token_qr' => $model->token_qr,
            ]);
            $qrData = $jwtQr;
        }
        $nombreTipo = ($tipo === 'finalizacion') ? 'Finalización' : 'Visualización';
        // Mejoras: QR más grande, corrección alta, colores sólidos
        $qrSize = 800;
        $qr = \Endroid\QrCode\Builder\Builder::create()
            ->writer(new \Endroid\QrCode\Writer\PngWriter())
            ->data($qrData)
            ->encoding(new \Endroid\QrCode\Encoding\Encoding('UTF-8'))
            ->errorCorrectionLevel(\Endroid\QrCode\ErrorCorrectionLevel::Low)
            ->size($qrSize)
            ->margin(20)
            ->foregroundColor(new \Endroid\QrCode\Color\Color(0, 0, 0)) // negro puro
            ->backgroundColor(new \Endroid\QrCode\Color\Color(255, 255, 255)) // blanco puro
            ->build();
        $qrImage = imagecreatefromstring($qr->getString());
        // Cargar logo (opcional, más pequeño y centrado)
        $logoPath = Yii::getAlias('@webroot/images/logo_institucion.png');
        $logo = file_exists($logoPath) ? imagecreatefrompng($logoPath) : false;
        // Crear imagen final
        $width = $qrSize;
        $height = $qrSize + 180; // espacio para textos
        $final = imagecreatetruecolor($width, $height);
        $white = imagecolorallocate($final, 255, 255, 255);
        imagefilledrectangle($final, 0, 0, $width, $height, $white);
        // QR centrado
        $qrX = 0;
        $qrY = 70;
        imagecopyresampled($final, $qrImage, $qrX, $qrY, 0, 0, $qrSize, $qrSize, imagesx($qrImage), imagesy($qrImage));
        // Logo centrado sobre el QR (opcional, pequeño)
        if ($logo) {
            $logoW = imagesx($logo);
            $logoH = imagesy($logo);
            $logoTargetW = 450;
            $logoTargetH = 40;
            $logoX = ($width-$logoTargetW)/2;
            $logoY = 30; // margen superior
            // Fondo azul debajo del logo
            $blueRect = imagecolorallocate($final, 30, 90, 180); // azul medio
            imagefilledrectangle($final, $logoX-8, $logoY-8, $logoX+$logoTargetW+8, $logoY+$logoTargetH+8, $blueRect);
            imagecopyresampled($final, $logo, $logoX, $logoY, 0, 0, $logoTargetW, $logoTargetH, $logoW, $logoH);
        }
        // Textos
        $black = imagecolorallocate($final, 30, 30, 30);
        // Buscar fuente Arial en varias ubicaciones comunes
        $font = Yii::getAlias('@webroot/fonts/arial.ttf');
        if (!file_exists($font)) {
            $font = 'C:/Windows/Fonts/arial.ttf'; // Windows
        }
        if (!file_exists($font)) {
            $font = '/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf'; // Linux
        }
        if (!file_exists($font)) {
            throw new \yii\base\ErrorException('No se encontró la fuente TTF para generar la imagen.');
        }
        // Título centrado debajo del QR
        $y = $qrSize + 80;
        $bbox = imagettfbbox(28, 0, $font, $nombreTipo);
        $textWidth = $bbox[2] - $bbox[0];
        $centerX = ($width - $textWidth) / 2;
        imagettftext($final, 28, 0, $centerX, $y, $black, $font, $nombreTipo);
        $y += 50;
        // Datos
        $fontSize = 18;
        $label1 = 'Trámite N°:';
        $val1 = $model->IdTramite;
        $label2 = 'Funcionario:';
        $maxFuncionarioLen = 32;
        $nombreRecortado = mb_strlen($nombreCompleto) > $maxFuncionarioLen ? mb_substr($nombreCompleto, 0, $maxFuncionarioLen-3) . '...' : $nombreCompleto;
        $text1 = $label1 . ' ' . $val1;
        $text2 = $label2 . ' ' . $nombreRecortado;
        $bbox1 = imagettfbbox($fontSize, 0, $font, $text1);
        $bbox2 = imagettfbbox($fontSize, 0, $font, $text2);
        $w1 = $bbox1[2] - $bbox1[0];
        $w2 = $bbox2[2] - $bbox2[0];
        $espacio = 40;
        $totalWidth = $w1 + $w2 + $espacio;
        $startX = ($width - $totalWidth) / 2;
        imagettftext($final, $fontSize, 0, $startX, $y, $black, $font, $text1);
        imagettftext($final, $fontSize, 0, $startX + $w1 + $espacio, $y, $black, $font, $text2);
        // Salida
        header('Content-Type: image/png');
        header('Content-Disposition: attachment; filename="qr_' . $tipo . '_' . $model->IdTramite . '.png"');
        imagepng($final);
        imagedestroy($final);
        exit;
    }
    /**
     * Acción AJAX para validar reglas de salida particular (solo alerta, no bloquea)
     */
    public function actionValidarParticular($tipo = null)
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $usuarioSimulado = Yii::$app->session->get('usuarioSimulado');
        if (!$usuarioSimulado) {
            return ['mensaje' => 'No se pudo validar: usuario no autenticado.'];
        }
        $idPersona = trim($usuarioSimulado['IdPersona']);
        $mesActual = date('m');
        $anioActual = date('Y');
        $mensajes = [];
        // 1. Solo una SR o PI por mes
        if (in_array($tipo, ['SR', 'PI'])) {
            $existe = \common\models\PapeletasSalida::find()
                ->where([
                    'IdPersona' => $idPersona,
                    'TipoSalida' => 'SP',
                    'SalidaParticular' => $tipo,
                    'CodigoEstado' => 'V',
                ])
                ->andWhere(['MONTH(FechaSalida)' => $mesActual])
                ->andWhere(['YEAR(FechaSalida)' => $anioActual])
                ->exists();
            if ($existe) {
                $mensajes[] = 'Ya utilizó su solicitud de tipo "' . ($tipo == 'SR' ? 'Sin Retorno' : 'Ingreso') . '" este mes.';
            }
        }
        // 2. Máximo 3 horas al mes
        $horasUsadas = (float)\common\models\PapeletasSalida::find()
            ->where([
                'IdPersona' => $idPersona,
                'TipoSalida' => 'SP',
                'CodigoEstado' => 'V',
            ])
            ->andWhere(['MONTH(FechaSalida)' => $mesActual])
            ->andWhere(['YEAR(FechaSalida)' => $anioActual])
            ->sum('ContadorHrs');
        if ($horasUsadas >= 3) {
            $mensajes[] = 'Ya ha alcanzado el máximo de 3 horas de salida particular este mes.';
        } else if ($horasUsadas > 0) {
            $mensajes[] = 'Ha usado ' . $horasUsadas . ' de 3 horas de salida particular este mes.';
        }
        return ['mensaje' => implode(' ', $mensajes)];
    }
}
