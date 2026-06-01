<?php

    use dwi\core\form\Form;

    $this->title = 'login';

?>

<div class="container mt-3">
    <h1>Login</h1>



    <div class="row mt-3">
        <div class="col-md-6">

            <?php $form = Form::begin('', "post")?>

                <?php echo $form->field($model, 'email')->emailField() ?>
                <?php echo $form->field($model, 'password')->passwordField() ?>

                <button type="submit" name="submit" class="btn btn-primary mt-4">Login</button>
            <?php Form::end(); ?>

        </div>
    </div>
</div>
