<?php
require 'includes/db.php';
$id=intval($_GET['id']??0);
$auction=$conn->query("SELECT a.*,u.name seller_name,u.company seller_company FROM auctions a JOIN users u ON u.id=a.seller_id WHERE a.id=$id")->fetch_assoc();
if(!$auction){header('Location: index.php');exit;}

// Track view
$conn->query("UPDATE auctions SET views=views+1 WHERE id=$id");

$msg=$err='';

// Buy Now
if($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['buy_now'])){
    requireLogin();
    if(!isBuyer()){$err='Only buyers can use Buy Now.';}
    elseif($auction['buy_now_price']<=0){$err='Buy Now not available.';}
    else{
        $uid=uid();$amt=$auction['buy_now_price'];
        $stmt=$conn->prepare("INSERT INTO bids (auction_id,buyer_id,amount,status) VALUES (?,?,?,'pending')");
        $stmt->bind_param('iid',$id,$uid,$amt);
        $stmt->execute();
        $conn->query("UPDATE auctions SET current_price=$amt WHERE id=$id");
        addNotification($conn,$auction['seller_id'],'new_bid','Buy Now placed on: '.$auction['title'],'/my_listings.php');
        $msg='Buy Now submitted for &#8377;'.number_format($amt,0).'! Awaiting admin approval.';
        $auction['current_price']=$amt;
    }
}

// Place bid
if($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['bid_amount'])){
    requireLogin();
    if(!isBuyer()){$err='Only buyers can place bids.';}
    elseif($auction['status']!=='active'){$err='This auction is not active.';}
    else{
        $amt=floatval(str_replace(',','',$_POST['bid_amount']));
        if($amt<=$auction['current_price']) $err='Bid must be higher than current price '.fp($auction['current_price']);
        else{
            $uid=uid();
            $stmt=$conn->prepare("INSERT INTO bids (auction_id,buyer_id,amount) VALUES (?,?,?)");
            $stmt->bind_param('iid',$id,$uid,$amt);
            $stmt->execute();
            $conn->query("UPDATE auctions SET current_price=$amt WHERE id=$id");
            addNotification($conn,$auction['seller_id'],'new_bid','New bid '.fp($amt).' on: '.$auction['title'],'/my_listings.php');
            $msg='Bid of '.fp($amt).' submitted! Admin will review shortly.';
            $auction['current_price']=$amt;
        }
    }
}

