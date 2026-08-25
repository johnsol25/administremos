<?php

/* @var $this yii\web\View */
/* @var $name string */
/* @var $message string */
/* @var $exception Exception */

use yii\helpers\Html;
$this->title = $name;
?>
<style type="text/css">
    .wrapper {    
        margin-top: 50px;
        margin-bottom: 20px;
        min-height: 650px;
    }

</style>
<div class="wrapper">
    <hr class="colorgraph">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-heading"><h1><?= Html::encode($this->title) ?></h1></div>
            <div class="panel-body">
                <div class="alert alert-danger">
                    <?= nl2br(Html::encode($message)) ?>
                </div>
				<h1><span class="glyphicon glyphicon-search" aria-hidden="true"></span>Error al cargar la aplicación</h1>				
                <p>
                    The above error occurred while the Web server was processing your request.
                </p>
                <p>
                    Please contact us if you think this is a server error. Thank you.
                </p>
            </div>
        </div>
    </div>
</div>