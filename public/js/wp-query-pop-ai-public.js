(function ($) {
	'use strict';

	/**
	 * All of the code for your public-facing JavaScript source
	 * should reside in this file.
	 *
	 * Note: It has been assumed you will write jQuery code here, so the
	 * $ function reference has been prepared for usage within the scope
	 * of this function.
	 *
	 * This enables you to define handlers, for when the DOM is ready:
	 *
	 * $(function() {
	 *
	 * });
	 *
	 * When the window is loaded:
	 *
	 * $( window ).load(function() {
	 *
	 * });
	 *
	 * ...and/or other possibilities.
	 *
	 * Ideally, it is not considered best practise to attach more than a
	 * single DOM-ready or window-load handler for a particular page.
	 * Although scripts in the WordPress core, Plugins and Themes may be
	 * practising this, we should strive to set a better example in our own work.
	 */

})(jQuery);

class ChatPopup {
	constructor() {
		this.isOpen = false;
		this.messages = [];
		this.apiUrl = 'http://localhost:3000/api/v1/chain/query';
		this.isLoading = false;

		this.init();
	}

	init() {
		this.bindEvents();
	}

	bindEvents() {
		const trigger = document.getElementById('chatTrigger');
		const popup = document.getElementById('chatPopup');
		const sendBtn = document.getElementById('sendBtn');
		const input = document.getElementById('messageInput');

		trigger.addEventListener('click', () => this.toggleChat());
		sendBtn.addEventListener('click', () => this.sendMessage());
		input.addEventListener('keypress', (e) => {
			if (e.key === 'Enter' && !this.isLoading) this.sendMessage();
		});

		// Close when clicking outside
		document.addEventListener('click', (e) => {
			if (this.isOpen && !popup.contains(e.target) && !trigger.contains(e.target)) {
				this.closeChat();
			}
		});
	}

	toggleChat() {
		this.isOpen ? this.closeChat() : this.openChat();
	}

	openChat() {
		const popup = document.getElementById('chatPopup');
		const trigger = document.getElementById('chatTrigger');

		popup.classList.add('show');
		trigger.innerHTML = '<i class="fas fa-times"></i>';
		this.isOpen = true;

		setTimeout(() => {
			document.getElementById('messageInput').focus();
		}, 300);
	}

	closeChat() {
		const popup = document.getElementById('chatPopup');
		const trigger = document.getElementById('chatTrigger');

		popup.classList.remove('show');
		trigger.innerHTML = '<i class="fas fa-comment-dots"></i>';
		this.isOpen = false;
	}

	async sendMessage() {
		const input = document.getElementById('messageInput');
		const sendBtn = document.getElementById('sendBtn');
		const message = input.value.trim();

		if (!message || this.isLoading) return;

		this.isLoading = true;
		sendBtn.disabled = true;

		this.addMessage(message, 'user');
		input.value = '';

		this.showTyping();

		try {
			const response = await this.queryAPI(message);
			this.hideTyping();
			this.addMessage(response.text, 'bot', response.sources);
		} catch (error) {
			this.hideTyping();
			this.addMessage('Sorry, I encountered an error. Please try again later.', 'bot');
			console.error('API Error:', error);
		} finally {
			this.isLoading = false;
			sendBtn.disabled = false;
		}
	}

	async queryAPI(question) {
		try {
			const response = await fetch(this.apiUrl, {
				method: 'POST',
				headers: {
					'Content-Type': 'application/json',
				},
				body: JSON.stringify({
					question: question
				}),
				mode: 'cors' // Explicitly set CORS mode
			});

			if (!response.ok) {
				throw new Error(`HTTP error! status: ${response.status}`);
			}

			let res = await response.json();

			// Handle your specific API response format
			if (res.data.answer) {
				return {
					text: res.data.answer,
					sources: res.data.sources || []
				};
			}
		} catch (error) {
			// Handle CORS and network errors specifically
			if (error.name === 'TypeError' && error.message.includes('fetch')) {
				throw new Error('Unable to connect to the server. Please check if the API is running and CORS is configured.');
			}
			throw error;
		}
	}

