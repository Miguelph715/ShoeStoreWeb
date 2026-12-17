<?php

namespace backend\modules\api\controllers;

use common\models\Perfil;
use Yii;
use yii\filters\auth\HttpBearerAuth;
use yii\rest\Controller;

/**
 * Dados pessoais do utilizador do token.
 */
class PerfilController extends Controller
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['authenticator'] = ['class' => HttpBearerAuth::class];

        return $behaviors;
    }

    // GET /api/perfil
    public function actionVer()
    {
        return $this->dados($this->perfil());
    }

    // POST /api/perfil (nome, telefone, morada, codigo_postal, cidade, nif)
    public function actionGuardar()
    {
        $perfil = $this->perfil();
        $post = Yii::$app->request->post();
        // só estes campos se alteram (o user_id e o user_type não)
        foreach (['nome', 'telefone', 'morada', 'codigo_postal', 'cidade', 'nif'] as $campo) {
            if (isset($post[$campo])) {
                $perfil->$campo = trim((string) $post[$campo]) === '' && $campo !== 'nome' ? null : trim((string) $post[$campo]);
            }
        }
        if (!$perfil->save()) {
            // com erros, o Yii responde 422 com a lista de erros
            return $perfil;
        }

        return ['message' => 'Dados guardados'];
    }

    // o perfil do utilizador; se não existir (contas antigas) cria-o
    private function perfil()
    {
        $user = Yii::$app->user->identity;
        $perfil = Perfil::findOne(['user_id' => $user->id]);
        if ($perfil === null) {
            $perfil = new Perfil();
            $perfil->user_id = $user->id;
            $perfil->nome = $user->username;
            $perfil->user_type = Perfil::TYPE_CLIENTE;
            $perfil->save();
        }

        return $perfil;
    }

    private function dados($perfil)
    {
        return [
            'nome' => $perfil->nome,
            'email' => Yii::$app->user->identity->email,
            'telefone' => $perfil->telefone,
            'morada' => $perfil->morada,
            'codigo_postal' => $perfil->codigo_postal,
            'cidade' => $perfil->cidade,
            'nif' => $perfil->nif,
        ];
    }
}