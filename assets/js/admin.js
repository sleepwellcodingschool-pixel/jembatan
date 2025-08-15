
// Admin panel JavaScript functionality

// Global variables
let currentSessionId = null;
let chatPolling = null;
let lastMessageId = 0;

// Initialize admin functionality
document.addEventListener('DOMContentLoaded', function() {
    // Initialize sidebar toggle
    initializeSidebar();
    
    // Initialize chat if on chat page
    const chatPage = document.getElementById('chat-page');
    if (chatPage) {
        initializeChat();
    }
    
    // Initialize tooltips
    initializeTooltips();
    
    // Initialize file upload handlers
    initializeFileUploads();
});

// Sidebar functionality
function initializeSidebar() {
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarToggleTop = document.getElementById('sidebarToggleTop');
    
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function(e) {
            e.preventDefault();
            document.body.classList.toggle('sidebar-toggled');
            document.querySelector('.sidebar').classList.toggle('toggled');
        });
    }
    
    if (sidebarToggleTop) {
        sidebarToggleTop.addEventListener('click', function(e) {
            e.preventDefault();
            document.body.classList.toggle('sidebar-toggled');
            document.querySelector('.sidebar').classList.toggle('toggled');
        });
    }
    
    // Close sidebar on mobile when clicking outside
    document.addEventListener('click', function(e) {
        if (window.innerWidth < 768) {
            const sidebar = document.querySelector('.sidebar');
            const sidebarToggle = document.getElementById('sidebarToggleTop');
            
            if (sidebar && !sidebar.contains(e.target) && e.target !== sidebarToggle && !sidebarToggle.contains(e.target)) {
                document.body.classList.add('sidebar-toggled');
                sidebar.classList.add('toggled');
            }
        }
    });
}

// Chat functionality
function initializeChat() {
    const chatPage = document.getElementById('chat-page');
    const adminName = chatPage.dataset.adminName;
    const adminId = chatPage.dataset.adminId;
    
    // Get current session from URL
    const urlParams = new URLSearchParams(window.location.search);
    currentSessionId = urlParams.get('session');
    
    if (currentSessionId) {
        startChatPolling();
        markMessagesAsRead(currentSessionId);
    }
    
    // Handle reply form
    const replyForm = document.getElementById('reply-form');
    if (replyForm) {
        replyForm.addEventListener('submit', function(e) {
            e.preventDefault();
            sendAdminMessage(this, adminName, adminId);
        });
    }
    
    // Handle close session button
    const closeSessionBtn = document.getElementById('close-session-btn');
    if (closeSessionBtn) {
        closeSessionBtn.addEventListener('click', function() {
            closeSession(currentSessionId);
        });
    }
    
    // Poll for new sessions every 10 seconds
    setInterval(updateSessionList, 10000);
}

function startChatPolling() {
    if (chatPolling) {
        clearInterval(chatPolling);
    }
    
    // Poll for new messages every 2 seconds
    chatPolling = setInterval(function() {
        if (currentSessionId) {
            fetchNewMessages(currentSessionId);
        }
    }, 2000);
}

function sendAdminMessage(form, adminName, adminId) {
    const messageInput = form.querySelector('textarea[name="message"]');
    const message = messageInput.value.trim();
    
    if (!message || !currentSessionId) return;
    
    const formData = new FormData();
    formData.append('action', 'send_message');
    formData.append('session_id', currentSessionId);
    formData.append('message', message);
    formData.append('sender_name', adminName);
    formData.append('sender_type', 'admin');
    formData.append('admin_id', adminId);
    
    fetch('../api/chat.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            messageInput.value = '';
            // Don't add message here - let it be added by the polling function
            // to avoid duplicates and ensure proper message ordering
        } else {
            showNotification('Gagal mengirim pesan: ' + (data.message || 'Unknown error'), 'error');
        }
    })
    .catch(error => {
        console.error('Error sending message:', error);
        showNotification('Gagal mengirim pesan', 'error');
    });
}

