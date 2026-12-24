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
    <h1>Layout File #<?= $layout['id'] ?></h1>

    <br>

    <div>
        <form action="/fragment/layout/update" method="post">
            <table>
                <colgroup>
                    <col width="150px"></col>
                    <col></col>
                </colgroup>
                <tr>
                    <td>Layout name</td>
                    <td>
                        <input type="hidden" name="id" value="<?= $layout['id'] ?>" />
                        <input type="text" name="layout_name" class="w3-input w3-border" value="<?= $layout['layout_name'] ?>"></input>
                    </td>
                </tr>

                <tr>
                    <td>Site</td>
                    <td>
                        <select name="site_id" class="w3-input w3-border">
                            <?php foreach($sites as $key => $value): ?>
                                <option value="<?= $value['id'] ?>" <?php if($layout['site_id']==$value['id']){echo "selected";}?>><?= $value['site_name'] ?></option>
                            <?php endforeach ?> 
                        </select>
                    </td>
                </tr>

                <tr>
                    <td>Created at</td>
                    <td>
                        <?= $layout['created_at'] ?>
                    </td>
                </tr>

                <tr>
                    <td>Updated at</td>
                    <td>
                        <?= $layout['updated_at'] ?>
                    </td>
                </tr>

                <tr>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>

                <tr>
                    <td colspan="2">
                        <a href="/fragment/layout/delete/<?= $layout['id'] ?>" class="w3-button w3-text-red w3-round">delete</a>
                        <a href="/fragment/layout/" class="w3-button w3-red w3-round">cancel</a>
                        <button type="submit" class="w3-button w3-asphalt w3-round">update</button>
                    </td>
                </tr>
            </table>
        </form>
    </div>

    <br>

    <div class="w3-section"></div>

    <div>
        <a style="text-decoration:none;" class="w3-button w3-blue w3-round" href="/fragment/layout/<?= $layout['id'] ?>/floor">view floor → </a>
    </div>
</div>