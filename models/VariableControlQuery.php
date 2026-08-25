<?php

namespace app\models;

/**
 * This is the ActiveQuery class for [[VariableControl]].
 *
 * @see VariableControl
 */
class VariableControlQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * @inheritdoc
     * @return VariableControl[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * @inheritdoc
     * @return VariableControl|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