function fetchNewMessages(sessionId) {
    fetch(`../api/chat.php?action=get_messages&session_id=${sessionId}&last_message_id=${lastMessageId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data.length > 0) {
                data.data.forEach(message => {
                    addMessageToChat(message);
                    if (parseInt(message.id) > lastMessageId) {
                        lastMessageId = parseInt(message.id);
                    }
                });
            }
        })
        .catch(error => {
            console.error('Error fetching messages:', error);
        });
}

function addMessageToChat(messageData) {
    const messagesArea = document.getElementById('chat-messages-area');
    if (!messagesArea) return;
    
    // Check if message already exists to prevent duplicates
    const existingMessages = messagesArea.querySelectorAll('[data-message-id]');
    for (let msg of existingMessages) {
        if (msg.dataset.messageId === (messageData.id || '').toString()) {
            return; // Message already exists
        }
    }
    
    // Remove "no messages" placeholder if it exists
    const noMessages = messagesArea.querySelector('#no-messages');
    if (noMessages) {
        noMessages.remove();
    }
    
    const messageDiv = document.createElement('div');
    messageDiv.className = `d-flex mb-3 ${messageData.sender_type === 'admin' ? 'justify-content-end' : 'justify-content-start'}`;
    messageDiv.setAttribute('data-message-id', messageData.id || Date.now());
    
    messageDiv.innerHTML = `
        <div style="max-width: 70%;">
            <div class="p-3 rounded-3 ${messageData.sender_type === 'admin' ? 'bg-primary text-white' : 'bg-light text-dark border'}">
                <p class="mb-0">${escapeHtml(messageData.message).replace(/\n/g, '<br>')}</p>
            </div>
            <div class="text-muted small mt-1 ${messageData.sender_type === 'admin' ? 'text-end' : 'text-start'}">
                <strong>${escapeHtml(messageData.sender_name || (messageData.sender_type === 'admin' ? 'Administrator' : 'Pengunjung'))}</strong> • 
                ${formatTime(messageData.created_at)}
            </div>
        </div>
    `;
    
    messagesArea.appendChild(messageDiv);
    messagesArea.scrollTop = messagesArea.scrollHeight;
}

function markMessagesAsRead(sessionId) {
    fetch('../api/chat.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `action=mark_read&session_id=${sessionId}`
    });
}

function closeSession(sessionId) {
    if (confirm('Yakin ingin menutup sesi chat ini?')) {
        fetch('../api/chat.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `action=close_session&session_id=${sessionId}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.href = 'chat.php';
            } else {
                showNotification('Gagal menutup sesi', 'error');
            }
        })
        .catch(error => {
            console.error('Error closing session:', error);
            showNotification('Gagal menutup sesi', 'error');
        });
    }
}

function updateSessionList() {
    fetch('../api/chat.php?action=get_sessions')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const sessionList = document.getElementById('chat-session-list');
                if (sessionList) {
                    // Update session list UI here
                    updateSessionListUI(data.data);
                }
            }
        })
        .catch(error => {
            console.error('Error updating session list:', error);
        });
}

