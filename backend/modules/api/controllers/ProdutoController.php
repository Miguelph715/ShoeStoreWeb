<?php

namespace backend\modules\api\controllers;

use common\models\Produto;
use frontend\components\Loja;
use yii\filters\auth\HttpBearerAuth;
use yii\rest\ActiveController;

class ProdutoController extends ActiveController
{
    public $modelClass = 'common\models\Produto';

    public function behaviors()
    {
        $behaviors = parent::behaviors();
        unset($behaviors['contentNegotiator']);
        // ver produtos é público; o resto exige token
        $behaviors['authenticator'] = [
            'class' => HttpBearerAuth::class,
            'except' => ['index', 'view', 'options'],
        ];

        return $behaviors;
    }

    public function actions()
    {
        $actions = parent::actions();
        // criar, editar e apagar produtos faz-se no backoffice
        unset($actions['create'], $actions['update'], $actions['delete']);
        $actions['index']['prepareDataProvider'] = [$this, 'prepareDataProvider'];

        return $actions;
    }

    /**
     * Produtos ativos com os campos que a app usa: marca, cor, stock e tamanhos.
     */
    public function prepareDataProvider()
    {
        $produtos = Produto::find()
            ->with(['marca', 'cors', 'produtoTamanhos.tamanho'])
            ->where(['ativo' => 1])
            ->all();

        $lista = [];
        foreach ($produtos as $p) {
            $item = $p->toArray();
            // o preço que o cliente paga (promocional, se existir)
            $item['preco'] = Loja::precoAtual($p);
            $item['marca'] = $p->marca ? $p->marca->nome : '';
            // a app mostra uma cor por produto: a primeira
            $item['cor'] = $p->cors ? $p->cors[0]->nome : '';
            $item['stock'] = 0;
            $item['tamanhos'] = [];
            foreach ($p->produtoTamanhos as $pt) {
                if ((int) $pt->stock > 0) {
                    $item['stock'] += (int) $pt->stock;
                    $item['tamanhos'][] = (float) $pt->tamanho->numero;
                }
            }
            sort($item['tamanhos']);
            $lista[] = $item;
        }

        return $lista;
    }
}