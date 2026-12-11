<?php
header("Cache-Control: no-store, no-cache, must-revalidate");
header("Expires: " . date("r"));

$_SESSION['tracked'] = true;
$t_params = '';

if(isset($_SESSION['c_trk']['uid']) && count($_SESSION['c_trk']) > 1){
  $t_params = [];
  foreach($_SESSION['c_trk'] as $sN=>$sV){
    if($sN == 'uid'){ continue; }
    if(empty($sV)){ $sV = 'NAN';}
    $t_params[] = $sN.'='.$sV;
  } $t_params = '?'.implode('&', $t_params);
}$_SESSION['c_trk'] = [];



$REDIR_URL = _PROTO_ . _URL_;
if(_RNREDIR_){
  $homeDat = file(_CACHE_ . 'home.dat');
  $homeDat = array_map('cleanStr', $homeDat);
  $homeDat = cleanArray($homeDat);
  $REDIR_URL = $REDIR_URL . $homeDat[array_rand($homeDat)] . _EXT_;
}

//Временное явление
if(isset($_GET[_RMARK_]) && !empty($_GET[_RMARK_])){
  $_SESSION['sub_iddqd'] = $_GET[_RMARK_];
}


$ext_url = str_replace('#PAGE#', urlencode($REDIR_URL), _R_URL_);
$ext_url = str_replace('#CB#', getCB(), $ext_url);

if(_CLOAK_ === 1){
    header("Location: $ext_url" );
}else{
    $_SESSION['n_url'] = $REDIR_URL;
    header("Location: " . $REDIR_URL . $t_params);
}

exit;


function getCB(int $length = 9): string
{
    if ($length < 1) {
        throw new InvalidArgumentException('Длина должна быть не меньше 1.');
    }

    // Первая цифра: 1–9 (без ведущего нуля)
    $result = (string) random_int(1, 9);

    // Остальные цифры: 0–9
    for ($i = 1; $i < $length; $i++) {
        $result .= random_int(0, 9);
    }

    return $result;
}
