<?php

namespace backend\modules\api\controllers;

use common\models\Perfil;
use common\models\User;
use frontend\models\SignupForm;
use Yii;
use yii\filters\auth\HttpBearerAuth;
use yii\rest\ActiveController;
use yii\web\UnauthorizedHttpException;

class UserController extends ActiveController
{
    public $modelClass = 'common\models\User';

    public function behaviors()
    {
        $behaviors = parent::behaviors();
        unset($behaviors['contentNegotiator']);
        // só o login e o registo são públicos
        $behaviors['authenticator'] = [
            'class' => HttpBearerAuth::class,
            'except' => ['login', 'signup', 'options'],
        ];

        return $behaviors;
    }

    public function actions()
    {
        // sem as ações automáticas: o /users deixa de mostrar os dados de toda a gente
        $actions = parent::actions();
        unset($actions['index'], $actions['view'], $actions['create'], $actions['update'], $actions['delete']);

        return $actions;
    }

    /**
     * Registo. POST /api/users/signup (nome, username, email, password).
     * Reaproveita o SignupForm do site: cria o user, o perfil e o role cliente.
     */
    public function actionSignup()
    {
        $post = Yii::$app->request->post();
        $form = new SignupForm();
        $form->load($post, '');
        $user = $form->signup();

        if ($user === null) {
            // devolve os erros por campo (a app mostra o primeiro)
            return $form->hasErrors() ? $form->errors : ['username' => ['Não foi possível registar.']];
        }

        // o nome completo vai para o perfil
        $nome = trim((string) ($post['nome'] ?? ''));
        $perfil = Perfil::findOne(['user_id' => $user->id]);
        if ($nome !== '' && $perfil !== null) {
            $perfil->nome = $nome;
            $perfil->save();
        }

        return ['message' => 'Utilizador registado com sucesso!'];
    }

    /**
     * Login. POST /api/users/login (username ou email, password).
     */
    public function actionLogin()
    {
        $username = (string) Yii::$app->request->post('username');
        $password = (string) Yii::$app->request->post('password');

        // procura pelo username e, se não encontrar, pelo email
        $user = User::findByUsername($username);
        if (!$user) {
            $user = User::findOne(['email' => $username, 'status' => User::STATUS_ACTIVE]);
        }

        if ($user && $user->validatePassword($password)) {
            return [
                'token' => $user->auth_key,
                'username' => $user->username,
                'id' => $user->id,
                'email' => $user->email,
                'message' => 'Login efetuado com sucesso!',
            ];
        }

        throw new UnauthorizedHttpException('Utilizador ou palavra-passe incorretos.');
    }

    /**
     * Dados do utilizador do token. GET /api/users/me
     */
    public function actionMe()
    {
        $user = Yii::$app->user->identity;

        return ['id' => $user->id, 'username' => $user->username, 'email' => $user->email];
    }
}