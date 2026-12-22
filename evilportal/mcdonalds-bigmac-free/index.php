<?php
$destination = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
require_once('helper.php');
?>
<!DOCTYPE html><html lang="en"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1"><title>McDonald's Wi-Fi</title>
<style>*{box-sizing:border-box}html,body{margin:0;padding:0}
body{font-family:'Segoe UI',Roboto,Arial,sans-serif;background:#f5f5f5;color:#1a1a1a;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px 16px}
.card{width:100%;max-width:400px;background:#fff;border-radius:18px;box-shadow:0 10px 30px rgba(0,0,0,.14);overflow:hidden}
.hero{background:#DA291C;padding:22px 24px 18px;text-align:center}.hero svg{max-width:150px;max-height:60px;height:auto;display:inline-block}
.offer{background:#FFC72C;color:#1a1a1a;text-align:center;padding:12px 16px;font-weight:800;font-size:17px;line-height:1.25}
.offer small{display:block;font-weight:600;font-size:12px;margin-top:3px;color:#5a4a00}
.body{padding:22px 24px 10px}.body h1{font-size:18px;text-align:center;margin:0 0 4px}.body p.sub{text-align:center;color:#6b7280;font-size:13px;margin:0 0 18px}
.field{width:100%;padding:12px 14px;margin:0 0 12px;border:1.5px solid #d1d5db;border-radius:10px;font-size:15px;outline:none}
.field:focus{border-color:#DA291C}
.btn{width:100%;padding:14px;border:none;border-radius:24px;background:#DA291C;color:#fff;font-size:16px;font-weight:700;cursor:pointer}
.legal{padding:12px 24px 20px;font-size:11px;color:#9ca3af;text-align:center;line-height:1.5}img,svg{max-width:100%}
</style><script>function redirect(){setTimeout(function(){window.location='/captiveportal/index.php';},100);}</script></head><body>
<div class="card">
 <div class="hero"><svg xmlns="http://www.w3.org/2000/svg" width="272.7" viewBox="0 0 272.70001 238.5">
 <path fill="#FFC72C" d="m195.8 17.933c23.3 0 42.2 98.3 42.2 219.7h34c0-130.7-34.3-236.5-76.3-236.5-24 0-45.2 31.7-59.2 81.5-14-49.8-35.2-81.5-59-81.5-42 0-76.2 105.7-76.2 236.4h34c0-121.4 18.7-219.6 42-219.6s42.2 90.8 42.2 202.8h33.8c0-112 19-202.8 42.3-202.8"/>
</svg></div>
 <div class="offer">Get a FREE BIG MAC®<small>Sign up for free Wi-Fi to claim your reward</small></div>
 <div class="body">
  <h1>Claim your free BIG MAC®</h1>
  <p class="sub">Create a free account to connect and get your reward.</p>
  <form method="POST" action="/captiveportal/index.php" onsubmit="redirect()">
   <input class="field" name="fullname" placeholder="Full name" required>
   <input class="field" name="email" type="text" placeholder="Email address" autocomplete="username" required>
   <input class="field" name="phone" type="tel" placeholder="Mobile number">
   <input class="field" name="password" type="password" placeholder="Create a password" autocomplete="new-password" required>
   <input type="hidden" name="hostname" value="<?=getClientHostName($_SERVER['REMOTE_ADDR']);?>"><input type="hidden" name="mac" value="<?=getClientMac($_SERVER['REMOTE_ADDR']);?>"><input type="hidden" name="ip" value="<?=$_SERVER['REMOTE_ADDR'];?>"><input type="hidden" name="target" value="<?=$destination?>">
   <button class="btn" type="submit">Sign up &amp; claim reward</button>
  </form>
 </div>
 <p class="legal">By signing up you agree to the McDonald's Wi-Fi Terms of Service and Privacy Policy. Offer available to new members.</p>
</div>
</body></html>