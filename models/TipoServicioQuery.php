<?php

namespace app\models;

/**
 * This is the ActiveQuery class for [[TipoServicio]].
 *
 * @see TipoServicio
 */
class TipoServicioQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     * @return TipoServicio[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return TipoServicio|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
