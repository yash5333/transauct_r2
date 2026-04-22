<?php
require 'includes/db.php';
requireLogin();
$uid=uid();
$conn->query("UPDATE notifications SET is_read=1 WHERE user_id=$uid");
$notifs=$conn->query("SELECT * FROM notifications WHERE user_id=$uid ORDER BY created_at DESC LIMIT 50");
include 'includes/header.php';
?>
<div class="container page" style="max-width:680px;margin:0 auto">
    <div class="page-header"><div class="page-title">&#128276; Notifications</div><div class="page-sub">All your recent activity</div></div>
    <?php if($notifs->num_rows===0): ?>
    <div class="empty"><div class="empty-icon">&#128276;</div><div class="empty-title">No notifications yet</div></div>
    <?php else: while($n=$notifs->fetch_assoc()): ?>
    <div style="display:flex;gap:14px;align-items:flex-start;padding:14px;background:var(--surface);border:1px solid var(--border);border-radius:var(--r);margin-bottom:8px">
        <div style="font-size:22px;flex-shrink:0">
            <?=['new_bid'=>'&#128296;','bid_accepted'=>'&#9989;','payment'=>'&#128179;','new_listing'=>'&#128203;'][$n['type']]??'&#128227;'?>
        </div>
        <div style="flex:1">
            <div style="font-size:14px;font-weight:500"><?=htmlspecialchars($n['message'])?></div>
            <div style="font-size:12px;color:var(--text3);margin-top:3px"><?=date('d M Y, h:i A',strtotime($n['created_at']))?></div>
        </div>
        <?php if($n['link']): ?><a href="<?=$n['link']?>" class="btn btn-ghost btn-sm">View &rarr;</a><?php endif; ?>
    </div>
    <?php endwhile; endif; ?>
</div>
<?php include 'includes/footer.php'; ?>
