<?php

namespace common\helpers;

use Jose\Component\KeyManagement\JWKFactory;
use Jose\Component\Signature\JWSBuilder;
use Jose\Component\Signature\Algorithm\RS256;
use Jose\Component\Core\AlgorithmManager;
use Jose\Component\Signature\Serializer\CompactSerializer as JwsCompactSerializer;

class JwtHelper
{
    /**
     * Genera un JWT firmado (JWS) para los datos de la papeleta
     * @param array $datosPapeleta
     * @return string JWT firmado listo para usar en QR
     */
    public static function generarJwtSeguro(array $datosPapeleta): string
    {
        // Cargar llave privada
        $privateKey = JWKFactory::createFromKeyFile(
            \Yii::getAlias('C:/xampp/htdocs/papeletas/PapeletasSalida/certs/private.pem'),
            null,
            [
                'use' => 'sig',
                'alg' => 'RS256',
            ]
        );
        // 1. Crear el JWS (firma)
        $jwsBuilder = new JWSBuilder(
            new AlgorithmManager([new RS256()])
        );
        $payload = json_encode($datosPapeleta);
        $jws = $jwsBuilder->create()
            ->withPayload($payload)
            ->addSignature($privateKey, [
                'alg' => 'RS256',
                'typ' => 'JWT',
            ])
            ->build();
        $jwsCompact = (new JwsCompactSerializer())->serialize($jws, 0);
        return $jwsCompact;
    }
}
