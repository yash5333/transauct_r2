<?php // watchlist.php
require 'includes/db.php';
requireRole('buyer');
$uid=uid();
if(isset($_GET['remove'])){$aid=intval($_GET['remove']);$conn->query("DELETE FROM watchlist WHERE user_id=$uid AND auction_id=$aid");header('Location: watchlist.php');exit;}
$items=$conn->query("SELECT a.*,u.name seller_name,(SELECT COUNT(*) FROM bids b WHERE b.auction_id=a.id) bid_count FROM watchlist w JOIN auctions a ON a.id=w.auction_id JOIN users u ON u.id=a.seller_id WHERE w.user_id=$uid ORDER BY w.created_at DESC");
include 'includes/header.php';
?>
<div class="container page">
    <div class="page-header"><div class="page-title">&#10084; Watchlist</div><div class="page-sub">Auctions you're watching</div></div>
    <?php if($items->num_rows===0): ?>
    <div class="empty"><div class="empty-icon">&#129293;</div><div class="empty-title">Nothing on your watchlist</div><p><a href="index.php" style="color:var(--accent)">Browse auctions</a> and hit the heart icon.</p></div>
    <?php else: ?><div class="g3">
    <?php while($a=$items->fetch_assoc()): ?>
    <div class="auction-card" onclick="location='auction.php?id=<?=$a['id']?>'">
        <div class="ac-banner banner-<?=$a['type']?>"><?=auctionEmoji($a['type'],$a['category']??'')?></div>
        <div class="ac-body">
            <div class="ac-badges"><span class="badge b-<?=$a['type']?>"><?=ucfirst($a['type'])?></span><span class="badge b-<?=$a['status']?>"><?=ucfirst($a['status'])?></span></div>
            <div class="ac-title"><?=htmlspecialchars($a['title'])?></div>
            <div class="ac-meta"><?=$a['bid_count']?> bids</div>
            <div class="ac-price"><?=fp($a['current_price'])?></div>
        </div>
        <div class="ac-footer">
            <div class="ac-timer">&#9201; <?=timeLeft($a['ends_at'])?></div>
            <a href="watchlist.php?remove=<?=$a['id']?>" onclick="event.stopPropagation();return confirm('Remove from watchlist?')" class="btn btn-ghost btn-sm" style="color:var(--red)">✕ Remove</a>
        </div>
    </div>
    <?php endwhile; ?></div><?php endif; ?>
</div>
<?php include 'includes/footer.php'; ?>
