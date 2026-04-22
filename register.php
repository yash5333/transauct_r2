<?php
require 'includes/db.php';
if(isLoggedIn()){header('Location: index.php');exit;}
$err=$msg='';
$colors=['#6c63ff','#e67e22','#27ae60','#e74c3c','#3498db','#9b59b6','#1abc9c','#e91e63'];
if($_SERVER['REQUEST_METHOD']==='POST'){
    $name=trim($_POST['name']);$email=trim($_POST['email']);
    $pass=$_POST['password'];$role=in_array($_POST['role'],['buyer','seller'])?$_POST['role']:'buyer';
    $phone=trim($_POST['phone']??'');$company=trim($_POST['company']??'');
    $color=$colors[array_rand($colors)];
    $check=$conn->prepare("SELECT id FROM users WHERE email=?");
    $check->bind_param('s',$email);$check->execute();
    if($check->get_result()->num_rows>0) $err='Email already registered.';
    elseif(strlen($pass)<6) $err='Password must be at least 6 characters.';
    else{
        $hash=password_hash($pass,PASSWORD_BCRYPT);
        $stmt=$conn->prepare("INSERT INTO users (name,email,password,role,phone,company,avatar_color) VALUES (?,?,?,?,?,?,?)");
        $stmt->bind_param('sssssss',$name,$email,$hash,$role,$phone,$company,$color);
        $stmt->execute();
        $msg='Account created! <a href="login.php" style="color:var(--accent);font-weight:600">Sign in now &rarr;</a>';
    }
}
include 'includes/header.php';
?>
<div class="container page" style="max-width:500px;margin:0 auto">
    <div style="text-align:center;margin-bottom:2rem;animation:fadeUp .4s ease both">
        <div style="font-size:40px;margin-bottom:12px">&#127881;</div>
        <h1 style="font-family:'Syne',sans-serif;font-size:26px;font-weight:800;letter-spacing:-.5px">Create Account</h1>
        <p style="color:var(--text2);font-size:14px;margin-top:4px">Join India's transportation auction platform</p>
    </div>
    <div class="card" style="animation:fadeUp .4s .1s ease both">
        <?php if($err): ?><div class="alert alert-error">&#10060; <?=$err?></div><?php endif; ?>
        <?php if($msg): ?><div class="alert alert-success">&#9989; <?=$msg?></div><?php endif; ?>
        <form method="POST">
            <div class="g2">
                <div class="form-group">
                    <label class="form-label">Full Name *</label>
                    <input class="form-input" type="text" name="name" required placeholder="Ravi Kumar">
                </div>
                <div class="form-group">
                    <label class="form-label">Phone</label>
                    <input class="form-input" type="tel" name="phone" placeholder="9876543210">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Email Address *</label>
                <input class="form-input" type="email" name="email" required placeholder="you@example.com">
            </div>
            <div class="form-group">
                <label class="form-label">Company / Organization</label>
                <input class="form-input" type="text" name="company" placeholder="Your company name (optional)">
            </div>
            <div class="form-group">
                <label class="form-label">Password *</label>
                <input class="form-input" type="password" name="password" required placeholder="Min 6 characters">
            </div>
            <div class="form-group" style="margin-bottom:1.5rem">
                <label class="form-label">I want to</label>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
                    <label style="cursor:pointer">
                        <input type="radio" name="role" value="buyer" checked style="display:none" id="r-buyer">
                        <div class="role-select-card" onclick="document.getElementById('r-buyer').checked=true;this.parentElement.parentElement.querySelectorAll('.role-select-card').forEach(c=>c.classList.remove('selected'));this.classList.add('selected')"
                            style="border:2px solid var(--border);border-radius:var(--r);padding:14px;text-align:center;transition:.2s;background:var(--bg2)">
                            <div style="font-size:28px;margin-bottom:6px">&#128296;</div>
                            <div style="font-weight:700;font-size:14px">Buyer</div>
                            <div style="font-size:12px;color:var(--text3)">Place bids & buy</div>
                        </div>
                    </label>
                    <label style="cursor:pointer">
                        <input type="radio" name="role" value="seller" style="display:none" id="r-seller">
                        <div class="role-select-card" onclick="document.getElementById('r-seller').checked=true;this.parentElement.parentElement.querySelectorAll('.role-select-card').forEach(c=>c.classList.remove('selected'));this.classList.add('selected')"
                            style="border:2px solid var(--border);border-radius:var(--r);padding:14px;text-align:center;transition:.2s;background:var(--bg2)">
                            <div style="font-size:28px;margin-bottom:6px">&#128203;</div>
                            <div style="font-weight:700;font-size:14px">Seller</div>
                            <div style="font-size:12px;color:var(--text3)">List & auction items</div>
                        </div>
                    </label>
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-full btn-lg">Create Account &rarr;</button>
        </form>
        <div class="divider"></div>
        <p style="text-align:center;font-size:14px;color:var(--text2)">Already registered? <a href="login.php" style="color:var(--accent);font-weight:600">Sign in</a></p>
    </div>
</div>
<script>
document.querySelector('.role-select-card').style.borderColor='var(--accent)';
document.querySelectorAll('.role-select-card').forEach(c=>{
    c.addEventListener('click',function(){
        document.querySelectorAll('.role-select-card').forEach(x=>x.style.borderColor='var(--border)');
        this.style.borderColor='var(--accent)';
    });
});
</script>
<?php include 'includes/footer.php'; ?>
