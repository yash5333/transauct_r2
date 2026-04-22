<?php
require 'includes/db.php';

// Watchlist toggle
if(isLoggedIn()&&isBuyer()&&isset($_GET['watch'])&&isset($_GET['wid'])){
    $wid=intval($_GET['wid']);
    $exists=$conn->query("SELECT id FROM watchlist WHERE user_id=".uid()." AND auction_id=$wid")->num_rows;
    if($exists) $conn->query("DELETE FROM watchlist WHERE user_id=".uid()." AND auction_id=$wid");
    else $conn->query("INSERT INTO watchlist (user_id,auction_id) VALUES (".uid().",$wid)");
    header('Location: index.php');exit;
}

$type=$_GET['type']??'all';
$sort=$_GET['sort']??'recent';
$search=trim($_GET['q']??'');

$where="WHERE a.status='active'";
if($type==='vehicle') $where.=" AND a.type='vehicle'";
if($type==='freight') $where.=" AND a.type='freight'";
if($search) $where.=" AND (a.title LIKE '%".mysqli_real_escape_string($conn,$search)."%' OR a.location LIKE '%".mysqli_real_escape_string($conn,$search)."%')";

$orderBy=match($sort){
    'price_asc'=>'a.current_price ASC',
    'price_desc'=>'a.current_price DESC',
    'ending'=>'a.ends_at ASC',
    'bids'=>'bid_count DESC',
    default=>'a.featured DESC, a.created_at DESC'
};

