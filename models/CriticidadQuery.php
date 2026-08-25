<?php

namespace app\models;

/**
 * This is the ActiveQuery class for [[Criticidad]].
 *
 * @see Criticidad
 */
class CriticidadQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     * @return Criticidad[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return Criticidad|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
