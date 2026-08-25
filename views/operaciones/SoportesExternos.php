<?php
use yii\helpers\Html;
?>
<div id="docs" class="table-responsive" style="overflow-x:auto;">
    <table id="" class="table table-bordered table-condensed table-striped table-hover">
        <thead>
            <tr>
                <th scope="col" class="text-center" width="1%">#</th>
                <th scope="col">Descripción</th>
                <th scope="col" width="30%">Nombre archivo</th>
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
                        <td><?=$i?></td>
                        <td><?=$datos[1]?></td>
                        <td><?=$datos[2]?></td>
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