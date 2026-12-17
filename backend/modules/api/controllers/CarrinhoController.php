<?php

namespace backend\modules\api\controllers;

use common\models\MetodoPagamento;
use common\models\ProdutoCor;
use common\models\Tamanho;
use frontend\components\Cart;
use frontend\models\EncomendaForm;
use Yii;
use yii\filters\auth\HttpBearerAuth;
use yii\rest\Controller;
use yii\web\BadRequestHttpException;

/**
 * Carrinho da app. Reaproveita o Cart e o EncomendaForm do site.
 */
class CarrinhoController extends Controller
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['authenticator'] = ['class' => HttpBearerAuth::class];

        return $behaviors;
    }

    // GET /api/carrinho
    public function actionIndex()
    {
        $itens = [];
        foreach (Cart::detalhe() as $l) {
            $itens[] = [
                'id' => $l['chave'],
                'produto_id' => $l['produto']->id,
                'nome' => $l['produto']->nome,
                'cor' => $l['cor'] ? $l['cor']->nome : '',
                'tamanho' => (int) $l['tamanho']->numero,
                'quantidade' => $l['quantidade'],
                'preco_unitario' => $l['preco'],
                'imagem' => $l['produto']->imagem,
                'problema' => $l['problema'],
            ];
        }

        return ['itens' => $itens, 'total' => Cart::total()];
    }

    // POST /api/carrinho/adicionar (produto_id, tamanho, quantidade)
    public function actionAdicionar()
    {
        $post = Yii::$app->request->post();
        $produtoId = (int) ($post['produto_id'] ?? 0);
        // a app envia o número do tamanho (ex.: 42); aqui procuro o id
        $tamanho = Tamanho::findOne(['numero' => $post['tamanho'] ?? 0]);
        // e a cor é a primeira do produto
        $cor = ProdutoCor::findOne(['produto_id' => $produtoId]);
        if ($tamanho === null || $cor === null) {
            throw new BadRequestHttpException('Escolhe um tamanho deste produto.');
        }

        $erro = Cart::adicionar($produtoId, (int) $tamanho->id, (int) $cor->cor_id, (int) ($post['quantidade'] ?? 1));
        // "Só há..." é só um aviso de ajuste; o resto é erro
        if ($erro !== null && !str_starts_with($erro, 'Só há')) {
            throw new BadRequestHttpException($erro);
        }

        return ['message' => $erro ?? 'Adicionado ao carrinho'];
    }

    // POST /api/carrinho/atualizar (item_id, quantidade)
    public function actionAtualizar()
    {
        $aviso = Cart::atualizar((string) Yii::$app->request->post('item_id'), (int) Yii::$app->request->post('quantidade'));

        return ['message' => $aviso ?? 'Carrinho atualizado'];
    }

    // POST /api/carrinho/remover (item_id)
    public function actionRemover()
    {
        Cart::remover((string) Yii::$app->request->post('item_id'));

        return ['message' => 'Removido do carrinho'];
    }

    // POST /api/carrinho/finalizar (morada_envio)
    public function actionFinalizar()
    {
        $form = new EncomendaForm();
        $form->email = (string) Yii::$app->user->identity->email;
        $form->morada_envio = trim((string) Yii::$app->request->post('morada_envio'));
        // a app ainda não escolhe o pagamento: uso o primeiro método ativo
        $metodo = MetodoPagamento::find()->where(['ativo' => 1])->orderBy('id')->one();
        $form->metodo_pagamento_id = $metodo ? $metodo->id : null;

        if (!$form->validate()) {
            $erros = $form->getFirstErrors();
            throw new BadRequestHttpException(reset($erros));
        }
        $encomenda = $form->criar((int) Yii::$app->user->id);
        if ($encomenda === null) {
            throw new BadRequestHttpException($form->erro);
        }

        return ['message' => 'Encomenda #' . $encomenda->id . ' registada', 'encomenda_id' => $encomenda->id];
    }
}