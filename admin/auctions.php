<?php
require '../includes/db.php';
requireRole('admin');
if(isset($_GET['action'])&&isset($_GET['id'])){
    $id=intval($_GET['id']);$a=$_GET['action'];
    if($a==='approve'){$conn->query("UPDATE auctions SET status='active' WHERE id=$id");
        $sel=$conn->query("SELECT seller_id,title FROM auctions WHERE id=$id")->fetch_assoc();
        addNotification($conn,$sel['seller_id'],'listing_approved','Your listing was approved: '.$sel['title'],'/my_listings.php');
    }
    if($a==='reject') $conn->query("UPDATE auctions SET status='cancelled' WHERE id=$id");
    if($a==='close') $conn->query("UPDATE auctions SET status='closed' WHERE id=$id");
    if($a==='feature') $conn->query("UPDATE auctions SET featured=NOT featured WHERE id=$id");
    header('Location: auctions.php?status='.($_GET['ret']??'pending'));exit;
}
$filter=$_GET['status']??'pending';
$where=$filter!=='all'?"WHERE a.status='$filter'":'';
$auctions=$conn->query("SELECT a.*,u.name seller_name,(SELECT COUNT(*) FROM bids b WHERE b.auction_id=a.id) bid_count FROM auctions a JOIN users u ON u.id=a.seller_id $where ORDER BY a.featured DESC,a.created_at DESC");
include '../includes/header.php';
?>
<div class="container page">
    <div class="page-header" style="display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:12px">
        <div><div class="page-title">&#127991; Manage Auctions</div><div class="page-sub">Approve seller listings before they go live</div></div>
        <a href="index.php" class="btn btn-outline btn-sm">&larr; Dashboard</a>
    </div>
    <div style="display:flex;gap:6px;margin-bottom:1rem;flex-wrap:wrap">
        <?php foreach(['pending','active','cancelled','closed','all'] as $s): ?>
        <a href="?status=<?=$s?>" class="btn btn-sm <?=$filter===$s?'btn-primary':'btn-outline'?>"><?=ucfirst($s)?></a>
        <?php endforeach; ?>
    </div>
    <div class="card" style="padding:0;overflow:hidden">
        <div class="table-wrap">
        <table>
            <thead><tr><th>Title</th><th>Type / Cat</th><th>Seller</th><th>Price</th><th>Bids</th><th>Ends</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <?php while($a=$auctions->fetch_assoc()): ?>
            <tr>
                <td>
                    <a href="../auction.php?id=<?=$a['id']?>" style="font-weight:600;color:var(--accent)"><?=htmlspecialchars($a['title'])?></a>
                    <?php if($a['location']): ?><div style="font-size:11px;color:var(--text3)">&#128205; <?=htmlspecialchars($a['location'])?></div><?php endif; ?>
                    <?php if($a['featured']): ?><span class="badge b-gold" style="font-size:10px">&#11088; Featured</span><?php endif; ?>
                </td>
                <td><span class="badge b-<?=$a['type']?>"><?=ucfirst($a['type'])?></span><?php if($a['category']): ?><div style="font-size:11px;color:var(--text3);margin-top:2px"><?=htmlspecialchars($a['category'])?></div><?php endif; ?></td>
                <td style="font-size:13px"><?=htmlspecialchars($a['seller_name'])?></td>
                <td class="td-mono"><?=fp($a['current_price'])?></td>
                <td><?=$a['bid_count']?></td>
                <td style="font-size:12px;color:var(--text3)"><?=date('d M Y',strtotime($a['ends_at']))?><div><?=timeLeft($a['ends_at'])?></div></td>
                <td><span class="badge b-<?=$a['status']?>"><?=ucfirst($a['status'])?></span></td>
                <td>
                    <div style="display:flex;gap:4px;flex-wrap:wrap">
                    <?php if($a['status']==='pending'): ?>
                        <a href="?action=approve&id=<?=$a['id']?>&ret=pending" class="btn btn-success btn-sm" onclick="return confirm('Approve?')">✓ Approve</a>
                        <a href="?action=reject&id=<?=$a['id']?>&ret=pending" class="btn btn-danger btn-sm" onclick="return confirm('Reject?')">✕</a>
                    <?php elseif($a['status']==='active'): ?>
                        <a href="?action=close&id=<?=$a['id']?>&ret=active" class="btn btn-outline btn-sm" onclick="return confirm('Close auction?')">Close</a>
                        <a href="?action=feature&id=<?=$a['id']?>&ret=active" class="btn btn-ghost btn-sm"><?=$a['featured']?'&#9733; Unfeature':'&#9734; Feature'?></a>
                    <?php else: ?><span style="color:var(--text3);font-size:13px">&mdash;</span><?php endif; ?>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