	addMessage(content, sender, sources = []) {
		const chatBody = document.getElementById('chatBody');
		const messageDiv = document.createElement('div');
		messageDiv.className = `message ${sender}`;

		const time = new Date().toLocaleTimeString('en-US', {
			hour: 'numeric',
			minute: '2-digit',
			hour12: true
		});

		// For bot messages, format markdown. For user messages, escape HTML
		let formattedContent;
		if (sender === 'bot') {
			formattedContent = this.formatMarkdownToHtml(content);
		} else {
			formattedContent = this.escapeHtml(content).replace(/\n/g, '<br>');
		}

		messageDiv.innerHTML = `
                    <div class="message-content">${formattedContent}</div>
                    <div class="message-time">${time}</div>
                `;

		chatBody.appendChild(messageDiv);
		chatBody.scrollTop = chatBody.scrollHeight;

		this.messages.push({ content, sender, time, sources });
	}

	formatMarkdownToHtml(markdown) {
		if (!markdown) return '';

		let html = markdown.trim();

		// Escape raw HTML
		html = html.replace(/</g, "&lt;").replace(/>/g, "&gt;");

		// Headings
		html = html.replace(/^###### (.*)$/gim, '<h6>$1</h6>');
		html = html.replace(/^##### (.*)$/gim, '<h5>$1</h5>');
		html = html.replace(/^#### (.*)$/gim, '<h4>$1</h4>');
		html = html.replace(/^### (.*)$/gim, '<h3>$1</h3>');
		html = html.replace(/^## (.*)$/gim, '<h2>$1</h2>');
		html = html.replace(/^# (.*)$/gim, '<h1>$1</h1>');

		// Bold & italic
		html = html.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
		html = html.replace(/\*(.*?)\*/g, '<em>$1</em>');

		// Inline code and code blocks
		html = html.replace(/```([\s\S]*?)```/g, '<pre><code>$1</code></pre>');
		html = html.replace(/`([^`]+)`/g, '<code>$1</code>');

		// Blockquotes
		html = html.replace(/^\> (.*)$/gim, '<blockquote>$1</blockquote>');

		// Images & Links
		html = html.replace(/!$begin:math:display$(.*?)$end:math:display$$begin:math:text$(.*?)$end:math:text$/g, '<img alt="$1" src="$2" />');
		html = html.replace(/$begin:math:display$(.*?)$end:math:display$$begin:math:text$(.*?)$end:math:text$/g, '<a href="$2" target="_blank" rel="noopener noreferrer">$1</a>');

		// Ordered Lists
		html = html.replace(/(?:^\d+\..+(?:\n\d+\..+)*)/gim, match => {
			const items = match.split(/\n/).map(line => line.replace(/^\d+\.\s+/, '')).map(item => `<li>${item}</li>`).join('');
			return `<ol>${items}</ol>`;
		});

		// Unordered Lists
		html = html.replace(/(?:^(?:-|\*|\+).+(?:\n(?:-|\*|\+).+)*)/gim, match => {
			const items = match.split(/\n/).map(line => line.replace(/^[-*+]\s+/, '')).map(item => `<li>${item}</li>`).join('');
			return `<ul>${items}</ul>`;
		});

		// Horizontal rule
		html = html.replace(/^(-{3,}|\*{3,}|_{3,})$/gim, '<hr/>');

		// Paragraphs (wrap loose text not inside tags)
		html = html.replace(/^(?!<[hluobqpre])(.*\S.*)$/gim, '<p>$1</p>');

		return html;
	}

	escapeHtml(text) {
		const map = {
			'&': '&amp;',
			'<': '&lt;',
			'>': '&gt;',
			'"': '&quot;',
			"'": '&#039;'
		};
		return text.replace(/[&<>"']/g, function (m) { return map[m]; });
	}

	showTyping() {
		// Remove any existing typing indicator
		this.hideTyping();

		const chatBody = document.getElementById('chatBody');
		const typingDiv = document.createElement('div');
		typingDiv.className = 'message bot typing-message';
		typingDiv.id = 'currentTyping';

		const time = new Date().toLocaleTimeString('en-US', {
			hour: 'numeric',
			minute: '2-digit',
			hour12: true
		});

		typingDiv.innerHTML = `
                    <div class="message-content thinking-content">
                        <div class="thinking-indicator">
                            <i class="fas fa-brain me-2"></i>
                            <span class="thinking-text">Thinking...</span>
                            <div class="thinking-dots">
                                <span class="dot"></span>
                                <span class="dot"></span>
                                <span class="dot"></span>
                            </div>
                        </div>
                    </div>
                    <div class="message-time">${time}</div>
                `;

		chatBody.appendChild(typingDiv);
		chatBody.scrollTop = chatBody.scrollHeight;
	}

	hideTyping() {
		const existingTyping = document.getElementById('currentTyping');
		if (existingTyping) {
			existingTyping.remove();
		}
	}
}

// Initialize chat when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
	window.chatInstance = new ChatPopup();
});