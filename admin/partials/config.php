<div id="udsi-main-content">
    <div class="udsi-box">
        <div class="box-header">
            <div class="udsi-row">
                <div class="udsi-width-70">
                    <h3 class="box-title"><?= esc_html__('Config', 'ud-search-integration') ?></h3>
                </div>
            </div>
        </div>
        <div class="udsi-box-body">
            <form method="POST">
                <div class="udsi-input-container">
                    <label class="udsi-font-bold udsi-main-label"><?= esc_html__('Integration Link', 'ud-search-integration') ?></label>
                    <div class="udsi-input-content">
                        <input type="text" name="endpoint_url" value="<?= (isset($data['endpoint_url'])) ? $data['endpoint_url'] : '' ?>">
                        <p class="description" style="margin-top: 6px; color: #666;"><?= esc_html__('Once your Uduny instance is up and running we will provide you the link to place here', 'ud-search-integration') ?></p>
                    </div>
                </div>
                <div class="udsi-input-container">
                    <label class="udsi-font-bold udsi-main-label"><?= esc_html__('Production Mode', 'ud-search-integration') ?></label>
                    <div class="udsi-input-content">
                        <label class="udsi-switch">
                            <input type="checkbox" name="is_production" <?= (isset($data['is_production']) && $data['is_production'] == 'on') ? 'checked' : '' ?>>
                            <span class="slider round"></span>
                        </label>
                        <p class="description" style="margin-top: 6px; color: #666;"><?= esc_html__('Activate Uduny for your customers/visitors', 'ud-search-integration') ?></p>
                        <?php
                            $is_production = isset($data['is_production']) && $data['is_production'] == 'on';
                        ?>
                        <div style="margin-top: 30px;">
                            <a
                                href="<?= !$is_production ? esc_url(home_url('?udsi-enhance-search=testing')) : '#' ?>"
                                target="<?= !$is_production ? '_blank' : '_self' ?>"
                                class="button <?= !$is_production ? 'button-primary' : 'button-disabled' ?>"
                                <?= $is_production ? 'aria-disabled="true" style="pointer-events:none; opacity:0.5; cursor:not-allowed;"' : '' ?>
                            >
                                <?= esc_html__('Testing mode', 'ud-search-integration') ?>
                            </a>
                            <p class="description" style="margin-top: 6px; color: #666;"><?= esc_html__('Click here to test Uduny in your frontend', 'ud-search-integration') ?></p>
                        </div>
                    </div>
                </div>
                <div class="udsi-input-container">
                    <label class="udsi-font-bold udsi-main-label"><?= esc_html__('Image Export Size', 'ud-search-integration') ?></label>
                    <div class="udsi-input-content">
                        <select name="image_export_size">
                            <option value="full" <?= (isset($data['image_export_size']) && $data['image_export_size'] == 'full') ? 'selected' : '' ?>>Full Size</option>
                            <?php
                            $image_sizes = wp_get_registered_image_subsizes();
                            foreach ($image_sizes as $size_name => $size_data) :
                                $label = ucwords(str_replace(['_', '-'], ' ', $size_name)) . ' (' . $size_data['width'] . 'x' . $size_data['height'] . ')';
                                $selected = (isset($data['image_export_size']) && $data['image_export_size'] == $size_name) ? 'selected' : '';
                            ?>
                                <option value="<?= esc_attr($size_name) ?>" <?= $selected ?>><?= esc_html($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <p class="description" style="margin-top: 6px; color: #666;"><?= esc_html__('Select the image size to use for exports', 'ud-search-integration') ?></p>
                    </div>
                </div>
                <button type="submit" value="save" class="button button-primary" name="save_config"><?= sprintf(esc_html__('Save %s', 'ud-search-integration'), esc_html__('Config', 'ud-search-integration')) ?></button>
            </form>
        </div>
    </div>
</div>