<?php

/* @var $this yii\web\View */

use yii\helpers\Html;
use yii\helpers\Url;
// echo "<pre>";print_r(Yii::$app->user->identity);die;
// echo "<pre>";print_r(Yii::$app->session);die;
// echo "<pre>";print_r(Yii::$app->user->identity->id_perfil);
// echo "<pre>";print_r(Yii::$app->user->identity->id_cargo);die;
if(!isset(Yii::$app->user->identity->menu)){
	Yii::error("Se presento un error al crear el menu del cliente ".Yii::$app->user->identity->empresa." usuario ".Yii::$app->user->identity->id_usuario." Error generado en la vista menu principal");
	Yii::$app->response->redirect(Url::to(['site/logout'], true));
}

// echo "<pre>";print_r(Yii::$app->user->identity->menu);die;
$this->title = 'Menu principal';
$this->params['breadcrumbs'][] = $this->title;
$url = Yii::$app->request->baseUrl.'/index.php?r=indicadoresgestion/indicadoresgeneralesweb&id=460';
header("Location: $url");
die();
