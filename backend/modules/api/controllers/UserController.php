<?php

namespace backend\modules\api\controllers;

use Yii;
use yii\rest\ActiveController;
use yii\filters\auth\HttpBearerAuth;
use yii\rest\Controller;
use yii\web\NotFoundHttpException;
use common\models\Qrcode;

class UserController extends ActiveController
{
    public $modelClass = 'common\models\User';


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

    /**
     * Ação de Registo (Signup)
     * Metodo: POST
     * Rota: /api/users/signup
     */
    public function actionSignup()
    {
        $request = Yii::$app->request;
        $user = new \common\models\User();


        $user->username = $request->post('username');
        $user->email = $request->post('email');
        $user->status = \common\models\User::STATUS_ACTIVE;

        // Nota: O metodo setPassword já existe no modelo User padrão do Yii2
        $password = $request->post('password');
        $user->setPassword($password);
        $user->generateAuthKey();

        if ($user->save()) {
            return [
                'message' => 'Utilizador registado com sucesso!',
                'user' => $user,
            ];
        }

        return $user->errors;
    }

    /**
     * Ação de Login
     * Metodo: POST
     * Rota: /api/users/login
     */
    public function actionLogin()
    {
        $username = Yii::$app->request->post('username');
        $password = Yii::$app->request->post('password');

        // 1. Procura o utilizador na base de dados
        $user = \common\models\User::findByUsername($username);

        // 2. Se não encontrou pelo Username, tenta encontrar pelo Email
        if (!$user) {
            $user = \common\models\User::findOne(['email' => $username]);
        }

        // 2. Verifica se o utilizador existe e se a senha está correta
        if ($user && $user->validatePassword($password)) {
            // SUCESSO: Retorna o Token (auth_key)
            // O telemóvel/frontend deve guardar este token para fazer pedidos futuros
            return [
                'token' => $user->auth_key,
                'username' => $user->username,
                'id' => $user->id,
                'email' => $user->email,
                'message' => 'Login efetuado com sucesso!',

            ];
        }

        throw new \yii\web\UnauthorizedHttpException('Utilizador ou palavra-passe incorretos.');
    }
    /**
     * Obter perfil do utilizador autenticado
     * GET /api/user/profile
     */
    public function actionProfile()
    {
        $user = Yii::$app->user->identity;

        if (!$user) {
            throw new \yii\web\UnauthorizedHttpException('Utilizador não autenticado.');
        }

        return [
            'id' => $user->id,
            'username' => $user->username,
            'email' => $user->email,
            'status' => $user->status,
            'created_at' => $user->created_at,
        ];
    }

    /**
     * Atualizar perfil do utilizador
     * POST /api/user/update
     */
    public function actionUpdate()
    {
        $user = Yii::$app->user->identity;

        if (!$user) {
            throw new \yii\web\UnauthorizedHttpException('Utilizador não autenticado.');
        }

        $request = Yii::$app->request;

        // Apenas email pode ser atualizado (username é único e não deve mudar)
        $newEmail = $request->post('email');

        if ($newEmail && $newEmail !== $user->email) {
            $user->email = $newEmail;

            if ($user->save()) {
                return [
                    'message' => 'Perfil atualizado com sucesso!',
                    'user' => [
                        'id' => $user->id,
                        'username' => $user->username,
                        'email' => $user->email,
                    ],
                ];
            }

            return [
                'message' => 'Erro ao atualizar perfil',
                'errors' => $user->errors,
            ];
        }

        return [
            'message' => 'Nenhuma alteração feita',
            'user' => [
                'id' => $user->id,
                'username' => $user->username,
                'email' => $user->email,
            ],
        ];
    }

    /**
     * Alterar password
     * POST /api/user/change-password
     */
    public function actionChangePassword()
    {
        $user = Yii::$app->user->identity;

        if (!$user) {
            throw new \yii\web\UnauthorizedHttpException('Utilizador não autenticado.');
        }

        $request = Yii::$app->request;
        $currentPassword = $request->post('current_password');
        $newPassword = $request->post('new_password');

        // Verificar se a password atual está correta
        if (!$user->validatePassword($currentPassword)) {
            throw new \yii\web\BadRequestHttpException('Password atual incorreta.');
        }

        // Definir nova password
        $user->setPassword($newPassword);
        $user->generateAuthKey(); // Gerar novo token

        if ($user->save()) {
            return [
                'message' => 'Password alterada com sucesso!',
                'token' => $user->auth_key, // Novo token
            ];
        }

        return [
            'message' => 'Erro ao alterar password',
            'errors' => $user->errors,
        ];
    }
    public function actionTickets($id)
    {
        // Verificar se o utilizador está a pedir os seus próprios bilhetes
        if ($id != Yii::$app->user->id) {
            throw new \yii\web\ForbiddenHttpException('Não autorizado');
        }

        // Obter todos os QR codes do utilizador através das invoices
        $qrcodes = Qrcode::find()
            ->joinWith([
                'idfkInvoicelinesInvoices' => function($query) use ($id) {
                    $query->where(['idfk_user_id' => $id]);
                },
                'idfkProducts',
                'idfkProductsEvents'
            ])
            ->orderBy(['id' => SORT_DESC])
            ->all();

        // Formatar resposta
        $result = [];
        foreach ($qrcodes as $qr) {
            $result[] = [
                'id' => $qr->id,
                'qr_text' => $qr->qr_text,
                'qr_url' => $qr->qr_url,
                'idfk_products_id' => $qr->idfk_products_id,
                'idfk_products_events_id' => $qr->idfk_products_events_id,
                'event' => [
                    'id' => $qr->idfkProductsEvents->id ?? null,
                    'name' => $qr->idfkProductsEvents->name ?? 'Evento',
                    'beginning' => $qr->idfkProductsEvents->beginning ?? '',
                    'location' => $qr->idfkProductsEvents->location ?? '',
                    'image_url' => $qr->idfkProductsEvents->image_url ?? '',
                ],
                'product' => [
                    'id' => $qr->idfkProducts->id ?? null,
                    'description' => $qr->idfkProducts->description ?? 'Bilhete',
                ],
            ];
        }
        return $result;
    }


    public function actionMe()
    {
        // Devolve o utilizador autenticado pelo Token atual
        return Yii::$app->user->identity;
    }
}
