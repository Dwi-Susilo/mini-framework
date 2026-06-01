<?php
    use dwi\core\form\Form;

    $this->title = 'Contact Us';
?>

<div class="container mt-3">
    <h1>Create Account</h1>



    <div class="row mt-3">
        <div class="col-md-6">

            <?php $form = Form::begin('', "post")?>
                <div class="row">
                    <div class="col-md-6">
                        <?php echo $form->field($model, 'firstname') ?>
                    </div>
                    <div class="col-md-6">
                        <?php echo $form->field($model, 'lastname') ?>
                    </div>
                </div>

                <?php echo $form->field($model, 'email')->emailField() ?>
                <?php echo $form->field($model, 'password')->passwordField() ?>
                <?php echo $form->field($model, 'confirmPassword')->passwordField() ?>
                <button type="submit" name="submit" class="btn btn-primary mt-4">Register</button>
            <?php Form::end(); ?>

        </div>
    </div>
</div>
