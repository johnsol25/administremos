<?php

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/db.php';

$config = [
    'id' => 'basic',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'language' => 'es',
    'components' => [
        'request' => [
            // !!! insert a secret key in the following (if it is empty) - this is required by cookie validation
            'cookieValidationKey' => 'S1gM4N5452O1&.+',
            'csrfParam' => '_backendCSRF',
            'enableCsrfValidation' => false,
        ],
        'cache' => [
            // 'class' => 'yii\caching\FileCache',

			'class' => 'yii\caching\ApcCache',
			'keyPrefix' => 'admon_',
			'useApcu' => true,
        ],
        'user' => [
            'identityClass' => 'app\models\User',
            'enableSession' => true,
            'autoRenewCookie' => true,
            'enableAutoLogin'=>false,
            // 'authTimeout' => 30,
        ],
        'session' => [
            'class' => 'yii\web\Session',
            'timeout' => 3600*4, //session expire
        ],

        'assetManager' => [
            'bundles' => [
                'dosamigos\google\maps\MapAsset' => [
                    'options' => [
                        // 'key' => 'AIzaSyAcGfRnDB6_-YfjRt8MqGyFl4pheU7n7mY', //Produccion
                        'key' => 'AIzaSyCd4950lb8JTL6OUaZu87nJILGgr-lr-II', //Desarrollo
                        // 'libraries' => 'places',
                        'language' => 'es',
                        'version' => '3.1.18'
                        // 'sensor'=> 'false'
                    ]
                ]
            ]
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
			// 'previousExceptionView' => '@app/views/site/error.php',
			// 'errorView' => '@app/views/site/error.php',
			// 'exceptionView' => '@app/views/site/error.php',
			'maxSourceLines' => 0,
			'maxTraceSourceLines' => 0,
			'traceLine' => '{html}',
        ],
        'mailer' => [
            'class' => 'yii\swiftmailer\Mailer',
            // send all mails to a file by default. You have to set
            // 'useFileTransport' to false and configure a transport
            // for the mailer to send real emails.
            'useFileTransport' => false,
			'transport' => [
				'class' => 'Swift_SmtpTransport',
				'host' => $params['correo_envio_cron']['Servidor'],  // ej. smtp.mandrillapp.com o smtp.gmail.com
				'username' => $params['correo_envio_cron']['Usuario'],
				'password' => $params['correo_envio_cron']['Password'],
				'port' => $params['correo_envio_cron']['Puerto'], // El puerto 25 es un puerto común también
				'encryption' => 'ssl', // Es usado también a menudo, revise la configuración del servidor
			],
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'db' => $db,
        /*
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
            ],
        ],
        */
    ],

    'modules' => [
        'gridview' =>  [
            'class' => '\kartik\grid\Module',
        ],
    ],
    'modules' => [
       'gridview' =>  [
            'class' => '\kartik\grid\Module',
            // your other grid module settings
        ],
       'gridviewKrajee' =>  [
            'class' => '\kartik\grid\Module',
            // your other grid module settings
        ]
    ],
    'params' => $params,
	'container' => [
	   'definitions' => [
		   'yii\widgets\LinkPager' => [
			   'firstPageLabel' => 'PRIMERA',
			   'lastPageLabel'  => 'ÚLTIMA'
		   ]
	   ]
    ],
];

if (YII_ENV_DEV) {
    // configuration adjustments for 'dev' environment
    // $config['bootstrap'][] = 'debug';
    // $config['modules']['debug'] = ['class' => 'yii\debug\Module',
    //     // uncomment the following to add your IP if you are not connecting from localhost.
    //     //'allowedIPs' => ['127.0.0.1', '::1'],
    // ];

    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = [
        'class' => 'yii\gii\Module',
        // uncomment the following to add your IP if you are not connecting from localhost.
        'allowedIPs' => ['127.0.0.1', '::1'],
    ];
}

return $config;
