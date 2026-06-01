<?php

    use dwi\core\form\Form;
    use dwi\core\form\TextareaField;

    $this->title = 'Contact Us';

?>


<div class="container mt-3">
    <h1>Contact us</h1>

    <div class="row mt-3">
        <div class="col-md-4">
            <?php $form = Form::begin('', 'post')?>
            <?php echo $form->field($model, 'subject') ?>
            <?php echo $form->field($model, 'email') ?>
            <?php echo new TextareaField($model, 'body') ?>

            <button type="submit" name="submit" class="btn btn-primary">Send</button>
            <?php Form::end()?>
        </div>
    </div>
</div>
