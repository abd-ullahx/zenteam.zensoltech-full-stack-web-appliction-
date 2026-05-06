/**
 * Shared Chat Functionality for Project Chat System
 * Works with Laravel Reverb for real-time messaging
 */

// Global state
if (typeof window.activeProjectIds === 'undefined') {
    window.activeProjectIds = new Set();
}
if (typeof window.currentUserId === 'undefined') {
    window.currentUserId = null;
}
if (typeof window.echo === 'undefined') {
    window.echo = null;
}

// Chat state
let typingTimeouts = {};
let currentProjectId = null;
let isTyping = false;
let displayedMessageIds = new Set();

/**
 * Initialize project chat system
 */
function initProjectChat() {
    // Try to initialize Echo if available
    if (typeof Echo !== 'undefined') {
        try {
            window.echo = new Echo({
                broadcaster: 'reverb',
                key: window.reverbKey || 'reverb-key',
                wsHost: window.reverbHost || window.location.hostname,
                wsPort: window.reverbPort || 8080,
                wssPort: window.reverbPort || 8080,
                forceTLS: (window.reverbScheme || 'https') === 'https',
                enabledTransports: ['ws', 'wss'],
                authEndpoint: '/broadcasting/auth',
                auth: {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                },
                // Force Reverb connector
                connector: 'reverb'
            });
            console.log('Echo initialized successfully');
            return true;
        } catch (error) {
            console.error('Failed to initialize Echo:', error);
            return false;
        }
    }
    return false;
}

/**
 * Open project chat modal
 */
function openProjectChat(projectId, projectName) {
    currentProjectId = projectId;
    
    // Set project info in modal
    document.getElementById('chatProjectName').textContent = projectName;
    document.getElementById('chatProjectId').value = projectId;
    
    // Clear previous messages
    const messagesContainer = document.getElementById('chatMessages');
    messagesContainer.innerHTML = `
        <div class="text-center text-muted p-4">
            <i class="fas fa-spinner fa-spin mb-2"></i>
            <p>Loading messages...</p>
        </div>
    `;
    
    // Clear input
    document.getElementById('messageInput').value = '';
    document.getElementById('charCount').textContent = '0';
    
    // Set notification context to suppress notifications for this project
    window.notificationContext = {
        type: 'project',
        id: projectId,
        active: true
    };
    
    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('projectChatModal'));
    modal.show();
    
    // Load messages
    loadMessages(projectId);
    
    // Subscribe to project channel if Echo is available
    if (window.echo && currentProjectId) {
        subscribeToProjectChannel(projectId);
    }
}

/**
 * Subscribe to project channel for real-time updates
 */
function subscribeToProjectChannel(projectId) {
    if (!window.echo) return;
    
    // Leave previous channel if any
    if (window.currentChannel) {
        window.echo.leave(`project.${window.currentChannel}`);
    }
    
    // Subscribe to new channel
    window.currentChannel = projectId;
    
    window.echo.private(`project.${projectId}`)
        .listen('.message.sent', (e) => {
            console.log('New message received:', e);
            displayMessage(e, false);
            
            // Dispatch custom event for notification system
            // This allows notifications.js to show toast when chat modal is closed
            const chatMessageEvent = new CustomEvent('projectChatMessageReceived', {
                detail: e
            });
            window.dispatchEvent(chatMessageEvent);
            console.log('Dispatched projectChatMessageReceived event');
        })
        .listen('.typing', (e) => {
            console.log('Typing indicator:', e);
            handleTypingIndicator(e);
        })
        .error((error) => {
            console.error('Channel subscription error:', error);
        });
    
    console.log(`Subscribed to project.${projectId}`);
}

/**
 * Load messages for a project
 */
