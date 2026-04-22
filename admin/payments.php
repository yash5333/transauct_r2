<?php
require '../includes/db.php';
requireRole('admin');
if(isset($_GET['action'])&&$_GET['action']==='confirm'&&isset($_GET['id'])){
    $id=intval($_GET['id']);
    $conn->query("UPDATE payments SET status='confirmed',confirmed_at=NOW() WHERE id=$id");
    $p=$conn->query("SELECT p.*,a.title FROM payments p JOIN auctions a ON a.id=p.auction_id WHERE p.id=$id")->fetch_assoc();
    addNotification($conn,$p['buyer_id'],'payment_confirmed','Payment confirmed for: '.$p['title'],'/my_bids.php');
    header('Location: payments.php?status=pending');exit;
}
$filter=$_GET['status']??'pending';
$where=$filter!=='all'?"WHERE p.status='$filter'":'';
$payments=$conn->query("SELECT p.*,u.name buyer_name,a.title auction_title,a.type auction_type FROM payments p JOIN users u ON u.id=p.buyer_id JOIN auctions a ON a.id=p.auction_id $where ORDER BY p.created_at DESC");
include '../includes/header.php';
?>
<div class="container page">
    <div class="page-header" style="display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:12px">
        <div><div class="page-title">&#128179; Payments</div><div class="page-sub">Confirm payment receipt from buyers</div></div>
        <a href="index.php" class="btn btn-outline btn-sm">&larr; Dashboard</a>
    </div>
    <div style="display:flex;gap:6px;margin-bottom:1rem">
        <?php foreach(['pending','confirmed','all'] as $s): ?>
        <a href="?status=<?=$s?>" class="btn btn-sm <?=$filter===$s?'btn-primary':'btn-outline'?>"><?=ucfirst($s)?></a>
        <?php endforeach; ?>
    </div>
    <?php if($payments->num_rows===0): ?><div class="empty"><div class="empty-icon">&#128179;</div><div class="empty-title">No <?=$filter?> payments</div></div>
    <?php else: ?>
    <div style="display:flex;flex-direction:column;gap:10px">
    <?php while($p=$payments->fetch_assoc()): ?>
    <div class="card">
        <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:16px;flex-wrap:wrap">
            <div style="flex:1">
                <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:6px">
                    <span class="badge b-<?=$p['auction_type']?>"><?=ucfirst($p['auction_type'])?></span>
                    <span class="badge b-<?=$p['status']==='confirmed'?'active':'pending'?>"><?=ucfirst($p['status'])?></span>
                    <span class="badge b-purple"><?=str_replace('_',' ',ucfirst($p['method']))?></span>
                </div>
                <div style="font-family:'Syne',sans-serif;font-weight:700;font-size:15px"><?=htmlspecialchars($p['auction_title'])?></div>
                <div style="font-size:13px;color:var(--text2);margin-top:4px">
                    Buyer: <strong><?=htmlspecialchars($p['buyer_name'])?></strong> &middot; Submitted: <?=date('d M Y, h:i A',strtotime($p['created_at']))?>
                    <?php if($p['reference']): ?> &middot; Ref: <code style="font-family:'JetBrains Mono',monospace;font-size:12px"><?=htmlspecialchars($p['reference'])?></code><?php endif; ?>
                </div>
                <?php if($p['notes']): ?><div style="font-size:13px;color:var(--text3);margin-top:4px">&#128221; <?=htmlspecialchars($p['notes'])?></div><?php endif; ?>
                <?php if($p['confirmed_at']): ?><div style="font-size:12px;color:var(--green);margin-top:4px">&#9989; Confirmed: <?=date('d M Y, h:i A',strtotime($p['confirmed_at']))?></div><?php endif; ?>
            </div>
            <div style="text-align:right">
                <div style="font-family:'JetBrains Mono',monospace;font-size:24px;font-weight:500;color:var(--green)"><?=fp($p['amount'])?></div>
                <?php if($p['status']==='pending'): ?>
                <a href="?action=confirm&id=<?=$p['id']?>" class="btn btn-success btn-sm" style="margin-top:8px" onclick="return confirm('Confirm this payment?')">✓ Confirm Receipt</a>
                <?php else: ?><div style="font-size:13px;color:var(--green);margin-top:6px">&#9989; Confirmed</div><?php endif; ?>
            </div>
        </div>
    </div>
    <?php endwhile; ?>
    </div>
    <?php endif; ?>
</div>
<?php include '../includes/footer.php'; ?>
