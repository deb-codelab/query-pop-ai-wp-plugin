    <!-- Dashboard Tab -->
    <div id="dashboard" class="qai-tab-content <?php echo $active_tab === 'dashboard' ? 'active' : ''; ?>">
        <h2>Welcome to Query Pop AI</h2>
        <p>Use this dashboard to monitor your RAG ingestion and queries.</p>
        <ul>
            <li>Total documents ingested: <strong><?php echo get_option('query_pop_ai_total_docs', 0); ?></strong></li>
            <li>Total collections: <strong><?php echo get_option('query_pop_ai_total_collections', 0); ?></strong></li>
        </ul>
    </div>
