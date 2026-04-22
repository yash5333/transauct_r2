<?php
require '../includes/db.php';
requireRole('admin');
$s=[
    'active'=>$conn->query("SELECT COUNT(*) c FROM auctions WHERE status='active'")->fetch_assoc()['c'],
    'pending_a'=>$conn->query("SELECT COUNT(*) c FROM auctions WHERE status='pending'")->fetch_assoc()['c'],
    'pending_b'=>$conn->query("SELECT COUNT(*) c FROM bids WHERE status='pending'")->fetch_assoc()['c'],
    'pending_p'=>$conn->query("SELECT COUNT(*) c FROM payments WHERE status='pending'")->fetch_assoc()['c'],
    'users'=>$conn->query("SELECT COUNT(*) c FROM users")->fetch_assoc()['c'],
    'total_bids'=>$conn->query("SELECT COUNT(*) c FROM bids")->fetch_assoc()['c'],
    'revenue'=>$conn->query("SELECT COALESCE(SUM(amount),0) c FROM payments WHERE status='confirmed'")->fetch_assoc()['c'],
    'today_bids'=>$conn->query("SELECT COUNT(*) c FROM bids WHERE DATE(created_at)=CURDATE()")->fetch_assoc()['c'],
];
$recent_bids=$conn->query("SELECT b.*,u.name buyer_name,a.title auction_title FROM bids b JOIN users u ON u.id=b.buyer_id JOIN auctions a ON a.id=b.auction_id ORDER BY b.created_at DESC LIMIT 5");
include '../includes/header.php';
?>
<div class="container page">
    <div class="page-header" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px">
        <div>
            <div class="page-title">&#9889; Admin Dashboard</div>
            <div class="page-sub">Platform overview & management</div>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
            <?php if($s['pending_a']>0): ?><a href="auctions.php?status=pending" class="btn btn-gold btn-sm">&#127991; <?=$s['pending_a']?> Listings Pending</a><?php endif; ?>
            <?php if($s['pending_b']>0): ?><a href="bids.php?status=pending" class="btn btn-primary btn-sm">&#128296; <?=$s['pending_b']?> Bids to Review</a><?php endif; ?>
            <?php if($s['pending_p']>0): ?><a href="payments.php?status=pending" class="btn btn-success btn-sm">&#128179; <?=$s['pending_p']?> Payments</a><?php endif; ?>
        </div>
    </div>

    <!-- Stats -->
    <div class="g4" style="margin-bottom:1.5rem">
        <div class="stat-card" style="--grad:linear-gradient(90deg,#6c63ff,#8b5cf6)">
            <div style="font-size:24px;margin-bottom:8px">&#127991;</div>
            <div class="stat-num"><?=$s['active']?></div>
            <div class="stat-label">Active Auctions</div>
            <?php if($s['pending_a']>0): ?><div class="stat-change" style="color:var(--gold)">+<?=$s['pending_a']?> pending</div><?php endif; ?>
        </div>
        <div class="stat-card" style="--grad:linear-gradient(90deg,#10b981,#059669)">
            <div style="font-size:24px;margin-bottom:8px">&#128296;</div>
            <div class="stat-num"><?=$s['total_bids']?></div>
            <div class="stat-label">Total Bids</div>
            <div class="stat-change stat-up">+<?=$s['today_bids']?> today</div>
        </div>
        <div class="stat-card" style="--grad:linear-gradient(90deg,#f59e0b,#ef4444)">
            <div style="font-size:24px;margin-bottom:8px">&#128179;</div>
            <div class="stat-num"><?=fp($s['revenue'])?></div>
            <div class="stat-label">Confirmed Revenue</div>
            <?php if($s['pending_p']>0): ?><div class="stat-change" style="color:var(--gold)"><?=$s['pending_p']?> pending</div><?php endif; ?>
        </div>
        <div class="stat-card" style="--grad:linear-gradient(90deg,#3b82f6,#8b5cf6)">
            <div style="font-size:24px;margin-bottom:8px">&#128101;</div>
            <div class="stat-num"><?=$s['users']?></div>
            <div class="stat-label">Registered Users</div>
        </div>
    </div>

    <div class="g2">
        <!-- Quick Nav -->
        <div>
            <div style="font-family:'Syne',sans-serif;font-weight:700;font-size:16px;margin-bottom:12px">Quick Actions</div>
            <div style="display:flex;flex-direction:column;gap:8px">
                <?php foreach([
                    ['auctions.php','&#127991;','Manage Auctions','Approve, reject, close listings',$s['pending_a'],'pending_a'],
                    ['bids.php','&#128296;','Review Bids','Accept or reject buyer bids',$s['pending_b'],'pending_b'],
                    ['payments.php','&#128179;','Confirm Payments','Verify payment submissions',$s['pending_p'],'pending_p'],
                    ['users.php','&#128101;','Manage Users','View all registered users',0,''],
                ] as [$href,$icon,$title,$sub,$count,$key]): ?>
                <a href="<?=$href?>" style="display:flex;align-items:center;gap:14px;background:var(--surface);border:1px solid var(--border);border-radius:var(--r);padding:14px;transition:.2s" onmouseover="this.style.borderColor='var(--border2)'" onmouseout="this.style.borderColor='var(--border)'">
                    <div style="font-size:26px;flex-shrink:0"><?=$icon?></div>
                    <div style="flex:1"><div style="font-weight:700;font-size:14px"><?=$title?></div><div style="font-size:12px;color:var(--text3)"><?=$sub?></div></div>
                    <?php if($count>0): ?><span class="badge b-pending"><?=$count?> pending</span><?php else: ?><span style="color:var(--text3);font-size:18px">&rarr;</span><?php endif; ?>
                </a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Recent Bids -->
        <div>
            <div style="font-family:'Syne',sans-serif;font-weight:700;font-size:16px;margin-bottom:12px">Recent Bids</div>
            <div class="card" style="padding:0;overflow:hidden">
            <?php while($b=$recent_bids->fetch_assoc()): ?>
            <div style="display:flex;align-items:center;gap:12px;padding:12px 14px;border-bottom:1px solid var(--border)">
                <div style="flex:1;min-width:0">
                    <div style="font-size:13px;font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?=htmlspecialchars($b['auction_title'])?></div>
                    <div style="font-size:12px;color:var(--text3)"><?=htmlspecialchars($b['buyer_name'])?> &middot; <?=date('d M h:i A',strtotime($b['created_at']))?></div>
                </div>
                <div style="text-align:right;flex-shrink:0">
                    <div class="td-mono" style="font-size:14px;color:var(--accent)"><?=fp($b['amount'])?></div>
                    <span class="badge b-<?=$b['status']?>" style="font-size:10px"><?=ucfirst($b['status'])?></span>
                </div>
            </div>
            <?php endwhile; ?>
            <div style="padding:10px 14px"><a href="bids.php" style="font-size:13px;color:var(--accent)">View all bids &rarr;</a></div>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
