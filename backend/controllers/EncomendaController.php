<?php

declare(strict_types=1);

namespace backend\controllers;

use backend\models\EncomendaSearch;
use common\components\Encomendas;
use common\models\Encomenda;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * Encomendas no back-office: listar, ver e mudar o estado.
 * As encomendas nao se criam nem se apagam aqui: vem do front-office e ficam para o historico.
 */
class EncomendaController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'access' => [
                    'class' => AccessControl::class,
                    'rules' => [
                        ['allow' => true, 'actions' => ['index', 'view'], 'roles' => ['verEncomendas']],
                        //cancelar ou avancar: verificado no actionEstado
                        ['allow' => true, 'actions' => ['estado'], 'roles' => ['alterarEstadoEncomenda', 'cancelarEncomenda']],
                    ],
                ],
                'verbs' => [
                    'class' => VerbFilter::class,
                    'actions' => ['estado' => ['POST']],
                ],
            ]
        );
    }

    public function actionIndex()
    {
        $searchModel = new EncomendaSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', ['searchModel' => $searchModel, 'dataProvider' => $dataProvider]);
    }

    public function actionView(int $id)
    {
        return $this->render('view', ['model' => $this->findModel($id)]);
    }

    /**
     * Muda o estado (Pendente, Confirmada, Enviada, Entregue ou Cancelada), respeitando o fluxo.
     */
    public function actionEstado(int $id)
    {
        $encomenda = $this->findModel($id);
        $novo = (string) $this->request->post('estado');
        if (!Yii::$app->user->can($novo === 'Cancelada' ? 'cancelarEncomenda' : 'alterarEstadoEncomenda')) {
            throw new ForbiddenHttpException('Não tens permissão para esta mudança de estado.');
        }
        $erro = Encomendas::mudarEstado($encomenda, $novo);

        if ($erro !== null) {
            Yii::$app->session->setFlash('error', $erro);
        } else {
            Yii::$app->session->setFlash('success', 'Encomenda #' . $id . ' passou a "' . $encomenda->estado . '".');
        }

        return $this->redirect(['view', 'id' => $id]);
    }

    /**
     * @throws NotFoundHttpException se a encomenda nao existir
     */
    protected function findModel(int $id)
    {
        $encomenda = Encomenda::find()->with(['user', 'metodoPagamento', 'linhaEncomendas.produto', 'linhaEncomendas.tamanho', 'linhaEncomendas.cor'])->where(['id' => $id])->one();
        if ($encomenda === null) {
            throw new NotFoundHttpException('A encomenda não existe.');
        }

        return $encomenda;
    }
}
