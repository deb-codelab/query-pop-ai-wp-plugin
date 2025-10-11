    <!-- Configuration Tab -->
    <div id="configuration" class="qai-tab-content <?php echo $active_tab === 'configuration' ? 'active' : ''; ?>">
        <h2>Configuration</h2>
        <form method="post" action="options.php">
            <?php
                settings_fields('query_pop_ai_options_group');
                do_settings_sections('query_pop_ai_options_group');

                $embeddings_model = get_option('query_pop_ai_embeddings_model', '');
                $embeddings_key = get_option('query_pop_ai_embeddings_key', '');
                $gen_model = get_option('query_pop_ai_gen_model', '');
                $gen_key = get_option('query_pop_ai_gen_key', '');
                $temperature = get_option('query_pop_ai_temperature', '');
                $max_tokens = get_option('query_pop_ai_max_tokens', '');
            ?>

            <table class="form-table qai-form-table">
                <tr>
                    <th><label for="query_pop_ai_embeddings_model">Embeddings Model</label></th>
                    <td>
                        <input type="text" name="query_pop_ai_embeddings_model" id="query_pop_ai_embeddings_model"
                            value="<?php echo esc_attr($embeddings_model); ?>"
                            placeholder="e.g., sentence-transformers/all-MiniLM-L6-v2" class="regular-text" />
                        <p class="description">Enter the HuggingFace embeddings model to use for vectorization.</p>
                    </td>
                </tr>
                <tr>
                    <th><label for="query_pop_ai_embeddings_key">Embeddings API Key</label></th>
                    <td>
                        <input type="password" name="query_pop_ai_embeddings_key" id="query_pop_ai_embeddings_key"
                            value="<?php echo esc_attr($embeddings_key); ?>"
                            placeholder="Enter your API key if required" class="regular-text" />
                        <p class="description">Optional API key for accessing the embeddings provider.</p>
                    </td>
                </tr>
                <tr>
                    <th><label for="query_pop_ai_gen_model">Generative/Transformer Model</label></th>
                    <td>
                        <input type="text" name="query_pop_ai_gen_model" id="query_pop_ai_gen_model"
                            value="<?php echo esc_attr($gen_model); ?>"
                            placeholder="e.g., gpt-4 or deepseek-chat-v3.1" class="regular-text" />
                        <p class="description">Enter the LLM model for text generation or parsing.</p>
                    </td>
                </tr>
                <tr>
                    <th><label for="query_pop_ai_gen_key">Generative Model API Key</label></th>
                    <td>
                        <input type="password" name="query_pop_ai_gen_key" id="query_pop_ai_gen_key"
                            value="<?php echo esc_attr($gen_key); ?>"
                            placeholder="Enter your API key" class="regular-text" />
                        <p class="description">Optional key for the generative model API.</p>
                    </td>
                </tr>
                <tr>
                    <th><label for="query_pop_ai_temperature">Temperature</label></th>
                    <td>
                        <input type="range" name="query_pop_ai_temperature" id="query_pop_ai_temperature"
                            min="0" max="2" step="0.01" value="<?php echo esc_attr($temperature); ?>"
                            oninput="document.getElementById('tempValue').innerText = this.value" />
                        <span id="tempValue"><?php echo esc_attr($temperature); ?></span>
                        <p class="description">Controls randomness in generation. Range: 0.0 (deterministic) to 2.0 (more random).</p>
                    </td>
                </tr>
                <tr>
                    <th><label for="query_pop_ai_max_tokens">Max Tokens</label></th>
                    <td>
                        <input type="number" name="query_pop_ai_max_tokens" id="query_pop_ai_max_tokens"
                            value="<?php echo esc_attr($max_tokens); ?>" min="50" step="50"
                            placeholder="500" class="regular-text" />
                        <p class="description">Maximum tokens to generate for responses.</p>
                    </td>
                </tr>
            </table>
            <?php submit_button('Save Configuration'); ?>
        </form>
    </div>