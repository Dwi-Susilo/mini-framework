<?php
    /** @var $exception \Exception */

?>

<div class="container">
    <div class="row mt-5 ">
        <div class="col-md-8r">
            <div class="jumbotron">
                <div class="row">
                    <div class="col">
                        <h1 class="display-4 text-center"><?php echo $exception->getCode() ?></h1>
                        <hr>
                    </div>
                </div>
                <div class="row m-5">
                    <div class="col">
                        <h2 class="display-4 text-center"><?php echo $exception->getMessage() ?></h2>
                    </div>
                </div>
                <div class="row">
                    <div class="col text-center">
                        <hr>
                        <a class="btn btn-danger btn-lg mt-4" href="/" role="button">Go Home</a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
