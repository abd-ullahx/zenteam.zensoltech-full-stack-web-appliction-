<!-- Project Chat Modal -->
<div class="modal fade project-chat-modal" id="projectChatModal" tabindex="-1" aria-labelledby="projectChatModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-fullscreen-sm-down">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="projectChatModalLabel">
                    <i class="fas fa-comments me-2"></i>
                    <span id="chatProjectName">Project Chat</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <!-- Chat Messages Container -->
                <div id="chatMessages" class="chat-messages-container chat-container">
                    <div class="text-center text-muted p-4">
                        <i class="fas fa-spinner fa-spin mb-2"></i>
                        <p>Loading messages...</p>
                    </div>
                </div>
                
                <!-- Typing Indicator -->
                <div id="typingIndicator" class="typing-indicator px-3 py-2 d-none">
                    <small class="text-muted">
                        <i class="fas fa-ellipsis-h"></i> 
                        <span id="typingUser">Someone</span> is typing...
                    </small>
                </div>
            </div>
            
            <!-- Chat Input Form -->
            <div class="modal-footer bg-light p-3">
                <form id="chatForm" class="w-100">
                    <input type="hidden" id="chatProjectId" name="project_id">
                    
                    <!-- File Attachment Preview -->
                    <div id="attachmentPreview" class="mb-2 d-none">
                        <div class="d-flex align-items-center justify-content-between bg-white border rounded p-2">
                            <small class="text-muted">
                                <i class="fas fa-paperclip me-1"></i>
                                <span id="attachmentName">file.pdf</span>
                            </small>
                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeAttachment()">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="input-group">
                        <input type="file" id="fileInput" class="d-none" accept="image/*,.pdf,.doc,.docx,.txt,.xls,.xlsx">
                        <button type="button" class="btn btn-outline-secondary" onclick="document.getElementById('fileInput').click()" title="Attach file">
                            <i class="fas fa-paperclip"></i>
                        </button>
                        
                        <input type="text" 
                               id="messageInput" 
                               class="form-control" 
                               placeholder="Type your message..." 
                               maxlength="1000"
                               required>
                        
                        <button type="submit" class="btn btn-primary" id="sendButton">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                    
                    <div class="mt-2">
                        <small class="text-muted">
                            <span id="charCount">0</span>/1000 characters
                        </small>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.chat-messages-container {
    padding: 1rem;
    height: 400px;
    overflow-y: auto;
    background: #f8f9fa;
}

.chat-message {
    margin-bottom: 1rem;
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
}

.chat-message.sent {
    flex-direction: row-reverse;
}

.chat-message.sent .message-content {
    background: #007bff;
    color: white;
}

.chat-message.received .message-content {
    background: white;
    color: #333;
}

.message-content {
    max-width: 70%;
    padding: 0.75rem 1rem;
    border-radius: 1rem;
    box-shadow: 0 1px 2px rgba(0,0,0,0.1);
}

.message-info {
    font-size: 0.75rem;
    opacity: 0.7;
    margin-top: 0.25rem;
}

.message-attachment {
    margin-top: 0.5rem;
}

.attachment-item {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem;
    background: rgba(0,0,0,0.05);
    border-radius: 0.5rem;
    text-decoration: none;
    color: inherit;
    font-size: 0.875rem;
}

.attachment-item:hover {
    background: rgba(0,0,0,0.1);
    text-decoration: none;
    color: inherit;
}

.typing-indicator {
    border-top: 1px solid #dee2e6;
    background: white;
}

.date-separator {
    text-align: center;
    margin: 1.5rem 0;
    position: relative;
}

.date-separator::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 0;
    right: 0;
    height: 1px;
    background: #dee2e6;
}

.date-separator span {
    background: #f8f9fa;
    padding: 0.25rem 0.75rem;
    border-radius: 1rem;
    font-size: 0.75rem;
    color: #6c757d;
    position: relative;
    z-index: 1;
}

.online-indicator {
    width: 8px;
    height: 8px;
    background: #28a745;
    border-radius: 50%;
    border: 2px solid white;
    position: absolute;
    bottom: 0;
    right: 0;
}

.chat-avatar {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: #007bff;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 0.875rem;
    position: relative;
}

.chat-avatar.sent {
    background: #6c757d;
}

/* Mobile responsive fixes */
@media (max-width: 576px) {
    .project-chat-modal .modal-dialog {
        margin: 0 !important;
        padding: 0 !important;
    }
    
    .message-content {
        max-width: 85%;
    }
    
    .chat-messages-container {
        height: calc(100vh - 180px) !important;
        max-height: none !important;
    }
}
</style>
