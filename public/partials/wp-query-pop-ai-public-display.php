<?php

/**
 * Provide a public-facing view for the plugin
 *
 * This file is used to markup the public-facing aspects of the plugin.
 *
 * @link       https://dev.wp.com
 * @since      1.0.0
 *
 * @package    Wp_Query_Pop_Ai
 * @subpackage Wp_Query_Pop_Ai/public/partials
 */
?>

<!-- This file should primarily consist of HTML with a little bit of PHP. -->

<button type="button" class="chat-trigger" id="chatTrigger">
    <i class="fas fa-comment-dots"></i>
</button>

 <!-- Chat Popup -->
    <div class="chat-popup" id="chatPopup">
        <!-- Chat Header -->
        <div class="chat-header">
            <div class="d-flex align-items-center">
                <div class="me-3">
                    <div class="bg-white bg-opacity-20 rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                        <i class="fas fa-robot"></i>
                    </div>
                </div>
                <div>
                    <p class="chat-title">Query Pop AI Assistant</p>
                    <p class="chat-status">
                        <span class="status-dot"></span>
                        Online
                    </p>
                </div>
            </div>
        </div>

        <!-- Chat Body -->
        <div class="chat-body" id="chatBody">
            <div class="message bot">
                <div class="message-content">
                    Hi! How can I help you today?
                </div>
                <div class="message-time">Just now</div>
            </div>
        </div>

        <!-- Typing Indicator -->
        <div class="px-3 pb-2" style="display: none;">
            <div class="typing" id="typingIndicator">
                <span class="text-muted" style="font-size: 0.75rem;">Query Pop Assistant is thinking</span>
                <div class="typing-dots">
                    <div class="typing-dot"></div>
                    <div class="typing-dot"></div>
                    <div class="typing-dot"></div>
                </div>
            </div>
        </div>

        <!-- Chat Footer -->
        <div class="chat-footer">
            <div class="input-group">
                <input type="text" class="form-control message-input" placeholder="Type a message..." id="messageInput">
                <button class="btn send-btn" type="button" id="sendBtn">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </div>
    </div>
