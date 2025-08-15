
<?php
require_once '../config/config.php';
requireLogin();

// Get chat sessions for initial load
$sessionsQuery = "
    SELECT cs.*, 
           (SELECT COUNT(*) FROM chat_messages cm WHERE cm.session_id = cs.session_id) as message_count,
           (SELECT COUNT(*) FROM chat_messages cm WHERE cm.session_id = cs.session_id AND cm.sender_type = 'visitor' AND cm.is_read = 0) as unread_count,
           (SELECT cm.message FROM chat_messages cm WHERE cm.session_id = cs.session_id ORDER BY cm.created_at DESC LIMIT 1) as last_message,
           (SELECT cm.created_at FROM chat_messages cm WHERE cm.session_id = cs.session_id ORDER BY cm.created_at DESC LIMIT 1) as last_message_time
    FROM chat_sessions cs 
    WHERE cs.status = 'active' 
    ORDER BY cs.updated_at DESC
";
$sessions = $db->query($sessionsQuery);

// Get selected session messages for initial load
$selectedSessionId = $_GET['session'] ?? '';
$initialMessages = [];
$sessionInfo = null;
if ($selectedSessionId) {
    $stmt = $db->prepare("SELECT * FROM chat_messages WHERE session_id = ? ORDER BY created_at ASC");
    $stmt->bind_param("s", $selectedSessionId);
    $stmt->execute();
    $messagesResult = $stmt->get_result();
    while ($row = $messagesResult->fetch_assoc()) {
        $initialMessages[] = $row;
    }
    
    $stmt = $db->prepare("SELECT * FROM chat_sessions WHERE session_id = ?");
    $stmt->bind_param("s", $selectedSessionId);
    $stmt->execute();
    $sessionInfo = $stmt->get_result()->fetch_assoc();

    // Mark messages as read on load
    $stmt = $db->prepare("UPDATE chat_messages SET is_read = 1 WHERE session_id = ? AND sender_type = 'visitor'");
    $stmt->bind_param("s", $selectedSessionId);
    $stmt->execute();
}

$pageTitle = 'Live Chat';
include 'includes/header.php';
?>