async function loadMessages(projectId) {
    try {
        const response = await axios.get(getChatRoute('messages', projectId));
        const messages = response.data;
        
        const messagesContainer = document.getElementById('chatMessages');
        
        if (messages.length === 0) {
            messagesContainer.innerHTML = `
                <div class="text-center text-muted p-4">
                    <i class="fas fa-comments mb-2" style="font-size: 2rem;"></i>
                    <p>No messages yet. Start the conversation!</p>
                </div>
            `;
            return;
        }
        
        messagesContainer.innerHTML = '';
        
        // Clear displayed message IDs for fresh load
        displayedMessageIds.clear();
        
        // Group messages by date
        let lastDate = null;
        messages.forEach(message => {
            const messageDate = new Date(message.created_at).toDateString();
            
            if (messageDate !== lastDate) {
                addDateSeparator(messagesContainer, messageDate);
                lastDate = messageDate;
            }
            
            displayMessage(message, false);
        });
        
        // Scroll to bottom
        scrollToBottom();
        
    } catch (error) {
        console.error('Failed to load messages:', error);
        const messagesContainer = document.getElementById('chatMessages');
        messagesContainer.innerHTML = `
            <div class="text-center text-danger p-4">
                <i class="fas fa-exclamation-triangle mb-2"></i>
                <p>Failed to load messages. Please try again.</p>
            </div>
        `;
    }
}

/**
 * Display a message in the chat
 */
function displayMessage(message, prepend = false) {
    console.log('=== DISPLAY MESSAGE CALLED ===');
    console.log('Displaying message:', message);
    console.log('Current user ID:', window.currentUserId);
    console.log('Message user ID:', message.user_id);
    console.log('Is own message:', message.user_id == window.currentUserId);
    console.log('NotificationManager available:', !!window.notificationManager);
    console.log('viewedChatMessages available:', !!(window.notificationManager && window.notificationManager.viewedChatMessages));
    
    // Check if message already displayed to prevent duplicates
    if (displayedMessageIds.has(message.id)) {
        console.log('Message already displayed, skipping');
        return;
    }
    
    // Mark message as displayed
    displayedMessageIds.add(message.id);
    
    // Mark message as viewed in notification system to prevent duplicate notifications
    // Add small delay to ensure this completes before notification processing
    setTimeout(() => {
        if (window.notificationManager && window.notificationManager.viewedChatMessages) {
            const messageId = String(message.id);
            window.notificationManager.viewedChatMessages.add(messageId);
            // Save to localStorage
            const viewedArray = [...window.notificationManager.viewedChatMessages];
            localStorage.setItem('viewedChatMessages', JSON.stringify(viewedArray));
            
            // Verify it was saved
            const stored = localStorage.getItem('viewedChatMessages');
            const parsed = stored ? JSON.parse(stored) : [];
            
            console.log('Chat displayMessage - Marked message as viewed:', {
                messageId: messageId,
                currentViewedMessages: Array.from(window.notificationManager.viewedChatMessages),
                totalViewedCount: window.notificationManager.viewedChatMessages.size,
                savedToStorage: viewedArray,
                verifiedInStorage: parsed,
                isSavedCorrectly: parsed.includes(messageId)
            });
        } else {
            console.log('Chat displayMessage - notificationManager not available:', {
                hasNotificationManager: !!window.notificationManager,
                hasViewedChatMessages: !!(window.notificationManager && window.notificationManager.viewedChatMessages)
            });
            
            // Retry mechanism - try again later if NotificationManager isn't ready
            setTimeout(() => {
                if (window.notificationManager && window.notificationManager.viewedChatMessages) {
                    const messageId = String(message.id);
                    window.notificationManager.viewedChatMessages.add(messageId);
                    // Save to localStorage
                    const viewedArray = [...window.notificationManager.viewedChatMessages];
                    localStorage.setItem('viewedChatMessages', JSON.stringify(viewedArray));
                    
                    console.log('Chat displayMessage - RETRY: Marked message as viewed:', {
                        messageId: messageId,
                        currentViewedMessages: Array.from(window.notificationManager.viewedChatMessages),
                        totalViewedCount: window.notificationManager.viewedChatMessages.size,
                        savedToStorage: viewedArray,
                        isSavedCorrectly: true
                    });
                } else {
                    console.log('Chat displayMessage - RETRY FAILED: notificationManager still not available');
                }
            }, 500); // Retry after 500ms
        }
    }, 100); // 100ms delay to ensure message is marked as viewed
    
    const messagesContainer = document.getElementById('chatMessages');
    const isOwnMessage = message.user_id == window.currentUserId;
    
    const messageElement = document.createElement('div');
    messageElement.className = `chat-message ${isOwnMessage ? 'sent' : 'received'}`;
    
    // Get user initials for avatar
    const initials = getUserInitials(message.sender_name);
    
    let attachmentsHtml = '';
    if (message.attachments && message.attachments.length > 0) {
        attachmentsHtml = `
            <div class="message-attachments">
                ${message.attachments.map(attachment => {
                    const isImage = attachment.mime_type && attachment.mime_type.startsWith('image/');
                    if (isImage) {
                        return `
                            <div class="attachment-preview image-preview">
                                <a href="${attachment.download_url}" target="_blank" download="${attachment.filename}">
                                    <img src="${attachment.download_url}" alt="${attachment.filename}" loading="lazy">
                                    <div class="image-overlay">
                                        <i class="fas fa-download"></i>
                                    </div>
                                </a>
                            </div>
                        `;
                    } else {
                        return `
                            <a href="${attachment.download_url}" 
                               class="attachment-file" 
                               target="_blank"
                               download="${attachment.filename}"
                               title="Download ${attachment.filename}">
                                <div class="attachment-icon">
                                    <i class="fas ${getFileIcon(attachment.mime_type)}"></i>
                                </div>
                                <div class="attachment-info">
                                    <span class="attachment-name">${attachment.filename}</span>
                                    <small class="attachment-size">${formatFileSize(attachment.file_size)}</small>
                                </div>
                                <div class="attachment-download">
                                    <i class="fas fa-download"></i>
                                </div>
                            </a>
                        `;
                    }
                }).join('')}
            </div>
        `;
    }
    
    messageElement.innerHTML = `
        <div class="chat-avatar ${isOwnMessage ? 'sent' : 'received'}">
            ${initials}
            ${isOnline(message.user_id) ? '<div class="online-indicator"></div>' : ''}
        </div>
        <div class="message-content">
            <div class="message-text">${escapeHtml(message.message)}</div>
            ${attachmentsHtml}
            <div class="message-info">
                <strong>${escapeHtml(message.sender_name)}</strong> • ${message.formatted_time}
            </div>
        </div>
    `;
    
    if (prepend) {
        messagesContainer.insertBefore(messageElement, messagesContainer.firstChild);
    } else {
        messagesContainer.appendChild(messageElement);
    }
    
    scrollToBottom();
}

