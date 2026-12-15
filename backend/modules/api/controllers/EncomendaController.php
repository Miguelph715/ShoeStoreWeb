<?php

namespace backend\modules\api\controllers;

use Yii;
use yii\rest\ActiveController;
use yii\filters\auth\HttpBearerAuth;
use yii\rest\Controller;
use yii\web\NotFoundHttpException;
use common\models\Qrcode;

class EncomendaController extends ActiveController
{
    public $modelClass = 'common\models\Encomenda';


    /**
     * Força a resposta em JSON e configura autenticação
     */
    public function behaviors()
    {
        $behaviors = parent::behaviors();
        unset($behaviors['contentNegotiator']);
        /*
        $behaviors['authenticator'] = [
            'class' => \yii\filters\auth\HttpBearerAuth::class,
            // Ações que NÃO precisam de token
            'except' => ['login', 'signup'],
        ];
        */
        return $behaviors;
    }

}