<!-- Chat Management Content -->
<div id="chat-page" class="container-fluid" data-admin-name="<?php echo htmlspecialchars($_SESSION['admin_name']); ?>" data-admin-id="<?php echo htmlspecialchars($_SESSION['admin_id']); ?>">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Live Chat</h1>
    </div>
    
    <div class="row" style="height: calc(100vh - 200px);">
        <!-- Chat Sessions List -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Sesi Chat Aktif</h6>
                    <small class="text-muted">Kelola percakapan dengan pengunjung</small>
                </div>
                
                <div class="card-body p-0" style="overflow-y: auto;">
                    <div id="chat-session-list">
                        <?php if ($sessions && $sessions->num_rows > 0): ?>
                            <?php while ($session = $sessions->fetch_assoc()): ?>
                            <a href="?session=<?php echo $session['session_id']; ?>" 
                               class="d-block p-3 border-bottom text-decoration-none <?php echo $selectedSessionId === $session['session_id'] ? 'bg-primary bg-opacity-10' : ''; ?>"
                               data-session-id="<?php echo $session['session_id']; ?>">
                                <div class="d-flex align-items-start">
                                    <div class="flex-shrink-0">
                                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                            <i class="fas fa-user"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3 min-width-0">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <h6 class="mb-0 text-truncate"><?php echo htmlspecialchars($session['visitor_name'] ?: 'Pengunjung'); ?></h6>
                                            <?php if ($session['unread_count'] > 0): ?>
                                            <span class="badge bg-danger unread-count"><?php echo $session['unread_count']; ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <p class="text-muted small mb-1 text-truncate">
                                            <?php echo htmlspecialchars($session['visitor_whatsapp'] ?: 'WhatsApp tidak tersedia'); ?>
                                        </p>
                                        <?php if ($session['last_message']): ?>
                                        <p class="text-muted small mb-1 text-truncate last-message">
                                            <?php echo htmlspecialchars(substr($session['last_message'], 0, 50)) . (strlen($session['last_message']) > 50 ? '...' : ''); ?>
                                        </p>
                                        <?php endif; ?>
                                        <p class="text-muted small mb-0 last-message-time">
                                            <?php echo $session['last_message_time'] ? timeAgo($session['last_message_time']) : timeAgo($session['created_at']); ?>
                                        </p>
                                    </div>
                                </div>
                            </a>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div class="p-4 text-center text-muted" id="no-active-sessions">
                                <i class="fas fa-comments fa-3x text-muted mb-3"></i>
                                <p>Belum ada sesi chat aktif</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Chat Messages -->
        <div class="col-lg-8">
            <div class="card shadow h-100">
                <div id="chat-area" class="d-flex flex-column h-100" style="<?php echo ($selectedSessionId && isset($sessionInfo)) ? 'display: flex !important;' : 'display: none !important;'; ?>">
                    <!-- Chat Header -->
                    <div class="card-header py-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 id="chat-visitor-name" class="m-0 font-weight-bold text-gray-800">
                                    <?php echo htmlspecialchars($sessionInfo['visitor_name'] ?? 'Pengunjung'); ?>
                                </h6>
                                <small id="chat-visitor-whatsapp" class="text-muted">
                                    <?php echo htmlspecialchars($sessionInfo['visitor_whatsapp'] ?? 'WhatsApp tidak tersedia'); ?>
                                </small>
                            </div>
                            <button id="close-session-btn" class="btn btn-danger btn-sm">
                                <i class="fas fa-times me-1"></i>Tutup Sesi
                            </button>
                        </div>
                    </div>
                    
                    <!-- Messages Area -->
                    <div class="card-body flex-grow-1 p-3" style="overflow-y: auto; max-height: 400px;" id="chat-messages-area">
                        <?php if (!empty($initialMessages)): ?>
                            <?php foreach ($initialMessages as $msg): ?>
                            <div class="d-flex mb-3 <?php echo $msg['sender_type'] === 'admin' ? 'justify-content-end' : 'justify-content-start'; ?>" data-message-id="<?php echo $msg['id']; ?>">
                                <div style="max-width: 70%;">
                                    <div class="p-3 rounded-3 <?php echo $msg['sender_type'] === 'admin' ? 'bg-primary text-white' : 'bg-light text-dark border'; ?>">
                                        <p class="mb-0"><?php echo nl2br(htmlspecialchars($msg['message'])); ?></p>
                                    </div>
                                    <div class="text-muted small mt-1 <?php echo $msg['sender_type'] === 'admin' ? 'text-end' : 'text-start'; ?>">
                                        <strong><?php echo htmlspecialchars($msg['sender_name'] ?: ($msg['sender_type'] === 'admin' ? 'Administrator' : 'Pengunjung')); ?></strong> • 
                                        <?php echo date('H:i', strtotime($msg['created_at'])); ?>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center text-muted py-4" id="no-messages">
                                <i class="fas fa-comments fa-2x mb-2"></i>
                                <p>Belum ada pesan dalam percakapan ini</p>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Reply Form -->
                    <div class="card-footer">
                        <form id="reply-form" class="d-flex gap-2">
                            <div class="flex-grow-1">
                                <textarea name="message" rows="2" placeholder="Ketik balasan Anda..." 
                                          class="form-control" required style="resize: none;"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane me-1"></i>Kirim
                            </button>
                        </form>
                    </div>
                </div>
                
                <!-- No Session Selected -->
                <div id="no-session-selected" class="d-flex align-items-center justify-content-center h-100" style="<?php echo ($selectedSessionId && isset($sessionInfo)) ? 'display: none !important;' : 'display: flex !important;'; ?>">
                    <div class="text-center text-muted">
                        <i class="fas fa-comments fa-4x text-muted mb-3"></i>
                        <h5 class="text-muted">Pilih Sesi Chat</h5>
                        <p class="text-muted">Pilih sesi chat dari daftar di sebelah kiri untuk mulai berinteraksi</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="<?php echo SITE_URL; ?>/assets/js/admin.js"></script>

<style>
.min-width-0 {
    min-width: 0;
}

#chat-messages-area {
    scrollbar-width: thin;
    scrollbar-color: #ccc transparent;
    padding: 1rem !important;
    background: #f8f9fa;
}

#chat-messages-area::-webkit-scrollbar {
    width: 6px;
}

#chat-messages-area::-webkit-scrollbar-track {
    background: transparent;
}

#chat-messages-area::-webkit-scrollbar-thumb {
    background-color: #ccc;
    border-radius: 3px;
}

#chat-messages-area .d-flex {
    margin-bottom: 1rem !important;
}

#chat-messages-area .bg-primary {
    background: linear-gradient(135deg, #4e73df 0%, #224abe 100%) !important;
    box-shadow: 0 2px 4px rgba(78, 115, 223, 0.3);
}

#chat-messages-area .bg-light {
    background: white !important;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.chat-bubble-admin {
    background-color: var(--bs-primary);
    color: white;
}

.chat-bubble-visitor {
    background-color: var(--bs-light);
    color: var(--bs-dark);
}

.unread-count {
    font-size: 0.7rem;
    min-width: 18px;
    height: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
}
</style>

<?php include 'includes/footer.php'; ?>
