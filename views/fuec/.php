<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\models\FuecSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Fuecs';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="fuec-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a('Create Fuec', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id_fuec',
            'codigo',
            'id_empresa',
            'id_contrato',
            'id_activo',
            //'id_responsable',
            //'usuario_id',
            //'fecha_creacion',
            //'activate',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>
</div>