$auctions=$conn->query("
    SELECT a.*, u.name seller_name,
        (SELECT COUNT(*) FROM bids b WHERE b.auction_id=a.id) bid_count,
        ".( isLoggedIn()?"(SELECT id FROM watchlist WHERE user_id=".uid()." AND auction_id=a.id LIMIT 1)":"'0'")." AS in_watchlist
    FROM auctions a JOIN users u ON u.id=a.seller_id
    $where ORDER BY $orderBy
");

$stats=[
    'active'=>$conn->query("SELECT COUNT(*) c FROM auctions WHERE status='active'")->fetch_assoc()['c'],
    'vehicles'=>$conn->query("SELECT COUNT(*) c FROM auctions WHERE status='active' AND type='vehicle'")->fetch_assoc()['c'],
    'freight'=>$conn->query("SELECT COUNT(*) c FROM auctions WHERE status='active' AND type='freight'")->fetch_assoc()['c'],
    'bids_today'=>$conn->query("SELECT COUNT(*) c FROM bids WHERE DATE(created_at)=CURDATE()")->fetch_assoc()['c'],
];
include 'includes/header.php';
?>
<div class="container page">
    <!-- HERO -->
    <div style="text-align:center;padding:2rem 0 2.5rem;animation:fadeUp .5s ease both">
        <div style="display:inline-flex;align-items:center;gap:8px;background:rgba(108,99,255,0.1);border:1px solid rgba(108,99,255,0.2);border-radius:20px;padding:5px 14px;font-size:12px;color:#a89cff;font-weight:600;font-family:'JetBrains Mono',monospace;margin-bottom:1.25rem">
            <span class="live-dot"></span> <?=$stats['active']?> LIVE AUCTIONS NOW
        </div>
        <h1 style="font-family:'Syne',sans-serif;font-size:clamp(28px,5vw,48px);font-weight:800;letter-spacing:-1.5px;line-height:1.1;margin-bottom:.75rem">
            Bid on Vehicles &<br><span style="background:linear-gradient(135deg,var(--accent),var(--accent2));-webkit-background-clip:text;-webkit-text-fill-color:transparent">Freight Lots</span>
        </h1>
        <p style="color:var(--text2);font-size:16px;max-width:480px;margin:0 auto 1.5rem">India's dedicated transportation auction marketplace. Real bids, real deals.</p>
        <div style="display:flex;gap:2rem;justify-content:center;flex-wrap:wrap">
            <?php foreach([['&#128667;',$stats['vehicles'].' Vehicles'],['&#128230;',$stats['freight'].' Freight'],['&#128296;',$stats['bids_today'].' Bids Today']] as [$icon,$label]): ?>
            <div style="display:flex;align-items:center;gap:8px;font-size:14px;color:var(--text2)">
                <span><?=$icon?></span><?=$label?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- SEARCH + FILTERS -->
    <div style="display:flex;gap:12px;flex-wrap:wrap;align-items:center;margin-bottom:1.5rem;animation:fadeUp .5s .1s ease both">
        <form method="GET" style="flex:1;min-width:220px">
            <div class="search-bar">
                <span style="color:var(--text3)">&#128269;</span>
                <input type="text" name="q" value="<?=htmlspecialchars($search)?>" placeholder="Search by title, location..." autocomplete="off">
                <?php if($type!=='all'): ?><input type="hidden" name="type" value="<?=$type?>"><?php endif; ?>
                <?php if($sort!=='recent'): ?><input type="hidden" name="sort" value="<?=$sort?>"><?php endif; ?>
            </div>
        </form>
        <div class="tabs">
            <a href="?type=all&sort=<?=$sort?>" class="tab-btn <?=$type==='all'?'active':''?>">All</a>
            <a href="?type=vehicle&sort=<?=$sort?>" class="tab-btn <?=$type==='vehicle'?'active':''?>">&#128667; Vehicles</a>
            <a href="?type=freight&sort=<?=$sort?>" class="tab-btn <?=$type==='freight'?'active':''?>">&#128230; Freight</a>
        </div>
        <select class="form-input" style="width:auto;padding:8px 12px;font-size:13px" onchange="location='?type=<?=$type?>&sort='+this.value+'<?=$search?'&q='.urlencode($search):''?>'">
            <option value="recent" <?=$sort==='recent'?'selected':''?>>Latest</option>
            <option value="ending" <?=$sort==='ending'?'selected':''?>>Ending Soon</option>
            <option value="bids" <?=$sort==='bids'?'selected':''?>>Most Bids</option>
            <option value="price_asc" <?=$sort==='price_asc'?'selected':''?>>Price ↑</option>
            <option value="price_desc" <?=$sort==='price_desc'?'selected':''?>>Price ↓</option>
        </select>
    </div>

    <!-- GRID -->
    <?php if($auctions->num_rows===0): ?>
    <div class="empty fade-up">
        <div class="empty-icon">&#128269;</div>
        <div class="empty-title">No auctions found</div>
        <p>Try adjusting your filters or search term.</p>
    </div>
    <?php else: ?>
    <div class="g3" style="animation:fadeUp .5s .15s ease both">
    <?php while($a=$auctions->fetch_assoc()):
        $tl=timeLeftRaw($a['ends_at']);
        $urgent=$tl>0&&$tl<3600;
    ?>
        <div class="auction-card <?=$a['featured']?'featured-glow':''?>" onclick="location='auction.php?id=<?=$a['id']?>'">
            <div class="ac-banner banner-<?=$a['type']?>">
                <?=auctionEmoji($a['type'],$a['category'])?>
                <?php if($a['featured']): ?><span style="position:absolute;top:8px;left:10px" class="badge b-gold">&#11088; Featured</span><?php endif; ?>
                <?php if(isBuyer()): ?>
                <a href="?watch=1&wid=<?=$a['id']?>" onclick="event.stopPropagation()" style="position:absolute;top:8px;right:10px;font-size:18px;opacity:<?=$a['in_watchlist']?1:.35?>;transition:.2s" title="Watchlist">
                    <?=$a['in_watchlist']?'&#10084;':'&#129293;'?>
                </a>
                <?php endif; ?>
            </div>
            <div class="ac-body">
                <div class="ac-badges">
                    <span class="badge b-<?=$a['type']?>"><?=ucfirst($a['type'])?></span>
                    <?php if($a['category']): ?><span style="font-size:11px;color:var(--text3)"><?=$a['category']?></span><?php endif; ?>
                    <?php if($urgent): ?><span class="badge" style="background:rgba(239,68,68,.15);color:#fca5a5;border-color:rgba(239,68,68,.2);animation:pulse 1s infinite">🔥 Ending soon</span><?php endif; ?>
                </div>
                <div class="ac-title"><?=htmlspecialchars($a['title'])?></div>
                <div class="ac-meta">
                    <?php if($a['location']): ?>&#128205; <?=htmlspecialchars($a['location'])?> &middot; <?php endif; ?>
                    <?=$a['bid_count']?> bid<?=$a['bid_count']!=1?'s':''?>
                </div>
                <div class="ac-price">
                    <?=fp($a['current_price'])?>
                    <small>Starting: <?=fp($a['starting_price'])?> <?=$a['buy_now_price']>0?'&middot; Buy Now: '.fp($a['buy_now_price']):''?></small>
                </div>
            </div>
            <div class="ac-footer">
                <div class="ac-timer">&#9201; <?=timeLeft($a['ends_at'])?></div>
                <span class="btn btn-primary btn-sm" style="pointer-events:none">View &rarr;</span>
            </div>
        </div>
    <?php endwhile; ?>
    </div>
    <?php endif; ?>
</div>
<?php include 'includes/footer.php'; ?>
