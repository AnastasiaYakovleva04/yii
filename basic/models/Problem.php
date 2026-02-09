<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "problem".
 *
 * @property int $id_problem
 * @property string $name_problem
 * @property string $description_problem
 * @property string $timestamp_problem
 * @property int $id_user
 * @property int $id_category
 * @property string $status_problem
 * @property string|null $photo_before
 * @property string|null $photo_after
 *
 * @property Category $category
 * @property User $user
 */
class Problem extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'problem';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['photo_before', 'photo_after'], 'default', 'value' => null],
            [['status_problem'], 'default', 'value' => 'Новая'],
            [['name_problem', 'description_problem', 'id_user', 'id_category'], 'required'],
            [['timestamp_problem'], 'safe'],
            [['id_user', 'id_category'], 'integer'],
            [['status_problem'], 'string'],
            [['name_problem', 'description_problem', 'photo_before', 'photo_after'], 'string', 'max' => 255],
            [['id_category'], 'exist', 'skipOnError' => true, 'targetClass' => Category::class, 'targetAttribute' => ['id_category' => 'id_category']],
            [['id_user'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['id_user' => 'id_user']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_problem' => 'Id Problem',
            'name_problem' => 'Название',
            'description_problem' => 'Описание',
            'timestamp_problem' => 'Временная метка',
            'id_user' => 'Id User',
            'id_category' => 'Категория',
            'status_problem' => 'Статус',
            'photo_before' => 'Photo Before',
            'photo_after' => 'Photo After',
        ];
    }

    /**
     * Gets query for [[Category]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCategory()
    {
        return $this->hasOne(Category::class, ['id_category' => 'id_category']);
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id_user' => 'id_user']);
    }

}
