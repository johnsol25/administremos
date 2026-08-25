<?php
use yii\helpers\Html;
?>
<div id="docs" class="table-responsive" style="overflow-x:auto;">
    <table id="" class="table table-bordered table-condensed table-striped table-hover">
        <thead>
            <tr>
                <th scope="col" class="text-center" width="1%"><label>#</label></th>
                <th scope="col" width="40%"><label>Descripción</label></th>
                <th scope="col" width="30%"><label>Nombre archivo</label></th>
                <th scope="col" class="text-center" width="1%"></th>
            </tr>
        </thead>
        <tbody>
        <?php
            $i=1;
            $path = realpath(dirname(__FILE__)).'/../../web/uploads/soportesexternos';
            $dir = opendir($path);        
            while ($current = readdir($dir)){
                if( $current != "." && $current != "..") {
                    $datos = explode('-', $current);
                    ?>
                    <tr>
                        <td><label><?=$i?></label></td>
                        <td><label><?=$datos[1]?></label></td>
                        <td><label><?=$datos[2]?></label></td>
                        <td><a class='glyphicon glyphicon-download' href="<?=Yii::$app->request->baseUrl.'/uploads/soportesexternos/'.$current?>" target="_blank"></a></td>
                    </tr>
                    <?php
                    $i++;
                }
            }
        ?>
        </tbody>
    </table>
</div>