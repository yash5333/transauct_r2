<?php
require 'includes/db.php';
if(isLoggedIn()){header('Location: index.php');exit;}
$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $email=trim($_POST['email']);
    $pass=$_POST['password'];
    $stmt=$conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param('s',$email);$stmt->execute();
    $user=$stmt->get_result()->fetch_assoc();
    if($user&&password_verify($pass,$user['password'])){
        $_SESSION['user_id']=$user['id'];$_SESSION['name']=$user['name'];
        $_SESSION['role']=$user['role'];$_SESSION['avatar_color']=$user['avatar_color']??'#6c63ff';
        $redir=$_SESSION['redirect']??'';unset($_SESSION['redirect']);
        header('Location: '.($user['role']==='admin'?'admin/index.php':($redir?:'/index.php')));exit;
    } else $err='Invalid email or password.';
}
include 'includes/header.php';
?>
<div class="container page" style="max-width:460px;margin:0 auto">
    <div style="text-align:center;margin-bottom:2rem;animation:fadeUp .4s ease both">
        <div style="font-size:40px;margin-bottom:12px">&#128667;</div>
        <h1 style="font-family:'Syne',sans-serif;font-size:26px;font-weight:800;letter-spacing:-.5px">Welcome back</h1>
        <p style="color:var(--text2);font-size:14px;margin-top:4px">Sign in to your TransAuct account</p>
    </div>

    <div class="card" style="animation:fadeUp .4s .1s ease both">
        <?php if($err): ?><div class="alert alert-error">&#10060; <?=$err?></div><?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input class="form-input" type="email" name="email" required placeholder="you@example.com" autofocus>
            </div>
            <div class="form-group" style="margin-bottom:1.5rem">
                <label class="form-label">Password</label>
                <input class="form-input" type="password" name="password" required placeholder="••••••••">
            </div>
            <button type="submit" class="btn btn-primary btn-full btn-lg">Sign In &rarr;</button>
        </form>

        <div class="divider"></div>
        <p style="text-align:center;font-size:14px;color:var(--text2)">
            No account? <a href="register.php" style="color:var(--accent);font-weight:600">Register free</a>
        </p>
    </div>

    <div class="card" style="margin-top:12px;animation:fadeUp .4s .2s ease both">
        <div style="font-size:12px;color:var(--text3);font-weight:600;margin-bottom:8px;text-transform:uppercase;letter-spacing:.05em">Demo Accounts &middot; password: <code style="font-family:'JetBrains Mono',monospace;color:var(--accent)">password</code></div>
        <div style="display:flex;flex-direction:column;gap:6px">
            <?php foreach([
                ['admin','admin@transauct.com','chip-admin','Admin Panel'],
                ['seller','seller@transauct.com','chip-seller','List & Manage'],
                ['buyer','buyer@transauct.com','chip-buyer','Bid & Buy'],
            ] as [$role,$email,$chip,$desc]): ?>
            <button onclick="document.querySelector('[name=email]').value='<?=$email?>';document.querySelector('[name=password]').value='password';document.querySelector('form').submit()"
                style="display:flex;align-items:center;gap:10px;background:var(--bg2);border:1px solid var(--border);border-radius:var(--r-sm);padding:8px 12px;cursor:pointer;transition:.15s;text-align:left;color:var(--text)"
                onmouseover="this.style.borderColor='var(--border2)'" onmouseout="this.style.borderColor='var(--border)'">
                <span class="role-chip <?=$chip?>"><?=ucfirst($role)?></span>
                <span style="font-size:13px;flex:1"><?=$email?></span>
                <span style="font-size:12px;color:var(--text3)"><?=$desc?></span>
            </button>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
