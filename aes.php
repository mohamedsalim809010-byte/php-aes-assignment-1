<?php
function getKey($pass){ return hash('sha256',$pass,true); }

$result = '';
$error = '';

if($_SERVER['REQUEST_METHOD']==='POST'){
    $text = trim($_POST['inputText'] ?? '');
    $key  = trim($_POST['key'] ?? '');

    if(isset($_POST['encrypt'])){
        if($text!=='' && $key!==''){
            $k = getKey($key);
            $ivlen = openssl_cipher_iv_length('AES-256-CBC');
            $iv = openssl_random_pseudo_bytes($ivlen);
            $enc = openssl_encrypt($text,'AES-256-CBC',$k,OPENSSL_RAW_DATA,$iv);
            $result = base64_encode($iv.$enc);
        }
    }

    if(isset($_POST['decrypt'])){
        if($text!=='' && $key!==''){
            $data = base64_decode($text);
            $k = getKey($key);
            $ivlen = openssl_cipher_iv_length('AES-256-CBC');
            $iv = substr($data,0,$ivlen);
            $enc = substr($data,$ivlen);
            $dec = openssl_decrypt($enc,'AES-256-CBC',$k,OPENSSL_RAW_DATA,$iv);
            $result = $dec;
        }
    }
}
?>
<!doctype html>
<html lang="ar">
<head>
<meta charset="utf-8">
<title>AES</title>
<style>
body{font-family:Arial;direction:rtl;padding:20px;max-width:700px;margin:auto;}
textarea{width:100%;height:150px;}
input{width:100%;padding:8px;margin-top:10px;}
button{padding:10px 15px;margin-top:10px;}
.output{margin-top:15px;background:#eee;padding:10px;white-space:pre-wrap;}
</style>
</head>
<body>

<form method="post">
<textarea name="inputText"><?=htmlspecialchars($_POST['inputText'] ?? '')?></textarea>
<input type="text" name="key" value="<?=htmlspecialchars($_POST['key'] ?? '')?>" placeholder="Key">
<button name="encrypt">تشفير</button>
<button name="decrypt">فك تشفير</button>
</form>

<?php if($result!==''): ?>
<div class="output"><?=htmlspecialchars($result)?></div>
<?php endif; ?>

</body>
</html>
