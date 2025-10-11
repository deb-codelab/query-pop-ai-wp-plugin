<!-- Ingest Tab -->
<div id="ingest" class="qai-tab-content <?php echo $active_tab === 'ingest' ? 'active' : ''; ?>">
    <h2>Document Ingestion</h2>
    <form method="post" action="<?php echo admin_url('admin-post.php'); ?>" enctype="multipart/form-data">
        <input type="hidden" name="action" value="query_pop_ai_ingest_docs">
        <table class="form-table qai-form-table">
            <tr>
                <th><label for="doc_type">Document Type</label></th>
                <td>
                    <select name="doc_type" id="doc_type">
                        <option value="pdf">PDF</option>
                        <option value="text">Text</option>
                    </select>
                </td>
            </tr>
            <tr>
                <th><label for="doc_file">Upload Documents</label></th>
                <td>
                    <input type="file" name="doc_file[]" id="doc_file" multiple />
                    <p class="description">Select one or more documents to ingest.</p>
                </td>
            </tr>
            <tr>
                <th><label for="collection_name">Collection Name</label></th>
                <td>
                    <input type="text" name="collection_name" id="collection_name" class="regular-text" />
                </td>
            </tr>
        </table>
        <?php submit_button('Start Ingestion'); ?>
    </form>
</div>