$bids=$conn->query("SELECT b.*,u.name buyer_name FROM bids b JOIN users u ON u.id=b.buyer_id WHERE b.auction_id=$id ORDER BY b.amount DESC");
$inWatchlist=isLoggedIn()&&isBuyer()?$conn->query("SELECT id FROM watchlist WHERE user_id=".uid()." AND auction_id=$id")->num_rows:0;
include 'includes/header.php';
?>
<div class="container page">
    <div class="breadcrumb">
        <a href="index.php">Auctions</a>
        <span class="breadcrumb-sep">/</span>
        <span><?=htmlspecialchars($auction['title'])?></span>
    </div>

    <div style="display:grid;grid-template-columns:1fr 360px;gap:24px;align-items:start">
        <!-- LEFT -->
        <div>
            <!-- Main card -->
            <div class="card" style="margin-bottom:16px">
                <div style="display:flex;gap:16px;align-items:flex-start;flex-wrap:wrap">
                    <div style="width:80px;height:80px;background:var(--bg2);border-radius:var(--r);display:flex;align-items:center;justify-content:center;font-size:40px;flex-shrink:0;border:1px solid var(--border)">
                        <?=auctionEmoji($auction['type'],$auction['category'])?>
                    </div>
                    <div style="flex:1">
                        <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;margin-bottom:8px">
                            <span class="badge b-<?=$auction['type']?>"><?=ucfirst($auction['type'])?></span>
                            <?php if($auction['category']): ?><span class="badge b-purple"><?=$auction['category']?></span><?php endif; ?>
                            <span class="badge <?=$auction['status']==='active'?'b-active':($auction['status']==='pending'?'b-pending':'b-closed')?>"><?=ucfirst($auction['status'])?></span>
                            <?php if($auction['featured']): ?><span class="badge b-gold">&#11088; Featured</span><?php endif; ?>
                        </div>
                        <h1 style="font-family:'Syne',sans-serif;font-size:22px;font-weight:800;letter-spacing:-.5px;margin-bottom:6px"><?=htmlspecialchars($auction['title'])?></h1>
                        <div style="font-size:13px;color:var(--text2);display:flex;gap:16px;flex-wrap:wrap">
                            <span>&#128100; <?=htmlspecialchars($auction['seller_name'].($auction['seller_company']?' &middot; '.$auction['seller_company']:''))?></span>
                            <?php if($auction['location']): ?><span>&#128205; <?=htmlspecialchars($auction['location'])?></span><?php endif; ?>
                            <span>&#128065; <?=$auction['views']?> views</span>
                        </div>
                    </div>
                    <?php if(isBuyer()): ?>
                    <a href="?id=<?=$id?>&<?=$inWatchlist?'unwatch=1':'watch=1'?>" class="btn btn-ghost btn-sm" style="font-size:18px;padding:8px"
                       onclick="
                           <?php
                           // handle watchlist toggle
                           if(isset($_GET['watch'])||isset($_GET['unwatch'])){
                               $exists=$conn->query("SELECT id FROM watchlist WHERE user_id=".uid()." AND auction_id=$id")->num_rows;
                               if(!$exists) $conn->query("INSERT INTO watchlist (user_id,auction_id) VALUES (".uid().",$id)");
                               else $conn->query("DELETE FROM watchlist WHERE user_id=".uid()." AND auction_id=$id");
                               header("Location: auction.php?id=$id");exit;
                           }
                           ?>
                       ">
                        <?=$inWatchlist?'&#10084;':'&#129293;'?>
                    </a>
                    <?php endif; ?>
                </div>

                <div class="divider"></div>
                <p style="font-size:14px;line-height:1.8;color:var(--text2)"><?=nl2br(htmlspecialchars($auction['description']))?></p>

                <div class="divider"></div>
                <div class="g3" style="gap:12px">
                    <div style="background:var(--bg2);border-radius:var(--r-sm);padding:12px;border:1px solid var(--border)">
                        <div style="font-size:11px;color:var(--text3);text-transform:uppercase;letter-spacing:.05em;margin-bottom:4px">Starting Price</div>
                        <div style="font-family:'JetBrains Mono',monospace;font-size:16px;font-weight:500"><?=fp($auction['starting_price'])?></div>
                    </div>
                    <div style="background:var(--bg2);border-radius:var(--r-sm);padding:12px;border:1px solid var(--border)">
                        <div style="font-size:11px;color:var(--text3);text-transform:uppercase;letter-spacing:.05em;margin-bottom:4px">Total Bids</div>
                        <div style="font-family:'Syne',sans-serif;font-size:20px;font-weight:800"><?=$bids->num_rows?></div>
                    </div>
                    <div style="background:var(--bg2);border-radius:var(--r-sm);padding:12px;border:1px solid var(--border)">
                        <div style="font-size:11px;color:var(--text3);text-transform:uppercase;letter-spacing:.05em;margin-bottom:4px">Ends</div>
                        <div style="font-size:13px;font-weight:600"><?=date('d M Y',strtotime($auction['ends_at']))?></div>
                    </div>
                </div>
            </div>

            <!-- Bid history -->
            <div class="card">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem">
                    <div style="font-family:'Syne',sans-serif;font-size:16px;font-weight:700">Bid History</div>
                    <span class="badge b-active"><span class="live-dot" style="width:6px;height:6px"></span><?=$bids->num_rows?> bids</span>
                </div>
                <?php if($bids->num_rows===0): ?>
                <div class="empty" style="padding:1.5rem">
                    <div class="empty-icon" style="font-size:32px">&#128296;</div>
                    <div style="color:var(--text2);font-size:14px">No bids yet. Be the first!</div>
                </div>
                <?php else: ?>
                <div class="table-wrap">
                <table>
                    <thead><tr><th>#</th><th>Bidder</th><th>Amount</th><th>Status</th><th>Time</th></tr></thead>
                    <tbody>
                    <?php $rank=1;$bids->data_seek(0);while($b=$bids->fetch_assoc()): ?>
                    <tr>
                        <td style="color:var(--text3);font-size:12px"><?=$rank==1?'&#129351;':($rank==2?'&#129352;':($rank==3?'&#129353;':'#'.$rank))?></td>
                        <td style="font-weight:500"><?=htmlspecialchars($b['buyer_name'])?></td>
                        <td class="td-mono" style="color:var(--accent);font-size:15px"><?=fp($b['amount'])?></td>
                        <td><span class="badge b-<?=$b['status']?>"><?=ucfirst($b['status'])?></span></td>
                        <td style="font-size:12px;color:var(--text3)"><?=date('d M, h:i A',strtotime($b['created_at']))?></td>
                    </tr>
                    <?php $rank++;endwhile; ?>
                    </tbody>
                </table>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- RIGHT: BID PANEL -->
        <div style="position:sticky;top:76px">
            <?php if($msg): ?><div class="alert alert-success">&#9989; <?=$msg?></div><?php endif; ?>
            <?php if($err): ?><div class="alert alert-error">&#10060; <?=$err?></div><?php endif; ?>

            <div class="card" style="margin-bottom:12px">
                <div style="margin-bottom:1rem">
                    <div style="font-size:11px;color:var(--text3);text-transform:uppercase;letter-spacing:.06em;margin-bottom:4px">Current Price</div>
                    <div style="font-family:'JetBrains Mono',monospace;font-size:32px;font-weight:500;color:var(--accent)" id="cur-price"><?=fp($auction['current_price'])?></div>
                    <div style="font-size:12px;color:var(--text3);margin-top:4px;font-family:'JetBrains Mono',monospace" id="countdown">&#9201; <?=timeLeft($auction['ends_at'])?></div>
                </div>

                <?php if($auction['status']==='active'&&timeLeftRaw($auction['ends_at'])>0): ?>
                    <!-- Progress bar -->
                    <?php $pct=min(100,round(($auction['current_price']-$auction['starting_price'])/max(1,$auction['starting_price'])*100)); ?>
                    <div style="margin-bottom:1rem">
                        <div style="display:flex;justify-content:space-between;font-size:11px;color:var(--text3);margin-bottom:4px">
                            <span>Starting: <?=fp($auction['starting_price'])?></span>
                            <?php if($auction['buy_now_price']>0): ?><span>Buy Now: <?=fp($auction['buy_now_price'])?></span><?php endif; ?>
                        </div>
                        <div class="progress"><div class="progress-fill" style="width:<?=$pct?>%"></div></div>
                    </div>

                    <?php if(!isLoggedIn()): ?>
                    <div class="alert alert-info">
                        <a href="login.php" style="font-weight:700;color:#a89cff">Login</a> or <a href="register.php" style="font-weight:700;color:#a89cff">Register</a> as a buyer to bid.
                    </div>
                    <?php elseif(isBuyer()): ?>
                    <form method="POST" id="bid-form">
                        <div class="form-group">
                            <label class="form-label">Your Bid (&#8377;)</label>
                            <input class="form-input" type="number" name="bid_amount" id="bid-inp"
                                min="<?=$auction['current_price']+1000?>" step="1000"
                                placeholder="Min: <?=fp($auction['current_price']+1000)?>" required>
                            <div class="form-hint">Must exceed current price by at least &#8377;1,000</div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-full btn-lg" style="margin-bottom:10px">
                            &#128296; Place Bid
                        </button>
                    </form>
                    <?php if($auction['buy_now_price']>0): ?>
                    <form method="POST">
                        <input type="hidden" name="buy_now" value="1">
                        <button type="submit" class="btn btn-gold btn-full" onclick="return confirm('Buy Now for <?=fp($auction['buy_now_price'])?>?')">
                            &#9889; Buy Now &mdash; <?=fp($auction['buy_now_price'])?>
                        </button>
                    </form>
                    <?php endif; ?>
                    <?php elseif(isAdmin()||isSeller()): ?>
                    <div class="alert alert-warning">⚠️ Only buyers can bid on auctions.</div>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="alert alert-info">This auction is <?=htmlspecialchars($auction['status'])?>.</div>
                <?php endif; ?>
            </div>

            <div class="card-sm" style="font-size:13px">
                <div style="font-weight:600;margin-bottom:10px;color:var(--text2)">AUCTION DETAILS</div>
                <?php foreach([
                    ['&#128197; Listed',date('d M Y',strtotime($auction['created_at']))],
                    ['&#9200; Ends',date('d M Y, h:i A',strtotime($auction['ends_at']))],
                    ['&#128100; Seller',htmlspecialchars($auction['seller_name'])],
                    ['&#128296; Bids',$bids->num_rows.' placed'],
                    ['&#128065; Views',$auction['views'].' views'],
                ] as [$k,$v]): ?>
                <div style="display:flex;justify-content:space-between;padding:6px 0;border-bottom:1px solid var(--border)">
                    <span style="color:var(--text3)"><?=$k?></span>
                    <span style="font-weight:500"><?=$v?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<script>
// Live countdown
function updateCountdown(){
    const end=new Date('<?=date('c',strtotime($auction['ends_at']))?>');
    const now=new Date();
    const diff=Math.floor((end-now)/1000);
    if(diff<=0){document.getElementById('countdown').innerHTML='<span style="color:var(--red)">&#9201; Ended</span>';return;}
    const d=Math.floor(diff/86400),h=Math.floor((diff%86400)/3600),m=Math.floor((diff%3600)/60),s=diff%60;
    const fmt=d>0?`${d}d ${h}h ${m}m`:h>0?`${h}h ${m}m ${s}s`:`<span style="color:var(--gold)">${m}m ${s}s</span>`;
    document.getElementById('countdown').innerHTML='&#9201; '+fmt;
}
updateCountdown();setInterval(updateCountdown,1000);
</script>
<?php include 'includes/footer.php'; ?>