function updateSessionListUI(sessions) {
    const sessionList = document.getElementById('chat-session-list');
    if (!sessionList) return;
    
    if (sessions.length === 0) {
        sessionList.innerHTML = `
            <div class="p-4 text-center text-muted" id="no-active-sessions">
                <i class="fas fa-comments fa-3x text-muted mb-3"></i>
                <p>Belum ada sesi chat aktif</p>
            </div>
        `;
        return;
    }
    
    sessionList.innerHTML = sessions.map(session => `
        <a href="?session=${session.session_id}" 
           class="d-block p-3 border-bottom text-decoration-none ${currentSessionId === session.session_id ? 'bg-primary bg-opacity-10' : ''}"
           data-session-id="${session.session_id}">
            <div class="d-flex align-items-start">
                <div class="flex-shrink-0">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        <i class="fas fa-user"></i>
                    </div>
                </div>
                <div class="flex-grow-1 ms-3 min-width-0">
                    <div class="d-flex align-items-center justify-content-between">
                        <h6 class="mb-0 text-truncate">${escapeHtml(session.visitor_name || 'Pengunjung')}</h6>
                        ${session.unread_count > 0 ? `<span class="badge bg-danger unread-count">${session.unread_count}</span>` : ''}
                    </div>
                    <p class="text-muted small mb-1 text-truncate">
                        ${escapeHtml(session.visitor_whatsapp || 'WhatsApp tidak tersedia')}
                    </p>
                    ${session.last_message ? `<p class="text-muted small mb-1 text-truncate last-message">
                        ${escapeHtml(session.last_message.substring(0, 50))}${session.last_message.length > 50 ? '...' : ''}
                    </p>` : ''}
                    <p class="text-muted small mb-0 last-message-time">
                        ${timeAgo(session.last_message_time || session.created_at)}
                    </p>
                </div>
            </div>
        </a>
    `).join('');
}

// File upload functionality
function initializeFileUploads() {
    // Handle drag and drop
    const dropzones = document.querySelectorAll('.dropzone, #dropzone');
    dropzones.forEach(dropzone => {
        dropzone.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.classList.add('border-primary', 'bg-light');
        });
        
        dropzone.addEventListener('dragleave', function(e) {
            e.preventDefault();
            this.classList.remove('border-primary', 'bg-light');
        });
        
        dropzone.addEventListener('drop', function(e) {
            e.preventDefault();
            this.classList.remove('border-primary', 'bg-light');
            
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                const fileInput = this.querySelector('input[type="file"]') || document.getElementById('fileInput');
                if (fileInput) {
                    fileInput.files = files;
                    fileInput.dispatchEvent(new Event('change'));
                }
            }
        });
    });
}

// Tooltip initialization
function initializeTooltips() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
}

