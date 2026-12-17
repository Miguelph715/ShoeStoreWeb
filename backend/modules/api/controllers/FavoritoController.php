<?php

namespace backend\modules\api\controllers;

use common\models\Favorito;
use Yii;
use yii\filters\auth\HttpBearerAuth;
use yii\rest\ActiveController;
use yii\web\ForbiddenHttpException;

class FavoritoController extends ActiveController
{
    public $modelClass = 'common\models\Favorito';

    public function behaviors()
    {
        $behaviors = parent::behaviors();
        unset($behaviors['contentNegotiator']);
        $behaviors['authenticator'] = ['class' => HttpBearerAuth::class];

        return $behaviors;
    }

    public function actions()
    {
        $actions = parent::actions();
        // o create é feito à mão (o user vem do token); sem view nem update
        unset($actions['create'], $actions['view'], $actions['update']);
        $actions['index']['prepareDataProvider'] = [$this, 'prepareDataProvider'];

        return $actions;
    }

    // só os favoritos do utilizador do token
    public function prepareDataProvider()
    {
        return Favorito::find()->where(['user_id' => Yii::$app->user->id])->all();
    }

    // POST /api/favoritos (produto_id)
    public function actionCreate()
    {
        $favorito = new Favorito();
        $favorito->user_id = Yii::$app->user->id;
        $favorito->produto_id = (int) Yii::$app->request->post('produto_id');
        $favorito->created_at = time();
        if ($favorito->save()) {
            Yii::$app->response->setStatusCode(201);
        }

        // com erros, o Yii responde 422 com a lista de erros
        return $favorito;
    }

    // o delete só deixa apagar favoritos do próprio utilizador
    public function checkAccess($action, $model = null, $params = [])
    {
        if ($model !== null && (int) $model->user_id !== (int) Yii::$app->user->id) {
            throw new ForbiddenHttpException('Este favorito não é teu.');
        }
    }
}