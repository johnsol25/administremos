<?php

namespace app\models;
use Yii;
use yii\db\ActiveRecord;

class Elemento_menu extends ActiveRecord{
    
    public static function getDb()
    {
        return Yii::$app->db;
    }
    
    public static function tableName()
    {
        return 'elemento_menu';
    }
}