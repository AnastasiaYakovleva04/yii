<?php

use app\models\Problem;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\ProblemSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Problems';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="problem-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Problem', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            //['class' => 'yii\grid\SerialColumn'],

            //'id_problem',
            'name_problem',
            'description_problem:ntext',
            'timestamp_problem',
            //'id_user',
            'id_category',
            'status_problem',
            //'photo_before',
            //'photo_after',
            [
                'attribute' => 'id_category',
                'value' => 'category.name_category'
            ],
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Problem $model, $key, $index, $column) 
                {
                    return Url::toRoute([$action, 'id_problem' => $model->id_problem]);
                }
            ],
        ],
    ]); ?>
</div>
