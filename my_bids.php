<?php
require 'includes/db.php';
requireRole('buyer');
$uid=uid();$msg=$err='';

if($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['pay_bid_id'])){
    $bid_id=intval($_POST['pay_bid_id']);
    $method=in_array($_POST['method'],['bank_transfer','upi','cash','cheque'])?$_POST['method']:'upi';
    $ref=trim($_POST['reference']??'');$notes=trim($_POST['notes']??'');
    $bid=$conn->query("SELECT b.*,a.id aid FROM bids b JOIN auctions a ON a.id=b.auction_id WHERE b.id=$bid_id AND b.buyer_id=$uid AND b.status='accepted'")->fetch_assoc();
    if(!$bid) $err='Invalid bid.';
    elseif($conn->query("SELECT id FROM payments WHERE bid_id=$bid_id")->num_rows) $err='Payment already submitted.';
    else{
        $aid=$bid['aid'];$amt=$bid['amount'];
        $stmt=$conn->prepare("INSERT INTO payments (bid_id,auction_id,buyer_id,amount,method,reference,notes) VALUES (?,?,?,?,?,?,?)");
        $stmt->bind_param('iiidsss',$bid_id,$aid,$uid,$amt,$method,$ref,$notes);
        $stmt->execute();
        addNotification($conn,1,'payment','Payment submitted for auction #'.$aid,'/admin/payments.php');
        $msg='Payment details submitted! Admin will confirm shortly.';
    }
}

$bids=$conn->query("
    SELECT b.*,a.title,a.type,a.ends_at,a.category,a.current_price,
        p.id pay_id,p.status pay_status,p.method pay_method,p.created_at pay_date
    FROM bids b JOIN auctions a ON a.id=b.auction_id
    LEFT JOIN payments p ON p.bid_id=b.id
    WHERE b.buyer_id=$uid ORDER BY b.created_at DESC
");
include 'includes/header.php';
?>
<div class="container page">
    <div class="page-header" style="display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:12px">
        <div>
            <div class="page-title">My Bids</div>
            <div class="page-sub">Track all your bids and submit payment when accepted</div>
        </div>
        <a href="index.php" class="btn btn-outline btn-sm">Browse More &rarr;</a>
    </div>

    <?php if($msg): ?><div class="alert alert-success">&#9989; <?=$msg?></div><?php endif; ?>
    <?php if($err): ?><div class="alert alert-error">&#10060; <?=$err?></div><?php endif; ?>

    <?php if($bids->num_rows===0): ?>
    <div class="empty"><div class="empty-icon">&#128296;</div><div class="empty-title">No bids yet</div><p><a href="index.php" style="color:var(--accent)">Browse auctions</a> and place your first bid!</p></div>
    <?php else: while($b=$bids->fetch_assoc()): ?>
    <div class="card" style="margin-bottom:12px">
        <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:16px;flex-wrap:wrap">
            <div style="display:flex;gap:14px;align-items:flex-start;flex:1">
                <div style="font-size:36px;flex-shrink:0"><?=auctionEmoji($b['type'],$b['category']??'')?></div>
                <div>
                    <div style="display:flex;gap:6px;flex-wrap:wrap;margin-bottom:6px">
                        <span class="badge b-<?=$b['type']?>"><?=ucfirst($b['type'])?></span>
                        <span class="badge b-<?=$b['status']?>">Bid: <?=ucfirst($b['status'])?></span>
                        <?php if($b['pay_status']): ?>
                        <span class="badge b-<?=$b['pay_status']==='confirmed'?'active':'pending'?>">Payment: <?=ucfirst($b['pay_status'])?></span>
                        <?php endif; ?>
                    </div>
                    <a href="auction.php?id=<?=$b['auction_id']?>" style="font-family:'Syne',sans-serif;font-size:16px;font-weight:700;color:var(--text)"><?=htmlspecialchars($b['title'])?></a>
                    <div style="font-size:13px;color:var(--text3);margin-top:4px">Placed: <?=date('d M Y, h:i A',strtotime($b['created_at']))?></div>
                </div>
            </div>
            <div style="text-align:right">
                <div style="font-family:'JetBrains Mono',monospace;font-size:24px;font-weight:500;color:var(--accent)"><?=fp($b['amount'])?></div>
                <div style="font-size:12px;color:var(--text3)">Current: <?=fp($b['current_price'])?></div>
            </div>
        </div>

        <?php if($b['status']==='accepted'&&!$b['pay_id']): ?>
        <div style="margin-top:1rem;padding-top:1rem;border-top:1px solid var(--border)">
            <div style="font-size:13px;font-weight:700;color:var(--green);margin-bottom:1rem">&#9989; Bid Accepted &mdash; Submit Payment Details</div>
            <form method="POST">
                <input type="hidden" name="pay_bid_id" value="<?=$b['id']?>">
                <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;align-items:end">
                    <div class="form-group" style="margin:0">
                        <label class="form-label">Payment Method</label>
                        <select class="form-input" name="method">
                            <option value="upi">&#128241; UPI</option>
                            <option value="bank_transfer">&#127974; Bank Transfer</option>
                            <option value="cash">&#128181; Cash</option>
                            <option value="cheque">&#128221; Cheque</option>
                        </select>
                    </div>
                    <div class="form-group" style="margin:0">
                        <label class="form-label">Reference / UTR</label>
                        <input class="form-input" type="text" name="reference" placeholder="Transaction ID, UTR…">
                    </div>
                    <button type="submit" class="btn btn-success btn-full" style="height:40px">
                        Confirm Payment &mdash; <?=fp($b['amount'])?>
                    </button>
                </div>
            </form>
        </div>
        <?php elseif($b['pay_id']): ?>
        <div style="margin-top:10px;padding:10px;background:var(--bg2);border-radius:var(--r-sm);font-size:13px;color:var(--text2)">
            &#128179; Payment via <?=str_replace('_',' ',ucfirst($b['pay_method']))?> &middot; Submitted <?=date('d M',strtotime($b['pay_date']))?>
        </div>
        <?php endif; ?>
    </div>
    <?php endwhile; endif; ?>
</div>
<?php include 'includes/footer.php'; ?>
