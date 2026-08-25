<?php

namespace app\models;

/**
 * This is the ActiveQuery class for [[TipoActivo]].
 *
 * @see TipoActivo
 */
class TipoActivoQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     * @return TipoActivo[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return TipoActivo|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
