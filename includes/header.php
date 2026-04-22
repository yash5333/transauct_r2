<?php
$pg=basename($_SERVER['PHP_SELF'],'.php');
$isAdminPage=strpos($_SERVER['PHP_SELF'],'admin/')!==false;
$base=$isAdminPage?'../':'';
$notifCount=isLoggedIn()?unreadNotifs($conn,uid()):0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title><?= SITE_NAME ?> &mdash; Premium Transportation Auctions</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600;1,400&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
--bg:#080810;
--bg2:#0e0e1a;
--bg3:#14141f;
--surface:#1a1a2e;
--surface2:#20203a;
--border:rgba(255,255,255,0.07);
--border2:rgba(255,255,255,0.12);
--accent:#6c63ff;
--accent2:#ff6584;
--gold:#f59e0b;
--green:#10b981;
--red:#ef4444;
--blue:#3b82f6;
--text:#f0f0f8;
--text2:#a0a0c0;
--text3:#60607a;
--r:12px;
--r-sm:8px;
--r-lg:16px;
--shadow:0 8px 32px rgba(0,0,0,0.4);
--glow:0 0 40px rgba(108,99,255,0.15);
}
html{scroll-behavior:smooth}
body{font-family:'DM Sans',sans-serif;background:var(--bg);color:var(--text);font-size:15px;line-height:1.6;min-height:100vh;overflow-x:hidden}
body::before{content:'';position:fixed;top:0;left:0;right:0;height:500px;background:radial-gradient(ellipse 80% 50% at 50% -20%,rgba(108,99,255,0.12),transparent);pointer-events:none;z-index:0}
a{color:inherit;text-decoration:none}
/* SCROLLBAR */
::-webkit-scrollbar{width:6px}
::-webkit-scrollbar-track{background:var(--bg)}
::-webkit-scrollbar-thumb{background:var(--surface2);border-radius:3px}

/* NAV */
.navbar{
    position:sticky;top:0;z-index:1000;
    background:rgba(8,8,16,0.85);
    backdrop-filter:blur(20px);
    border-bottom:1px solid var(--border);
    padding:0 2rem;
    height:60px;display:flex;align-items:center;justify-content:space-between;
    gap:1rem;
}
.nav-logo{font-family:'Syne',sans-serif;font-weight:800;font-size:18px;letter-spacing:-0.5px;display:flex;align-items:center;gap:10px}
.logo-icon{width:32px;height:32px;background:linear-gradient(135deg,var(--accent),var(--accent2));border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:14px}
.nav-links{display:flex;gap:2px;align-items:center}
.nav-link{padding:6px 14px;border-radius:var(--r-sm);font-size:13.5px;font-weight:500;color:var(--text2);transition:all .2s;white-space:nowrap}
.nav-link:hover{color:var(--text);background:var(--surface)}
.nav-link.active{color:var(--text);background:var(--surface)}
.nav-right{display:flex;align-items:center;gap:10px}

/* AVATAR */
.avatar{width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;font-family:'Syne',sans-serif;flex-shrink:0}

