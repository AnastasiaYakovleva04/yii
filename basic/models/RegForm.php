<?php

namespace app\models;

use Yii;

class RegForm extends User{

    public $passwordConfirm;
    public $agree;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'user';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['fio_user', 'login_user', 'email_user', 'password_user', 'passwordConfirm', 'agree'],
                'required', 'message' => 'Поле обязательно для заполнения'],
            ['fio_user', 'match', 'pattern' => '/^[А-Яа-я\s\-]{5,}$/u', 'message' => 'Только кириллица, пробелы и дефис'],
            ['login_user', 'match', 'pattern' => '/^[a-zA-z0-9]{1,}$/u', 'message' => 'Только латиница и цифры'],
            ['login_user', 'unique', 'message' => 'Такой логин уже используется'],
            ['email_user', 'email', 'message' => 'Некорректный Email'],
            ['passwordConfirm', 'compare', 'compareAttribute' => 'password_user', 'message' => 'Пароли не совпаают'],
            ['agree', 'boolean'],
            ['agree', 'compare', 'compareValue' => true, 'message' => 'Необходимо согласие']
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_user' => 'Id User',
            'fio_user' => 'ФИО',
            'login_user' => 'Логин',
            'email_user' => 'Email',
            'password_user' => 'Пароль',
            'admin_user' => 'Admin User',
            'passwordConfirm' => 'Подтвердите пароль',
            'agree' => 'Даю согласие на обработку персональных данных'
        ];
    }

}
