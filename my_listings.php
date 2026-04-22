<?php
require 'includes/db.php';
requireRole('seller');
$uid=uid();
$listings=$conn->query("SELECT a.*,(SELECT COUNT(*) FROM bids b WHERE b.auction_id=a.id) bid_count,(SELECT MAX(amount) FROM bids b WHERE b.auction_id=a.id) top_bid FROM auctions a WHERE a.seller_id=$uid ORDER BY a.created_at DESC");
include 'includes/header.php';
?>
<div class="container page">
    <div class="page-header" style="display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:12px">
        <div><div class="page-title">My Listings</div><div class="page-sub">All your posted auctions</div></div>
        <a href="post_auction.php" class="btn btn-primary">+ New Listing</a>
    </div>
    <?php if($listings->num_rows===0): ?>
    <div class="empty"><div class="empty-icon">&#128203;</div><div class="empty-title">No listings yet</div><p><a href="post_auction.php" style="color:var(--accent)">Post your first listing</a></p></div>
    <?php else: ?>
    <div class="card">
        <div class="table-wrap">
        <table>
            <thead><tr><th>Title</th><th>Type</th><th>Starting</th><th>Top Bid</th><th>Bids</th><th>Status</th><th>Ends</th><th></th></tr></thead>
            <tbody>
            <?php while($l=$listings->fetch_assoc()): ?>
            <tr>
                <td><a href="auction.php?id=<?=$l['id']?>" style="font-weight:600;color:var(--accent)"><?=htmlspecialchars($l['title'])?></a>
                <?php if($l['location']): ?><div style="font-size:12px;color:var(--text3)">&#128205; <?=htmlspecialchars($l['location'])?></div><?php endif; ?></td>
                <td><span class="badge b-<?=$l['type']?>"><?=ucfirst($l['type'])?></span></td>
                <td class="td-mono"><?=fp($l['starting_price'])?></td>
                <td class="td-mono" style="color:var(--accent)"><?=$l['top_bid']?fp($l['top_bid']):'&mdash;'?></td>
                <td><?=$l['bid_count']?></td>
                <td><span class="badge b-<?=$l['status']?>"><?=ucfirst($l['status'])?></span></td>
                <td style="font-size:12px;color:var(--text3)"><?=date('d M Y',strtotime($l['ends_at']))?></td>
                <td><a href="auction.php?id=<?=$l['id']?>" class="btn btn-ghost btn-sm">View &rarr;</a></td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
        </div>
    </div>
    <?php endif; ?>
</div>
<?php include 'includes/footer.php'; ?>
