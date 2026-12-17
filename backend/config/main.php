<?php

$params = array_merge(
    require __DIR__ . '/../../common/config/params.php',
    require __DIR__ . '/../../common/config/params-local.php',
    require __DIR__ . '/params.php',
    require __DIR__ . '/params-local.php'
);

return [
    'id' => 'app-backend',
    'basePath' => dirname(__DIR__),
    'controllerNamespace' => 'backend\controllers',
    'bootstrap' => ['log'],
    'modules' => [
        'api' => [
            'class' => 'backend\modules\api\Module',
        ],
    ],
    'components' => [
        'request' => [
            'csrfParam' => '_csrf-backend',
        ],
        'user' => [
            'identityClass' => \common\models\User::class,
            'enableAutoLogin' => true,
            'identityCookie' => ['name' => '_identity-backend', 'httpOnly' => true],
        ],
        'session' => [
            // this is the name of the session cookie used for login on the backend
            'name' => 'advanced-backend',
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => \yii\log\FileTarget::class,
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],

        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'enableStrictParsing' => false,
            'rules' => [
                // --- 1. Utilizadores (Auth e Perfil) ---
                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => 'api/user',
                    'pluralize' => true,
                    'extraPatterns' => [
                        'POST signup' => 'signup',
                        'POST login'  => 'login',
                        'GET me'      => 'me', // Perfil do user
                        'POST api/signup/signup' => 'api/signup/signup',
                    ],
                ],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'api/produto', 'pluralize' => true],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'api/favorito', 'pluralize' => true],
                ['class' => 'yii\rest\UrlRule', 'controller' => 'api/encomenda', 'pluralize' => true],

                // carrinho e perfil (controladores sem CRUD: regras simples)
                'GET carrinho' => 'api/carrinho/index',
                'POST carrinho/<action:(adicionar|atualizar|remover|finalizar)>' => 'api/carrinho/<action>',
                'GET perfil' => 'api/perfil/ver',
                'POST perfil' => 'api/perfil/guardar',

                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => 'api/produto',
                    'pluralize' => true,
                    'extraPatterns' => [

                    ],
                ],

                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => ['api/ticket', 'api/product'],
                    'pluralize' => true,
                    'extraPatterns' => [
                    ]
                ],
                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => ['api/ticket', 'api/favorito'],
                    'pluralize' => true,
                    'extraPatterns' => [
                    ]
                ],
                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => ['api/ticket', 'api/encomenda'],
                    'pluralize' => true,
                    'extraPatterns' => [
                    ]
                ],
            ],
        ],

    ],
    'params' => $params,
];
