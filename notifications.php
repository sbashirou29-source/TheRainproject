<?php
require_once 'confi.php';

try {
    // Fetch all notifications - newest first
    $notifications = $pdo->query("SELECT * FROM notifications ORDER BY created_at DESC LIMIT 20")->fetchAll(PDO::FETCH_ASSOC);

    // Count unread notifications where status is 'unread'
    $unread_count = $pdo->query("SELECT COUNT(*) FROM notifications WHERE status = 'unread'")->fetchColumn();
} catch (PDOException $e) {
    $notifications = [];
    $unread_count = 0;
    $error_msg = htmlspecialchars($e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <style>
        .notif-container { max-width: 900px; margin: 20px auto; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .notif-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .notif-title { font-size: 24px; font-weight: 700; color: #1f2937; margin: 0; }
        .notif-subtitle { font-size: 14px; color: #6b7280; margin-top: 4px; }
        
        .btn-read-all { 
            background: none; border: none; font-size: 14px; font-weight: 600; 
            color: #dc2626; cursor: pointer; transition: 0.2s; padding: 0;
        }
        .btn-read-all:hover { color: #b91c1c; text-decoration: underline; }

        .notif-card {
            background: #ffffff; padding: 20px; border-radius: 12px; margin-bottom: 15px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1); border-left: 5px solid #3b82f6;
            display: flex; gap: 15px; align-items: flex-start; transition: transform 0.2s;
        }
        .notif-card:hover { transform: translateY(-2px); box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .notif-card.is-read { opacity: 0.7; }
        
        /* Notification Types */
        .notif-success { border-left-color: #10b981; }
        .notif-warning { border-left-color: #f59e0b; }
        .notif-error { border-left-color: #ef4444; }
        .notif-info { border-left-color: #3b82f6; }

        .notif-icon {
            width: 40px; height: 40px; border-radius: 8px; flex-shrink: 0;
            display: flex; align-items: center; justify-content: center; font-size: 18px;
        }
        .icon-success { color: #10b981; background: #ecfdf5; }
        .icon-warning { color: #f59e0b; background: #fffbeb; }
        .icon-error { color: #ef4444; background: #fef2f2; }
        .icon-info { color: #3b82f6; background: #eff6ff; }

        .notif-content { flex-grow: 1; }
        .notif-top { display: flex; justify-content: space-between; align-items: center; }
        .notif-name { font-weight: 700; color: #111827; margin: 0; }
        .notif-time { font-size: 11px; font-weight: 700; color: #9ca3af; text-transform: uppercase; }
        .notif-desc { font-size: 14px; color: #4b5563; margin-top: 5px; line-height: 1.4; }

        .unread-dot { width: 10px; height: 10px; background: #ef4444; border-radius: 50%; margin-top: 5px; }
        
        .empty-state { background: #fff; border-radius: 16px; padding: 60px; text-align: center; border: 1px solid #e5e7eb; }
        .empty-icon { font-size: 40px; color: #d1d5db; margin-bottom: 15px; }

        @media (max-width: 600px) {
            .notif-card { flex-direction: column; gap: 10px; }
            .notif-top { flex-direction: column; align-items: flex-start; gap: 4px; }
        }
    </style>
</head>
<body>

<div class="notif-container">
    <?php if (isset($error_msg)): ?>
        <div style="background: #fef2f2; color: #991b1b; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <strong>Error:</strong> <?= $error_msg ?>
        </div>
    <?php endif; ?>

    <div class="notif-header">
        <div>
            <h1 class="notif-title">Notifications</h1>
            <p class="notif-subtitle">You have <strong><?= (int)$unread_count ?></strong> unread alerts</p>
        </div>
        <button onclick="markAllAsRead()" class="btn-read-all">Mark all as read</button>
    </div>

    <?php if (empty($notifications)): ?>
        <div class="empty-state">
            <div class="empty-icon"><i class="fas fa-bell-slash"></i></div>
            <h3 style="color: #1f2937; margin: 0;">All caught up!</h3>
            <p style="color: #6b7280;">No new notifications at the moment.</p>
        </div>
    <?php else: ?>
        <div class="notif-list">
            <?php foreach ($notifications as $note): 
                $isRead = ($note['status'] === 'read');
                $typeClass = "notif-info";
                $iconClass = "icon-info";
                $icon = "fa-info-circle";

                if ($note['type'] === 'success') {
                    $typeClass = "notif-success"; $iconClass = "icon-success"; $icon = "fa-check-circle";
                } elseif ($note['type'] === 'warning') {
                    $typeClass = "notif-warning"; $iconClass = "icon-warning"; $icon = "fa-exclamation-triangle";
                } elseif ($note['type'] === 'error') {
                    $typeClass = "notif-error"; $iconClass = "icon-error"; $icon = "fa-times-circle";
                }
            ?>
                <div class="notif-card <?= $typeClass ?> <?= $isRead ? 'is-read' : '' ?>">
                    <div class="notif-icon <?= $iconClass ?>">
                        <i class="fas <?= $icon ?>"></i>
                    </div>
                    <div class="notif-content">
                        <div class="notif-top">
                            <h4 class="notif-name"><?= htmlspecialchars($note['title']) ?></h4>
                            <span class="notif-time"><?= date('M d, H:i', strtotime($note['created_at'])) ?></span>
                        </div>
                        <p class="notif-desc"><?= htmlspecialchars($note['message']) ?></p>
                    </div>
                    <?php if (!$isRead): ?>
                        <div class="unread-dot"></div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script>
async function markAllAsRead() {
    if (!confirm('Mark all notifications as read?')) return;
    try {
        const response = await fetch('mark_notifications_read.php');
        if (response.ok) {
            location.reload(); 
        }
    } catch (err) {
        console.error('Failed to update notifications');
    }
}
</script>

</body>
</html>
