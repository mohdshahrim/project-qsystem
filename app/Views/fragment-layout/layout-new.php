<div class="w3-container">
    <h1>Add Layout</h1>

    <br>

    <div>
        <form action="/fragment/layout/create" method="post">
            <table>
                <colgroup>
                    <col>
                    <col width="350px">
                </colgroup>
                <!-- LAYOUT NAME -->
                <tr>
                    <td>
                        <label class="w3-label">Layout name</label>
                        &nbsp;
                    </td>
                    <td class="position-relative">
                        <input type="text" name="layout_name" class="w3-input w3-border"></input>
                        <span class="w3-text-red position-absolute right-0 top--10px font-size-2rem user-select-none">*</span>
                    </td>
                </tr>

                <!-- SITE -->
                <tr>
                    <td>
                        <label class="w3-label">Site</label>
                        &nbsp;
                    </td>
                    <td class="position-relative">
                        <select name="site_id" class="w3-input w3-border">
                            <?php foreach ($sites as $row):?>
                                <option value="<?= $row['id'] ?>"><?= $row['site_name'] ?></option>
                            <?php endforeach ?>
                        </select>
                    </td>
                </tr>

                <!-- [empty row, just to make margin] -->
                <tr>
                    <td></td>
                    <td>
                        &nbsp;
                    </td>
                </tr>

                <tr>
                    <td></td>
                    <td>
                        <span class="w3-right">
                            <a href="/fragment/layout">cancel</a>
                            &nbsp;
                            <button type="submit" class="w3-button w3-asphalt w3-round">Okay</button>
                        </span>
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div>