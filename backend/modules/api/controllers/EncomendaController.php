<?php

namespace backend\modules\api\controllers;

use common\models\Encomenda;
use Yii;
use yii\filters\auth\HttpBearerAuth;
use yii\rest\ActiveController;
use yii\web\ForbiddenHttpException;

class EncomendaController extends ActiveController
{
    public $modelClass = 'common\models\Encomenda';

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
        // as encomendas criam-se pelo carrinho (POST carrinho/finalizar)
        unset($actions['create'], $actions['update'], $actions['delete']);
        $actions['index']['prepareDataProvider'] = [$this, 'prepareDataProvider'];

        return $actions;
    }

    // só as encomendas do utilizador do token, com as linhas
    public function prepareDataProvider()
    {
        $encomendas = Encomenda::find()
            ->with(['linhaEncomendas.produto', 'linhaEncomendas.tamanho'])
            ->where(['user_id' => Yii::$app->user->id])
            ->orderBy(['id' => SORT_DESC])
            ->all();

        $lista = [];
        foreach ($encomendas as $e) {
            $item = $e->toArray();
            $item['linhas'] = [];
            foreach ($e->linhaEncomendas as $l) {
                $item['linhas'][] = [
                    'produto' => $l->produto->nome,
                    'tamanho' => (int) $l->tamanho->numero,
                    'quantidade' => (int) $l->quantidade,
                    'preco_unitario' => (float) $l->preco_unitario,
                ];
            }
            $lista[] = $item;
        }

        return $lista;
    }

    // o view só deixa ver encomendas do próprio utilizador
    public function checkAccess($action, $model = null, $params = [])
    {
        if ($model !== null && (int) $model->user_id !== (int) Yii::$app->user->id) {
            throw new ForbiddenHttpException('Esta encomenda não é tua.');
        }
    }
}