/**
 * Send a message
 */
async function sendMessage() {
    const messageInput = document.getElementById('messageInput');
    const projectId = document.getElementById('chatProjectId').value;
    const message = messageInput.value.trim();
    
    if (!message || !projectId) return;
    
    const sendButton = document.getElementById('sendButton');
    const originalHtml = sendButton.innerHTML;
    
    try {
        // Disable send button
        sendButton.disabled = true;
        sendButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        
        const response = await axios.post(getChatRoute('send', projectId), {
            message: message
        });
        
        if (response.data.success) {
            console.log('Message sent successfully:', response.data.data);
            // Clear input
            messageInput.value = '';
            updateCharCount();
            
            // Message will be displayed via WebSocket broadcast
            // Don't display locally to avoid duplicates and ensure consistent ordering
        }
        
    } catch (error) {
        console.error('Failed to send message:', error);
        alert('Failed to send message. Please try again.');
    } finally {
        // Re-enable send button
        sendButton.disabled = false;
        sendButton.innerHTML = originalHtml;
    }
}

/**
 * Upload file attachment
 */
async function uploadFile(file) {
    const projectId = document.getElementById('chatProjectId').value;
    if (!projectId || !file) return;
    
    const formData = new FormData();
    formData.append('file', file);
    
    try {
        const response = await axios.post(getChatRoute('upload', projectId), formData, {
            headers: {
                'Content-Type': 'multipart/form-data'
            }
        });
        
        if (response.data.success) {
            // Attachment message is now broadcasted via WebSocket
            // No need to manually display - it will come through the channel
            console.log('Attachment uploaded and message broadcasted:', response.data.data);
        }
        
    } catch (error) {
        console.error('Failed to upload file:', error);
        alert('Failed to upload file. Please try again.');
    }
}

/**
 * Handle typing indicator
 */
function handleTypingIndicator(data) {
    if (data.user_id === window.currentUserId) return;
    
    const typingIndicator = document.getElementById('typingIndicator');
    const typingUser = document.getElementById('typingUser');
    
    if (data.is_typing) {
        typingUser.textContent = data.user_name;
        typingIndicator.classList.remove('d-none');
    } else {
        typingIndicator.classList.add('d-none');
    }
}

/**
 * Send typing indicator
 */
