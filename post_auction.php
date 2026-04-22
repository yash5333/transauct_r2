<?php
require 'includes/db.php';
requireRole('seller');
$msg=$err='';
$cats_v=['Car','Van','Pickup Truck','Heavy Truck','Bus','Tipper','Tanker','Crane','Other Vehicle'];
$cats_f=['Full Truckload','Part Truckload','Container Freight','Air Freight','Express Courier','Other Freight'];
if($_SERVER['REQUEST_METHOD']==='POST'){
    $title=trim($_POST['title']);$desc=trim($_POST['description']);
    $type=in_array($_POST['type'],['vehicle','freight'])?$_POST['type']:'vehicle';
    $cat=trim($_POST['category']??'');$loc=trim($_POST['location']??'');
    $price=floatval($_POST['starting_price']);$bnp=floatval($_POST['buy_now_price']??0);
    $days=intval($_POST['days']);
    $ends_at=date('Y-m-d H:i:s',strtotime("+$days days"));
    $uid=uid();
    if(!$title||$price<=0||$days<1) $err='Please fill all required fields.';
    else{
        $stmt=$conn->prepare("INSERT INTO auctions (title,description,type,category,location,starting_price,current_price,buy_now_price,seller_id,status,ends_at) VALUES (?,?,?,?,?,?,?,?,'$uid','pending',?)");
        $stmt->bind_param('sssssddds',$title,$desc,$type,$cat,$loc,$price,$price,$bnp,$ends_at);
        $stmt->execute();
        $aid=$conn->insert_id;
        addNotification($conn,1,'new_listing','New listing pending approval: '.$title,'/admin/auctions.php');
        $msg='&#9989; Listing submitted! Admin will review and approve shortly.';
    }
}
include 'includes/header.php';
?>
<div class="container page" style="max-width:640px;margin:0 auto">
    <div class="page-header">
        <div class="page-title">List New Item</div>
        <div class="page-sub">Your listing will be reviewed by admin before going live</div>
    </div>
    <?php if($msg): ?><div class="alert alert-success"><?=$msg?></div><?php endif; ?>
    <?php if($err): ?><div class="alert alert-error">&#10060; <?=$err?></div><?php endif; ?>
    <div class="card">
        <form method="POST" id="list-form">
            <div class="form-group">
                <label class="form-label">Auction Type *</label>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px" id="type-picker">
                    <label style="cursor:pointer">
                        <input type="radio" name="type" value="vehicle" checked style="display:none" id="t-v">
                        <div onclick="document.getElementById('t-v').checked=true;updateCats('vehicle');pickType(this)"
                            style="border:2px solid var(--accent);border-radius:var(--r);padding:16px;text-align:center;background:rgba(108,99,255,.08);transition:.2s">
                            <div style="font-size:32px;margin-bottom:6px">&#128667;</div>
                            <div style="font-weight:700">Vehicle</div>
                            <div style="font-size:12px;color:var(--text3)">Trucks, cars, buses…</div>
                        </div>
                    </label>
                    <label style="cursor:pointer">
                        <input type="radio" name="type" value="freight" style="display:none" id="t-f">
                        <div onclick="document.getElementById('t-f').checked=true;updateCats('freight');pickType(this)"
                            style="border:2px solid var(--border);border-radius:var(--r);padding:16px;text-align:center;background:var(--bg2);transition:.2s">
                            <div style="font-size:32px;margin-bottom:6px">&#128230;</div>
                            <div style="font-weight:700">Freight / Cargo</div>
                            <div style="font-size:12px;color:var(--text3)">Shipments, loads, routes…</div>
                        </div>
                    </label>
                </div>
            </div>
            <div class="g2">
                <div class="form-group">
                    <label class="form-label">Category</label>
                    <select class="form-input" name="category" id="cat-sel">
                        <option value="">&mdash; Select category &mdash;</option>
                        <?php foreach($cats_v as $c): ?><option class="cat-v"><?=$c?></option><?php endforeach; ?>
                        <?php foreach($cats_f as $c): ?><option class="cat-f" style="display:none"><?=$c?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Location / Route</label>
                    <input class="form-input" type="text" name="location" placeholder="e.g. Bangalore, KA or Mumbai &rarr; Delhi">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Title *</label>
                <input class="form-input" type="text" name="title" required placeholder="e.g. 2021 Toyota Hilux 4x4 or 12-Ton Dry Cargo Mumbai to Delhi">
            </div>
            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea class="form-input" name="description" placeholder="Condition, mileage, route details, weight, special notes…" rows="4"></textarea>
            </div>
            <div class="g2">
                <div class="form-group">
                    <label class="form-label">Starting Price (&#8377;) *</label>
                    <input class="form-input" type="number" name="starting_price" required placeholder="850000" min="1" step="1000">
                </div>
                <div class="form-group">
                    <label class="form-label">Buy Now Price (&#8377;) <span style="color:var(--text3);font-weight:400">optional</span></label>
                    <input class="form-input" type="number" name="buy_now_price" placeholder="Leave 0 to disable" min="0" step="1000" value="0">
                    <div class="form-hint">Set to 0 to disable Buy Now</div>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Auction Duration</label>
                <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:8px" id="dur-picker">
                    <?php foreach([1=>'1 Day',3=>'3 Days',7=>'7 Days',14=>'14 Days'] as $v=>$l): ?>
                    <label style="cursor:pointer">
                        <input type="radio" name="days" value="<?=$v?>" <?=$v===3?'checked':''?> style="display:none">
                        <div onclick="this.parentElement.parentElement.querySelectorAll('[data-dur]').forEach(d=>d.style.borderColor='var(--border)');this.style.borderColor='var(--accent)'" data-dur
                            style="border:1.5px solid <?=$v===3?'var(--accent)':'var(--border)'?>;border-radius:var(--r-sm);padding:10px;text-align:center;background:var(--bg2);transition:.15s;font-size:13px;font-weight:600">
                            <?=$l?>
                        </div>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-full btn-lg" style="margin-top:.5rem">Submit for Approval &rarr;</button>
        </form>
    </div>
</div>
<script>
const catsV=<?=json_encode($cats_v)?>;const catsF=<?=json_encode($cats_f)?>;
function updateCats(type){
    const sel=document.getElementById('cat-sel');
    sel.innerHTML='<option value="">&mdash; Select category &mdash;</option>';
    (type==='vehicle'?catsV:catsF).forEach(c=>{const o=document.createElement('option');o.textContent=c;sel.appendChild(o);});
}
function pickType(el){
    document.querySelectorAll('#type-picker [onclick]').forEach(d=>{
        d.style.borderColor='var(--border)';d.style.background='var(--bg2)';
    });
    el.style.borderColor='var(--accent)';el.style.background='rgba(108,99,255,.08)';
}
document.querySelectorAll('#dur-picker label input').forEach(inp=>{
    inp.addEventListener('change',function(){
        document.querySelectorAll('[data-dur]').forEach(d=>d.style.borderColor='var(--border)');
        this.nextElementSibling.style.borderColor='var(--accent)';
    });
});
</script>
<?php include 'includes/footer.php'; ?>
