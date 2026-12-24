<?php
    $session = session();
    if ($session->getFlashData('message')) {
        $message = $session->getFlashData('message');
        echo "<div style=\"width:auto; height:auto; position:absolute; top:2em; place-self:center;\" class=\"w3-yellow w3-padding w3-round\">";
        echo $message;
        echo "</div>";
    }
?>

<div class="w3-container">
    <h1>Floors for Layout (<?= $layout['layout_name'] ?>)</h1>

    <div>
        <button class="w3-button w3-red w3-round">save all</button>
        &nbsp;
        <a href="/fragment/layout/<?= $layout['id'] ?>" class="w3-button w3-red w3-round">cancel</a>
    </div>

    <br>

    <div style="width:1400px;">
        <div class="w3-margin-bottom" style="position:relative;">
            <button style="position:absolute;top:0;left:0;">add floor</button>
            <div style="text-align: center;">
                <button>prev</button>
                &nbsp;
                <span>page 1 of 3</span>
                &nbsp;
                <button>next</button>
            </div>
        </div>
        <div class="w3-white w3-border" style="width:1000px; height:300px; display:inline-block; vertical-align:top;">
            &nbsp;
        </div>
        <div class="w3-border w3-padding" style="width:300px; display:inline-block; vertical-align:top;">
            <p>PC</p>
            <?php foreach($pcs as $key => $value): ?>
                <button class="w3-button w3-asphalt w3-block w3-round"><?= $value['hostname'] ?></button>
            <?php endforeach ?>
        </div>
    </div>
</div>