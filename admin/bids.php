<?php
require '../includes/db.php';
requireRole('admin');
if(isset($_GET['action'])&&isset($_GET['id'])){
    $id=intval($_GET['id']);$a=$_GET['action'];
    if($a==='accept'){
        $conn->query("UPDATE bids SET status='accepted' WHERE id=$id");
        $b=$conn->query("SELECT b.*,a.title,a.seller_id FROM bids b JOIN auctions a ON a.id=b.auction_id WHERE b.id=$id")->fetch_assoc();
        addNotification($conn,$b['buyer_id'],'bid_accepted','Your bid of '.fp($b['amount']).' on "'.$b['title'].'" was accepted!','/my_bids.php');
        addNotification($conn,$b['seller_id'],'bid_accepted','Bid accepted on your listing: '.$b['title'],'/my_listings.php');
    }
    if($a==='reject'){
        $conn->query("UPDATE bids SET status='rejected' WHERE id=$id");
        $b=$conn->query("SELECT b.*,a.title FROM bids b JOIN auctions a ON a.id=b.auction_id WHERE b.id=$id")->fetch_assoc();
        addNotification($conn,$b['buyer_id'],'bid_rejected','Your bid on "'.$b['title'].'" was not accepted.','/index.php');
    }
    header('Location: bids.php?status='.($_GET['ret']??'pending'));exit;
}
$filter=$_GET['status']??'pending';
$where=$filter!=='all'?"WHERE b.status='$filter'":'';
$bids=$conn->query("SELECT b.*,u.name buyer_name,a.title auction_title,a.type auction_type,a.category FROM bids b JOIN users u ON u.id=b.buyer_id JOIN auctions a ON a.id=b.auction_id $where ORDER BY b.created_at DESC");
include '../includes/header.php';
?>
<div class="container page">
    <div class="page-header" style="display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:12px">
        <div><div class="page-title">&#128296; Review Bids</div><div class="page-sub">Accept or reject submitted bids</div></div>
        <a href="index.php" class="btn btn-outline btn-sm">&larr; Dashboard</a>
    </div>
    <div style="display:flex;gap:6px;margin-bottom:1rem;flex-wrap:wrap">
        <?php foreach(['pending','accepted','rejected','all'] as $s): ?>
        <a href="?status=<?=$s?>" class="btn btn-sm <?=$filter===$s?'btn-primary':'btn-outline'?>"><?=ucfirst($s)?></a>
        <?php endforeach; ?>
    </div>
    <?php if($bids->num_rows===0): ?><div class="empty"><div class="empty-icon">&#128296;</div><div class="empty-title">No <?=$filter?> bids</div></div>
    <?php else: ?>
    <div class="card" style="padding:0;overflow:hidden">
        <div class="table-wrap">
        <table>
            <thead><tr><th>Auction</th><th>Buyer</th><th>Amount</th><th>Status</th><th>Placed</th><th>Actions</th></tr></thead>
            <tbody>
            <?php while($b=$bids->fetch_assoc()): ?>
            <tr>
                <td>
                    <a href="../auction.php?id=<?=$b['auction_id']?>" style="font-weight:600;color:var(--accent);font-size:13px"><?=htmlspecialchars($b['auction_title'])?></a>
                    <div style="margin-top:3px"><span class="badge b-<?=$b['auction_type']?>" style="font-size:10px"><?=ucfirst($b['auction_type'])?></span></div>
                </td>
                <td style="font-size:13px;font-weight:500"><?=htmlspecialchars($b['buyer_name'])?></td>
                <td class="td-mono" style="font-size:16px;color:var(--accent)"><?=fp($b['amount'])?></td>
                <td><span class="badge b-<?=$b['status']?>"><?=ucfirst($b['status'])?></span></td>
                <td style="font-size:12px;color:var(--text3)"><?=date('d M, h:i A',strtotime($b['created_at']))?></td>
                <td>
                    <?php if($b['status']==='pending'): ?>
                    <div style="display:flex;gap:4px">
                        <a href="?action=accept&id=<?=$b['id']?>&ret=pending" class="btn btn-success btn-sm" onclick="return confirm('Accept this bid?')">✓ Accept</a>
                        <a href="?action=reject&id=<?=$b['id']?>&ret=pending" class="btn btn-danger btn-sm" onclick="return confirm('Reject this bid?')">✕</a>
                    </div>
                    <?php else: ?><span style="color:var(--text3);font-size:13px">&mdash;</span><?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
        </div>
    </div>
    <?php endif; ?>
</div>
<?php include '../includes/footer.php'; ?>
