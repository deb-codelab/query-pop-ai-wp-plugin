<div class="wrap">
    <h1>Query Pop AI – Admin</h1>

    <?php
        // Determine active tab via query parameter
        $active_tab = isset($_GET['tab']) ? sanitize_text_field($_GET['tab']) : 'dashboard';
        $tabs = [
            'dashboard' => 'Dashboard',
            'ingest' => 'Ingest',
            'configuration' => 'Configuration'
        ];
    ?>

    <style>
        .qai-tabs { display: flex; border-bottom: 1px solid #ccd0d4; margin-bottom: 15px; }
        .qai-tab { padding: 10px 20px; cursor: pointer; border: 1px solid #ccd0d4; border-bottom: none; background: #f1f1f1; margin-right: 5px; border-radius: 5px 5px 0 0; }
        .qai-tab.active { background: #fff; border-bottom: 1px solid #fff; font-weight: 600; }
        .qai-tab-content { display: none; background: #fff; border: 1px solid #ccd0d4; padding: 20px; border-radius: 0 5px 5px 5px; }
        .qai-tab-content.active { display: block; }
    </style>

    <!-- Tabs -->
    <div class="qai-tabs">
        <?php foreach ($tabs as $tab_key => $tab_label): ?>
            <a class="qai-tab <?php echo $active_tab === $tab_key ? 'active' : ''; ?>"
               href="<?php echo admin_url('admin.php?page=query-pop-ai&tab=' . $tab_key); ?>">
                <?php echo esc_html($tab_label); ?>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Tab Content -->
    <div class="qai-tab-content active">
        <?php
            // Include the content file for the active tab
            $file = plugin_dir_path(__FILE__) . "{$active_tab}-display.php";
            if (file_exists($file)) {
                include $file;
            } else {
                echo '<p>Tab content not found.</p>';
            }
        ?>
    </div>
</div>