function sendTyping(isTyping) {
    const projectId = document.getElementById('chatProjectId').value;
    if (!projectId || !window.currentUserId) return;
    
    // Clear existing timeout
    if (typingTimeouts[projectId]) {
        clearTimeout(typingTimeouts[projectId]);
    }
    
    // Send typing indicator
    axios.post(getChatRoute('typing', projectId), {
        typing: isTyping
    }).catch(error => {
        console.error('Failed to send typing indicator:', error);
    });
    
    // Set timeout to stop typing indicator
    if (isTyping) {
        typingTimeouts[projectId] = setTimeout(() => {
            sendTyping(false);
        }, 3000);
    }
}

/**
 * Utility functions
 */
function getChatRoute(action, projectId) {
    const basePath = window.location.pathname.includes('/project_manager/') ? '/project_manager' : '/employee';
    return `${basePath}/chat/${projectId}/${action}`;
}

function getUserInitials(name) {
    if (!name) return '?';
    return name.split(' ').map(n => n[0]).join('').toUpperCase().slice(0, 2);
}

function getFileIcon(mimeType) {
    if (mimeType.startsWith('image/')) return 'fa-image';
    if (mimeType.includes('pdf')) return 'fa-file-pdf';
    if (mimeType.includes('word') || mimeType.includes('document')) return 'fa-file-word';
    if (mimeType.includes('excel') || mimeType.includes('spreadsheet')) return 'fa-file-excel';
    if (mimeType.includes('text')) return 'fa-file-alt';
    return 'fa-file';
}

function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function isOnline(userId) {
    // This could be enhanced with actual online status tracking
    return Math.random() > 0.5; // Random for demo
}

function addDateSeparator(container, date) {
    const separator = document.createElement('div');
    separator.className = 'date-separator';
    separator.innerHTML = `<span>${new Date(date).toLocaleDateString()}</span>`;
    container.appendChild(separator);
}

function scrollToBottom() {
    const messagesContainer = document.getElementById('chatMessages');
    messagesContainer.scrollTop = messagesContainer.scrollHeight;
}

function updateCharCount() {
    const messageInput = document.getElementById('messageInput');
    const charCount = document.getElementById('charCount');
    charCount.textContent = messageInput.value.length;
}

function showAttachmentPreview(attachment) {
    const preview = document.getElementById('attachmentPreview');
    const attachmentName = document.getElementById('attachmentName');
    
    attachmentName.textContent = attachment.filename;
    preview.classList.remove('d-none');
}

function removeAttachment() {
    const preview = document.getElementById('attachmentPreview');
    preview.classList.add('d-none');
    document.getElementById('fileInput').value = '';
}

/**
 * Event Listeners
 */
document.addEventListener('DOMContentLoaded', function() {
    // Initialize chat form
    const chatForm = document.getElementById('chatForm');
    if (chatForm) {
        chatForm.addEventListener('submit', function(e) {
            e.preventDefault();
            sendMessage();
        });
    }
    
    // Message input events
    const messageInput = document.getElementById('messageInput');
    if (messageInput) {
        messageInput.addEventListener('input', function() {
            updateCharCount();
            
            // Send typing indicator
            if (!isTyping && this.value.trim()) {
                isTyping = true;
                sendTyping(true);
            } else if (isTyping && !this.value.trim()) {
                isTyping = false;
                sendTyping(false);
            }
        });
    }
    
    // File input events
    const fileInput = document.getElementById('fileInput');
    if (fileInput) {
        fileInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                uploadFile(file);
            }
        });
    }
    
    // Modal events
    const chatModal = document.getElementById('projectChatModal');
    if (chatModal) {
        chatModal.addEventListener('hidden.bs.modal', function() {
            // Unsubscribe from channel
            if (window.echo && window.currentChannel) {
                window.echo.leave(`project.${window.currentChannel}`);
                window.currentChannel = null;
            }
            
            // Clear typing timeout
            if (typingTimeouts[currentProjectId]) {
                clearTimeout(typingTimeouts[currentProjectId]);
            }
            
            // Clear notification context to re-enable notifications
            window.notificationContext = null;
            
            // Note: Don't clear viewedChatMessages - they should persist to prevent duplicate notifications
            // Messages viewed in chat should remain marked as viewed to suppress future notifications
            
            currentProjectId = null;
            isTyping = false;
        });
    }
});

// Make functions globally available
window.openProjectChat = openProjectChat;
window.loadMessages = loadMessages;
window.initProjectChat = initProjectChat;
