<?php

namespace backend\modules\api\controllers;

use common\models\Produto;
use Yii;
use yii\rest\ActiveController;
use yii\filters\auth\HttpBearerAuth;
use yii\rest\Controller;
use yii\web\NotFoundHttpException;
use common\models\Qrcode;

class ProdutoController extends ActiveController
{
    public $modelClass = 'common\models\Produto';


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

    public function actions()
    {
        $actions = parent::actions();

        // customize the data provider preparation with the "prepareDataProvider()" method
        $actions['index']['prepareDataProvider'] = [$this, 'prepareDataProvider'];

        return $actions;
    }

    public function prepareDataProvider()
    {
        return Produto::find()->with('marca')->all();
    }

}
