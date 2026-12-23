<div class="w3-container" style="">
    <h1>Layout</h1>
    <p>PC Layout Diagram and Site Indicator</p>

    <br>

    <div>
        <div class="w3-margin-right" style="display: inline-block;">
            <a href="/fragment/layout/new" class="w3-button w3-asphalt w3-round">
                new layout
            </a>
        </div>
    </div>

    <br>

    <div class="w3-grid" style="grid-template-columns: repeat(auto-fill, 250px); column-gap: 20px;">
        <?php foreach($layouts as $key=>$row): ?>
            <a href="/fragment/layout/<?= $row['id'] ?>" class="w3-border w3-white w3-padding w3-round text-decoration-none">
                <h3><?= $row['sitecode'] ?></h3>
                <p><?= $row['layout_name'] ?></p>
            </a>
        <?php endforeach ?>
    </div>
</div>