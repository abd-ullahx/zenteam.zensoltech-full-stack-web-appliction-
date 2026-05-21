<!-- Project Chat Modal -->
<div class="modal fade project-chat-modal" id="projectChatModal" tabindex="-1" aria-labelledby="projectChatModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-fullscreen-sm-down">
        <div class="modal-content border-0 shadow-lg overflow-hidden pro-radius">
            <!-- Header: Premium Dark Gradient -->
            <div class="modal-header bg-gradient-dark text-white border-0 py-3 px-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="chat-header-icon bg-white bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                        <i class="fas fa-comments fs-5"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-800 mb-0" id="chatProjectName">Project Intelligence</h5>
                        <div class="d-flex align-items-center gap-2">
                            <span class="status-dot dot-active"></span>
                            <small class="text-white text-opacity-75 smaller">Live Collaboration</small>
                        </div>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-0 bg-light">
                <!-- Chat Messages Container: Sleek Scrollable Area -->
                <div id="chatMessages" class="chat-messages-container p-4">
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary opacity-25" role="status">
                            <span class="visually-hidden">Loading intelligence...</span>
                        </div>
                    </div>
                </div>
                
                <!-- Typing Indicator: Subtle & Modern -->
                <div id="typingIndicator" class="typing-indicator px-4 py-2 d-none">
                    <div class="d-flex align-items-center gap-2">
                        <div class="typing-dots">
                            <span></span><span></span><span></span>
                        </div>
                        <small class="text-muted smaller"><span id="typingUser" class="fw-bold">Someone</span> is typing</small>
                    </div>
                </div>
            </div>
            
            <!-- Chat Input Area: Professional & Clean -->
            <div class="modal-footer border-0 bg-white p-3 shadow-top">
                <form id="chatForm" class="w-100">
                    <input type="hidden" id="chatProjectId" name="project_id">
                    
                    <!-- File Attachment Preview -->
                    <div id="attachmentPreview" class="mb-2 d-none">
                        <div class="d-flex align-items-center justify-content-between bg-light border-pro rounded-3 p-2">
                            <div class="d-flex align-items-center gap-2">
                                <i class="fas fa-paperclip text-primary"></i>
                                <span id="attachmentName" class="smaller fw-semibold text-dark">file.pdf</span>
                            </div>
                            <button type="button" class="btn-close smaller" onclick="removeAttachment()"></button>
                        </div>
                    </div>
                    
                    <div class="input-group gap-2 p-1 bg-light rounded-pill border">
                        <input type="file" id="fileInput" class="d-none" accept="image/*,.pdf,.doc,.docx,.txt,.xls,.xlsx">
                        <button type="button" class="btn btn-icon-only text-muted hover-primary transition-all rounded-circle" onclick="document.getElementById('fileInput').click()" title="Attach Asset">
                            <i class="fas fa-paperclip"></i>
                        </button>
                        
                        <input type="text" 
                               id="messageInput" 
                               class="form-control border-0 bg-transparent py-2 px-1" 
                               placeholder="Type your message..." 
                               maxlength="1000"
                               autocomplete="off"
                               required>
                        
                        <button type="submit" class="btn btn-primary rounded-circle d-flex align-items-center justify-content-center" id="sendButton" style="width: 40px; height: 40px;">
                            <i class="fas fa-paper-plane smaller"></i>
                        </button>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center mt-2 px-2">
                        <div class="smaller text-muted">
                            <i class="fas fa-info-circle me-1"></i> Press Enter to send
                        </div>
                        <small class="text-muted smaller">
                            <span id="charCount">0</span>/1000
                        </small>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
/* Professional Chat Aesthetics */
.bg-gradient-dark {
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
}

.chat-messages-container {
    height: 480px;
    overflow-y: auto;
    background: #f1f5f9;
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
    scroll-behavior: smooth;
}

/* Custom Scrollbar */
.chat-messages-container::-webkit-scrollbar {
    width: 6px;
}
.chat-messages-container::-webkit-scrollbar-track {
    background: transparent;
}
.chat-messages-container::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 10px;
}

/* Message Bubble Geometry */
.chat-message {
    display: flex;
    max-width: 85%;
    gap: 0.75rem;
    animation: pro-fade-in 0.3s ease;
}

.chat-message.sent {
    align-self: flex-end;
    flex-direction: row-reverse;
}

.chat-message.received {
    align-self: flex-start;
}

/* Avatar Wrapper */
.chat-avatar-wrapper {
    width: 36px;
    height: 36px;
    flex-shrink: 0;
    position: relative;
}

/* Avatar - Photo */
.chat-avatar-img {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    object-fit: cover;
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
    display: block;
}

/* Avatar - Initials Fallback */
.chat-avatar {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: white;
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 0.8rem;
    flex-shrink: 0;
}

.sent .chat-avatar,
.sent .chat-avatar-fallback {
    background: #e2e8f0;
    color: #475569;
}

.received .chat-avatar,
.received .chat-avatar-fallback {
    background: #3b82f6;
    color: white;
}

/* Bubble Content */
.message-bubble {
    padding: 0.85rem 1.15rem;
    border-radius: 1.25rem;
    font-size: 0.95rem;
    line-height: 1.5;
    position: relative;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
}

.sent .message-bubble {
    background: #3b82f6;
    color: white;
    border-bottom-right-radius: 0.25rem;
}

.received .message-bubble {
    background: white;
    color: #1e293b;
    border-bottom-left-radius: 0.25rem;
}

/* Meta Information */
.message-meta {
    display: flex;
    align-items: baseline;
    gap: 0.5rem;
}

.sent .message-meta {
    justify-content: flex-end;
}

.received .message-meta {
    justify-content: flex-start;
}

.sender-name {
    font-size: 0.8rem;
    font-weight: 700;
}

.message-time {
    font-size: 0.65rem;
    color: #94a3b8;
}

/* Typing Animation */
.typing-dots span {
    width: 4px;
    height: 4px;
    background: #94a3b8;
    border-radius: 50%;
    display: inline-block;
    animation: typing 1.4s infinite ease-in-out both;
    margin: 0 1px;
}

.typing-dots span:nth-child(1) { animation-delay: -0.32s; }
.typing-dots span:nth-child(2) { animation-delay: -0.16s; }

@keyframes typing {
    0%, 80%, 100% { transform: scale(0); }
    40% { transform: scale(1.0); }
}

.shadow-top {
    box-shadow: 0 -10px 20px -10px rgba(0,0,0,0.1);
}

.btn-icon-only {
    background: none;
    border: none;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Date Separator */
.chat-date-sep {
    text-align: center;
    margin: 1.5rem 0;
    position: relative;
}
.chat-date-sep::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 0;
    right: 0;
    height: 1px;
    background: #e2e8f0;
}
.chat-date-sep span {
    background: #f1f5f9;
    padding: 0.25rem 0.75rem;
    border-radius: 100px;
    font-size: 0.7rem;
    font-weight: 700;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    position: relative;
    z-index: 1;
}

@media (max-width: 576px) {
    .chat-messages-container {
        height: calc(100vh - 200px);
    }
}
</style>

