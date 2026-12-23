<?= $this->extend('layouts/header') ?>

<?= $this->section('javascript') ?>
    <?php
        if ($navbar=="monitor"||"pc") {
            echo "<script src=\"/js/alpinejs.min.js\" defer></script>";
            echo "<script src=\"/js/minAjax.js\" defer></script>";
        }
    ?>
<?= $this->endSection() ?>

<?= $this->section('title') ?>
    Fragment
<?= $this->endSection() ?>


<?= $this->section('menu') ?>
    <a href="/fragment" class="w3-button display-block <?php if($navbar=="main"){ echo "w3-asphalt";}?>">
        <b>fragment</b>
    </a>
<?= $this->endSection() ?>


<?= $this->section('sidebar') ?>
    <p class="margin-0 <?php if($navbar=="pc"){ echo "w3-asphalt";} ?>"><a href="/fragment/pc" class="w3-button display-block">pc</a></p>
    <p class="margin-0 <?php if($navbar=="monitor"){ echo "w3-asphalt";} ?>"><a href="/fragment/monitor" class="w3-button display-block">monitor</a></p>
    <p class="margin-0 <?php if($navbar=="printer"){ echo "w3-asphalt";} ?>"><a href="/fragment/printer" class="w3-button display-block">printer</a></p>
    <p class="margin-0 <?php if($navbar=="layout"){ echo "w3-asphalt";} ?>"><a href="/fragment/layout" class="w3-button display-block">layout</a></p>
    <p class="margin-0 <?php if($navbar=="staff"){ echo "w3-asphalt";} ?>"><a href="/fragment/staff" class="w3-button display-block">staff</a></p>
    <p class="margin-0 <?php if($navbar=="site"){ echo "w3-asphalt";} ?>"><a href="/fragment/site" class="w3-button display-block">site</a></p>
    <p class="margin-0 <?php if($navbar=="designation"){ echo "w3-asphalt";} ?>"><a href="/fragment/designation" class="w3-button display-block">designation</a></p>
    <p class="margin-0 <?php if($navbar=="department"){ echo "w3-asphalt";} ?>"><a href="/fragment/department" class="w3-button display-block">department</a></p>
<?= $this->endSection() ?>