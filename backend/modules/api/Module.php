<?php

namespace backend\modules\api;

use Yii;

/**
 * api module definition class
 */
class Module extends \yii\base\Module
{
    /**
     * {@inheritdoc}
     */
    public $controllerNamespace = 'backend\modules\api\controllers';

    /**
     * {@inheritdoc}
     */
    public function init()
    {
        parent::init();

        // 1. Forçar que a resposta seja SEMPRE em JSON
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        // 2. Desligar sessões
        Yii::$app->user->enableSession = false;

        // 3. A LINHA MÁGICA QUE FALTA:
        // Impede o Yii de redirecionar para a página de Login (HTML) em caso de erro.
        Yii::$app->user->loginUrl = null;
    }
}