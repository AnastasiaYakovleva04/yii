<?php

/** @var yii\web\View $this */

$this->title = 'My Yii Application';
?>
<div class="site-index">

    <div class="jumbotron text-center bg-transparent mt-5 mb-5">
        <h1 class="display-4">Congratulations!</h1>

        <p class="lead">You have successfully created your Yii-powered application.</p>

        <p><a class="btn btn-lg btn-success" href="https://www.yiiframework.com">Get started with Yii</a></p>
    </div>

    <div class="body-content">

        <div class="row">
                <?php 
                    foreach ($problems as $problem){
                        echo '
                        <div class="col-lg-3 mb-3 problem-info">
                            <h2>' . $problem->name_problem . '</h2>
                            <p>' . $problem->description_problem . '</p>
                            <img src="uploads/' . $problem->photo_after . '"width="100%" alt="image" class="first-img">
                            <img src="uploads/' . $problem->photo_before . '"width="100%" alt="image" class="second-img">
                        </div>';
                    }
                ?>
        </div>

    </div>
</div>