// Utility functions
function escapeHtml(text) {
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return text.replace(/[&<>"']/g, function(m) { return map[m]; });
}

function formatTime(dateString) {
    const date = new Date(dateString);
    return date.toLocaleTimeString('id-ID', { 
        hour: '2-digit', 
        minute: '2-digit' 
    });
}

function timeAgo(dateString) {
    const date = new Date(dateString);
    const now = new Date();
    const diffInSeconds = Math.floor((now - date) / 1000);
    
    if (diffInSeconds < 60) return 'Baru saja';
    if (diffInSeconds < 3600) return Math.floor(diffInSeconds / 60) + ' menit lalu';
    if (diffInSeconds < 86400) return Math.floor(diffInSeconds / 3600) + ' jam lalu';
    if (diffInSeconds < 2592000) return Math.floor(diffInSeconds / 86400) + ' hari lalu';
    
    return date.toLocaleDateString('id-ID');
}

function showNotification(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = 'toast position-fixed top-0 end-0 m-3';
    toast.setAttribute('role', 'alert');
    toast.innerHTML = `
        <div class="toast-header">
            <i class="fas fa-${type === 'success' ? 'check-circle text-success' : 'exclamation-circle text-danger'} me-2"></i>
            <strong class="me-auto">${type === 'success' ? 'Berhasil' : 'Error'}</strong>
            <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
        </div>
        <div class="toast-body">${message}</div>
    `;
    
    document.body.appendChild(toast);
    const bsToast = new bootstrap.Toast(toast);
    bsToast.show();
    
    setTimeout(() => {
        toast.remove();
    }, 5000);
}

// Export newsletter
function exportNewsletter() {
    window.location.href = '../api/export-newsletter.php';
}

// Image picker functions (used in multiple pages)
let currentImageInput = null;
let imagePickerModal = null;

function openImagePicker(button) {
    currentImageInput = button.previousElementSibling;
    if (!imagePickerModal) {
        imagePickerModal = new bootstrap.Modal(document.getElementById('imagePickerModal'));
    }
    imagePickerModal.show();
    loadImages();
}

function loadImages() {
    fetch('../api/get-media.php')
        .then(response => response.json())
        .then(data => {
            const grid = document.getElementById('imagePickerGrid');
            if (!grid) return;
            
            grid.innerHTML = '';
            if (data.length === 0) {
                grid.innerHTML = '<p class="text-muted">Tidak ada gambar di galeri.</p>';
                return;
            }
            
            data.forEach(image => {
                const col = document.createElement('div');
                col.className = 'col-6 col-sm-4 col-md-3';
                const img = document.createElement('img');
                img.src = image.file_path;
                img.alt = image.original_name;
                img.className = 'img-fluid rounded border cursor-pointer';
                img.onclick = () => selectImage(image.file_path);
                col.appendChild(img);
                grid.appendChild(col);
            });
        })
        .catch(error => {
            console.error('Error loading images:', error);
        });
}

function selectImage(imageUrl) {
    if (currentImageInput) {
        currentImageInput.value = imageUrl;
        
        // Update preview if exists
        const container = currentImageInput.closest('.d-flex, .input-group').parentElement;
        const preview = container.querySelector('img');
        if (preview) {
            preview.src = imageUrl;
        }
    }
    if (imagePickerModal) {
        imagePickerModal.hide();
    }
}

// Auto-save functionality for forms
function enableAutoSave(formSelector, saveInterval = 30000) {
    const form = document.querySelector(formSelector);
    if (!form) return;
    
    const saveKey = 'autosave_' + window.location.pathname + '_' + (form.id || 'form');
    
    // Load saved data
    const savedData = localStorage.getItem(saveKey);
    if (savedData) {
        try {
            const data = JSON.parse(savedData);
            Object.keys(data).forEach(name => {
                const field = form.querySelector(`[name="${name}"]`);
                if (field && field.type !== 'file') {
                    field.value = data[name];
                }
            });
        } catch (e) {
            console.error('Error loading autosave data:', e);
        }
    }
    
    // Save data periodically
    setInterval(() => {
        const formData = new FormData(form);
        const data = {};
        for (let [key, value] of formData.entries()) {
            if (key !== 'action' && typeof value === 'string') {
                data[key] = value;
            }
        }
        localStorage.setItem(saveKey, JSON.stringify(data));
    }, saveInterval);
    
    // Clear saved data on successful submit
    form.addEventListener('submit', () => {
        localStorage.removeItem(saveKey);
    });
}

// Confirm dialogs for dangerous actions
function confirmAction(message, callback) {
    if (confirm(message)) {
        callback();
    }
}

// Bulk actions handler
function handleBulkAction(action, selectedIds) {
    if (selectedIds.length === 0) {
        showNotification('Pilih item terlebih dahulu', 'error');
        return;
    }
    
    const message = `Yakin ingin ${action} ${selectedIds.length} item yang dipilih?`;
    if (confirm(message)) {
        // Perform bulk action
        const formData = new FormData();
        formData.append('action', 'bulk_' + action);
        formData.append('ids', JSON.stringify(selectedIds));
        
        fetch(window.location.href, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification(data.message || 'Aksi berhasil dilakukan');
                setTimeout(() => window.location.reload(), 1000);
            } else {
                showNotification(data.message || 'Gagal melakukan aksi', 'error');
            }
        })
        .catch(error => {
            console.error('Error performing bulk action:', error);
            showNotification('Terjadi kesalahan', 'error');
        });
    }
}

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    // Ctrl/Cmd + S to save forms
    if ((e.ctrlKey || e.metaKey) && e.key === 's') {
        e.preventDefault();
        const submitBtn = document.querySelector('button[type="submit"], input[type="submit"]');
        if (submitBtn) {
            submitBtn.click();
        }
    }
    
    // Escape to close modals
    if (e.key === 'Escape') {
        const modals = document.querySelectorAll('.modal.show');
        modals.forEach(modal => {
            const bsModal = bootstrap.Modal.getInstance(modal);
            if (bsModal) {
                bsModal.hide();
            }
        });
    }
});