/* NOTIF BELL */
.notif-btn{position:relative;width:36px;height:36px;border-radius:var(--r-sm);background:var(--surface);border:1px solid var(--border);display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all .2s;color:var(--text2)}
.notif-btn:hover{background:var(--surface2);color:var(--text)}
.notif-badge{position:absolute;top:-4px;right:-4px;background:var(--accent2);color:#fff;font-size:10px;font-weight:700;width:16px;height:16px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-family:'JetBrains Mono',monospace}

/* ROLE CHIP */
.role-chip{font-size:11px;font-weight:600;padding:3px 10px;border-radius:20px;font-family:'JetBrains Mono',monospace;letter-spacing:0.05em}
.chip-admin{background:rgba(108,99,255,0.2);color:#a89cff;border:1px solid rgba(108,99,255,0.3)}
.chip-seller{background:rgba(245,158,11,0.15);color:#fbbf24;border:1px solid rgba(245,158,11,0.25)}
.chip-buyer{background:rgba(16,185,129,0.15);color:#34d399;border:1px solid rgba(16,185,129,0.25)}

/* LAYOUT */
.container{max-width:1180px;margin:0 auto;padding:0 1.5rem;position:relative;z-index:1}
.page{padding:2.5rem 0}
.page-header{margin-bottom:2rem}
.page-title{font-family:'Syne',sans-serif;font-size:28px;font-weight:800;letter-spacing:-0.5px;margin-bottom:4px}
.page-sub{color:var(--text2);font-size:14px}

/* CARDS */
.card{background:var(--surface);border:1px solid var(--border);border-radius:var(--r);padding:1.5rem}
.card-sm{background:var(--surface);border:1px solid var(--border);border-radius:var(--r);padding:1rem 1.25rem}
.glass{background:rgba(26,26,46,0.6);backdrop-filter:blur(12px);border:1px solid var(--border2);border-radius:var(--r)}

/* GRID */
.g3{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
.g4{display:grid;grid-template-columns:repeat(4,1fr);gap:12px}
.g2{display:grid;grid-template-columns:1fr 1fr;gap:16px}
@media(max-width:900px){.g3,.g4{grid-template-columns:repeat(2,1fr)}}
@media(max-width:600px){.g3,.g4,.g2{grid-template-columns:1fr}}

/* AUCTION CARD */
.auction-card{
    background:var(--surface);border:1px solid var(--border);border-radius:var(--r-lg);
    overflow:hidden;transition:all .25s;cursor:pointer;
}
.auction-card:hover{border-color:var(--border2);transform:translateY(-3px);box-shadow:var(--shadow),var(--glow)}
.ac-banner{height:100px;display:flex;align-items:center;justify-content:center;font-size:42px;position:relative;overflow:hidden}
.ac-banner::before{content:'';position:absolute;inset:0;background:inherit;filter:blur(0)}
.banner-vehicle{background:linear-gradient(135deg,#1a1a3e,#0d1b4b)}
.banner-freight{background:linear-gradient(135deg,#0d2b1a,#0b2d2b)}
.ac-body{padding:1rem 1.25rem}
.ac-badges{display:flex;gap:6px;align-items:center;margin-bottom:8px;flex-wrap:wrap}
.ac-title{font-family:'Syne',sans-serif;font-size:14px;font-weight:700;margin-bottom:4px;line-height:1.3}
.ac-meta{font-size:12px;color:var(--text3);margin-bottom:10px}
.ac-price{font-family:'JetBrains Mono',monospace;font-size:20px;font-weight:500;color:var(--accent)}
.ac-price small{font-size:11px;color:var(--text3);font-family:'DM Sans',sans-serif;display:block;margin-top:1px}
.ac-footer{padding:10px 1.25rem;border-top:1px solid var(--border);display:flex;align-items:center;justify-content:space-between}
.ac-timer{font-family:'JetBrains Mono',monospace;font-size:12px;color:var(--text3)}
.featured-glow{border-color:rgba(245,158,11,0.4)!important;box-shadow:0 0 30px rgba(245,158,11,0.08)}

/* BADGES */
.badge{font-size:11px;font-weight:600;padding:3px 9px;border-radius:20px;display:inline-flex;align-items:center;gap:4px;font-family:'JetBrains Mono',monospace}
.b-vehicle{background:rgba(59,130,246,0.15);color:#93c5fd;border:1px solid rgba(59,130,246,0.2)}
.b-freight{background:rgba(16,185,129,0.15);color:#6ee7b7;border:1px solid rgba(16,185,129,0.2)}
.b-active{background:rgba(16,185,129,0.15);color:#34d399;border:1px solid rgba(16,185,129,0.2)}
.b-pending{background:rgba(245,158,11,0.15);color:#fbbf24;border:1px solid rgba(245,158,11,0.25)}
.b-closed{background:rgba(100,100,130,0.15);color:#9090b0;border:1px solid rgba(100,100,130,0.2)}
.b-accepted{background:rgba(16,185,129,0.15);color:#34d399}
.b-rejected{background:rgba(239,68,68,0.15);color:#fca5a5}
.b-gold{background:rgba(245,158,11,0.15);color:#fbbf24;border:1px solid rgba(245,158,11,0.3)}
.b-purple{background:rgba(108,99,255,0.15);color:#a89cff;border:1px solid rgba(108,99,255,0.2)}

/* BUTTONS */
.btn{display:inline-flex;align-items:center;gap:7px;padding:9px 20px;border-radius:var(--r-sm);font-size:14px;font-weight:600;font-family:'DM Sans',sans-serif;border:none;cursor:pointer;transition:all .2s;letter-spacing:0.01em}
.btn-primary{background:linear-gradient(135deg,var(--accent),#8b5cf6);color:#fff;box-shadow:0 4px 15px rgba(108,99,255,0.3)}
.btn-primary:hover{transform:translateY(-1px);box-shadow:0 6px 20px rgba(108,99,255,0.4)}
.btn-gold{background:linear-gradient(135deg,#f59e0b,#ef4444);color:#fff;box-shadow:0 4px 15px rgba(245,158,11,0.3)}
.btn-gold:hover{transform:translateY(-1px);box-shadow:0 6px 20px rgba(245,158,11,0.4)}
.btn-success{background:linear-gradient(135deg,#10b981,#059669);color:#fff}
.btn-danger{background:linear-gradient(135deg,#ef4444,#dc2626);color:#fff}
.btn-outline{background:transparent;border:1px solid var(--border2);color:var(--text2)}
.btn-outline:hover{background:var(--surface2);color:var(--text);border-color:var(--border2)}
.btn-ghost{background:transparent;color:var(--text2);padding:6px 12px}
.btn-ghost:hover{color:var(--text);background:var(--surface)}
.btn-sm{padding:6px 14px;font-size:13px}
.btn-lg{padding:12px 28px;font-size:15px;border-radius:var(--r)}
.btn-full{width:100%;justify-content:center}
.btn-icon{width:36px;height:36px;padding:0;justify-content:center;border-radius:var(--r-sm);background:var(--surface2);border:1px solid var(--border);color:var(--text2)}
.btn-icon:hover{color:var(--text);border-color:var(--accent)}

/* FORMS */
.form-group{margin-bottom:1.1rem}
.form-label{display:block;font-size:12px;font-weight:600;margin-bottom:6px;color:var(--text2);letter-spacing:0.05em;text-transform:uppercase}
.form-input{width:100%;padding:10px 14px;border-radius:var(--r-sm);border:1px solid var(--border2);background:var(--bg2);color:var(--text);font-family:'DM Sans',sans-serif;font-size:14px;transition:all .2s;outline:none}
.form-input:focus{border-color:var(--accent);background:var(--bg3);box-shadow:0 0 0 3px rgba(108,99,255,0.1)}
.form-input::placeholder{color:var(--text3)}
textarea.form-input{resize:vertical;min-height:90px}
select.form-input option{background:var(--bg2)}
.form-hint{font-size:12px;color:var(--text3);margin-top:4px}

/* ALERTS */
.alert{padding:12px 16px;border-radius:var(--r-sm);font-size:14px;margin-bottom:1rem;display:flex;align-items:flex-start;gap:10px}
.alert-success{background:rgba(16,185,129,0.1);border:1px solid rgba(16,185,129,0.25);color:#6ee7b7}
.alert-error{background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.25);color:#fca5a5}
.alert-info{background:rgba(108,99,255,0.1);border:1px solid rgba(108,99,255,0.25);color:#c4b5fd}
.alert-warning{background:rgba(245,158,11,0.1);border:1px solid rgba(245,158,11,0.25);color:#fcd34d}

/* TABLE */
.table-wrap{overflow-x:auto;border-radius:var(--r)}
table{width:100%;border-collapse:collapse;font-size:14px}
th{text-align:left;font-size:11px;font-weight:600;color:var(--text3);padding:10px 14px;border-bottom:1px solid var(--border);text-transform:uppercase;letter-spacing:0.06em;white-space:nowrap}
td{padding:13px 14px;border-bottom:1px solid var(--border);vertical-align:middle}
tr:last-child td{border-bottom:none}
tr:hover td{background:rgba(255,255,255,0.02)}
.td-mono{font-family:'JetBrains Mono',monospace;font-size:13px}

/* STAT CARD */
.stat-card{background:var(--surface);border:1px solid var(--border);border-radius:var(--r);padding:1.25rem;position:relative;overflow:hidden}
.stat-card::before{content:'';position:absolute;top:0;left:0;right:0;height:2px;background:var(--grad,linear-gradient(90deg,var(--accent),var(--accent2)))}
.stat-num{font-family:'Syne',sans-serif;font-size:30px;font-weight:800;letter-spacing:-1px}
.stat-label{font-size:12px;color:var(--text2);margin-top:2px}
.stat-change{font-size:12px;margin-top:6px;font-family:'JetBrains Mono',monospace}
.stat-up{color:var(--green)}
.stat-down{color:var(--red)}

/* DIVIDER */
.divider{height:1px;background:var(--border);margin:1.5rem 0}

/* PROGRESS BAR */
.progress{height:4px;background:var(--border);border-radius:2px;overflow:hidden}
.progress-fill{height:100%;border-radius:2px;background:linear-gradient(90deg,var(--accent),var(--accent2));transition:width .5s}

/* TOOLTIP */
[data-tip]{position:relative}
[data-tip]:hover::after{content:attr(data-tip);position:absolute;bottom:calc(100% + 6px);left:50%;transform:translateX(-50%);background:var(--surface2);color:var(--text);font-size:11px;padding:4px 8px;border-radius:4px;white-space:nowrap;border:1px solid var(--border2);z-index:9999}

/* ANIMATIONS */
@keyframes fadeUp{from{opacity:0;transform:translateY(16px)}to{opacity:1;transform:translateY(0)}}
@keyframes pulse{0%,100%{opacity:1}50%{opacity:.5}}
@keyframes spin{to{transform:rotate(360deg)}}
.fade-up{animation:fadeUp .4s ease both}
.live-dot{width:7px;height:7px;border-radius:50%;background:var(--green);display:inline-block;animation:pulse 2s infinite}
.live-dot-red{background:var(--red)}

/* EMPTY STATE */
.empty{text-align:center;padding:3rem;color:var(--text2)}
.empty-icon{font-size:48px;margin-bottom:1rem;opacity:.4}
.empty-title{font-family:'Syne',sans-serif;font-size:18px;font-weight:700;color:var(--text);margin-bottom:.5rem}

/* SEARCH BAR */
.search-bar{display:flex;align-items:center;gap:10px;background:var(--surface);border:1px solid var(--border2);border-radius:var(--r);padding:10px 16px;transition:all .2s}
.search-bar:focus-within{border-color:var(--accent);box-shadow:0 0 0 3px rgba(108,99,255,0.1)}
.search-bar input{background:none;border:none;outline:none;color:var(--text);font-family:'DM Sans',sans-serif;font-size:14px;flex:1;min-width:0}
.search-bar input::placeholder{color:var(--text3)}

/* BREADCRUMB */
.breadcrumb{display:flex;align-items:center;gap:8px;font-size:13px;color:var(--text3);margin-bottom:1.5rem}
.breadcrumb a:hover{color:var(--text)}
.breadcrumb-sep{opacity:.4}

/* MODAL OVERLAY */
.modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.7);backdrop-filter:blur(8px);z-index:2000;align-items:center;justify-content:center}
.modal-overlay.open{display:flex}
.modal-box{background:var(--bg2);border:1px solid var(--border2);border-radius:var(--r-lg);padding:2rem;max-width:480px;width:calc(100% - 2rem);animation:fadeUp .3s ease}
.modal-title{font-family:'Syne',sans-serif;font-size:20px;font-weight:800;margin-bottom:1rem}

/* TABS */
.tabs{display:flex;gap:4px;background:var(--surface);border:1px solid var(--border);border-radius:var(--r-sm);padding:4px;width:fit-content}
.tab-btn{padding:7px 18px;border-radius:6px;font-size:13px;font-weight:600;cursor:pointer;border:none;background:transparent;color:var(--text2);transition:all .2s;font-family:'DM Sans',sans-serif}
.tab-btn.active{background:var(--accent);color:#fff}
.tab-btn:hover:not(.active){color:var(--text);background:var(--surface2)}
</style>
</head>
<body>
<nav class="navbar">
    <a href="<?=$base?>index.php" class="nav-logo">
        <div class="logo-icon">&#128667;</div>
        TransAuct
    </a>
    <div class="nav-links">
        <a href="<?=$base?>index.php" class="nav-link <?=$pg==='index'&&!$isAdminPage?'active':''?>">Auctions</a>
        <?php if(isLoggedIn()): ?>
            <?php if(isBuyer()): ?>
                <a href="<?=$base?>my_bids.php" class="nav-link <?=$pg==='my_bids'?'active':''?>">My Bids</a>
                <a href="<?=$base?>watchlist.php" class="nav-link <?=$pg==='watchlist'?'active':''?>">Watchlist</a>
            <?php endif; ?>
            <?php if(isSeller()): ?>
                <a href="<?=$base?>post_auction.php" class="nav-link <?=$pg==='post_auction'?'active':''?>">+ List Item</a>
                <a href="<?=$base?>my_listings.php" class="nav-link <?=$pg==='my_listings'?'active':''?>">My Listings</a>
            <?php endif; ?>
            <?php if(isAdmin()): ?>
                <a href="<?=$base?>admin/index.php" class="nav-link <?=$isAdminPage?'active':''?>">&#9889; Admin</a>
            <?php endif; ?>
        <?php endif; ?>
    </div>
    <div class="nav-right">
        <?php if(isLoggedIn()): ?>
            <span class="role-chip chip-<?=$_SESSION['role']?>"><?=ucfirst($_SESSION['role'])?></span>
            <a href="<?=$base?>notifications.php" class="notif-btn" title="Notifications">
                &#128276;<?php if($notifCount>0): ?><span class="notif-badge"><?=$notifCount?></span><?php endif; ?>
            </a>
            <div class="avatar" style="background:<?=$_SESSION['avatar_color']??'#6c63ff'?>;color:#fff;">
                <?=initials($_SESSION['name'])?>
            </div>
            <span style="font-size:13px;color:var(--text2);font-weight:500;"><?=htmlspecialchars(explode(' ',$_SESSION['name'])[0])?></span>
            <a href="<?=$base?>logout.php" class="btn btn-outline btn-sm">Logout</a>
        <?php else: ?>
            <a href="<?=$base?>login.php" class="btn btn-outline btn-sm">Login</a>
            <a href="<?=$base?>register.php" class="btn btn-primary btn-sm">Register Free</a>
        <?php endif; ?>
    </div>
</nav>
