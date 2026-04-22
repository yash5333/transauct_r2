<?php
require '../includes/db.php';
requireRole('admin');

if(isset($_GET['action'])&&isset($_GET['id'])){
    $id=intval($_GET['id']);
    if($_GET['action']==='verify') $conn->query("UPDATE users SET is_verified=NOT is_verified WHERE id=$id AND role!='admin'");
    header('Location: users.php');exit;
}

$users=$conn->query("
    SELECT u.*,
        (SELECT COUNT(*) FROM auctions a WHERE a.seller_id=u.id) listings,
        (SELECT COUNT(*) FROM bids b WHERE b.buyer_id=u.id) bids_placed
    FROM users u ORDER BY u.created_at DESC
");
include '../includes/header.php';
?>
<div class="container page">
    <div class="page-header" style="display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:12px">
        <div><div class="page-title">&#128101; Manage Users</div><div class="page-sub">All registered platform users</div></div>
        <a href="index.php" class="btn btn-outline btn-sm">&larr; Dashboard</a>
    </div>
    <div class="card" style="padding:0;overflow:hidden">
        <div class="table-wrap">
        <table>
            <thead><tr><th>User</th><th>Role</th><th>Contact</th><th>Activity</th><th>Joined</th><th>Verified</th><th>Action</th></tr></thead>
            <tbody>
            <?php while($u=$users->fetch_assoc()): ?>
            <tr>
                <td>
                    <div style="display:flex;align-items:center;gap:10px">
                        <div class="avatar" style="background:<?=$u['avatar_color']?>;color:#fff;font-size:11px"><?=initials($u['name'])?></div>
                        <div>
                            <div style="font-weight:600;font-size:14px"><?=htmlspecialchars($u['name'])?></div>
                            <?php if($u['company']): ?><div style="font-size:11px;color:var(--text3)"><?=htmlspecialchars($u['company'])?></div><?php endif; ?>
                        </div>
                    </div>
                </td>
                <td><span class="role-chip chip-<?=$u['role']?>"><?=ucfirst($u['role'])?></span></td>
                <td style="font-size:12px;color:var(--text2)">
                    <?=htmlspecialchars($u['email'])?><br>
                    <?php if($u['phone']): ?><?=htmlspecialchars($u['phone'])?><?php endif; ?>
                </td>
                <td style="font-size:13px">
                    <?php if($u['role']==='seller'): ?><span style="color:var(--accent)"><?=$u['listings']?> listings</span>
                    <?php elseif($u['role']==='buyer'): ?><span style="color:var(--green)"><?=$u['bids_placed']?> bids</span>
                    <?php else: ?>&mdash;<?php endif; ?>
                </td>
                <td style="font-size:12px;color:var(--text3)"><?=date('d M Y',strtotime($u['created_at']))?></td>
                <td>
                    <?php if($u['is_verified']): ?>
                        <span style="color:var(--green);font-size:13px">&#9989; Yes</span>
                    <?php else: ?>
                        <span style="color:var(--text3);font-size:13px">&mdash;</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if($u['role']!=='admin'): ?>
                    <a href="?action=verify&id=<?=$u['id']?>" class="btn btn-ghost btn-sm">
                        <?=$u['is_verified']?'Unverify':'Verify'?>
                    </a>
                    <?php else: ?><span style="color:var(--text3);font-size:13px">Admin</span><?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
