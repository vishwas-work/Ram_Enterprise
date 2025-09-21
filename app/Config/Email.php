<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Email extends BaseConfig
{
    public string $fromEmail;
    public string $fromName;
    public string $recipient;
    public string $protocol;
    public string $SMTPHost;
    public string $SMTPUser;
    public string $SMTPPass;
    public int    $SMTPPort;
    public string $SMTPCrypto;
    public string $mailType = 'html';
    public string $charset = 'UTF-8';
    public bool   $wordWrap = true;
    public int    $SMTPTimeout = 5;
    public bool   $validate = false;
    public int    $priority = 3;
    public string $CRLF = "\r\n";
    public string $newline = "\r\n";
    public bool   $BCCBatchMode = false;
    public int    $BCCBatchSize = 200;
    public bool   $DSN = false;

    public function __construct()
    {
        parent::__construct();

        // Get values from .env file with fallbacks
        $this->fromEmail  = env('email.fromEmail', 'noreply@example.com');
        $this->fromName   = env('email.fromName', 'Ram Enterprises');
        $this->protocol   = env('email.protocol', 'mail');
        $this->SMTPHost   = env('email.SMTPHost');
        $this->SMTPUser   = env('email.SMTPUser');
        $this->SMTPPass   = env('email.SMTPPass');
        $this->SMTPPort   = (int) env('email.SMTPPort', 25);
        $this->SMTPCrypto = env('email.SMTPCrypto'); // 'tls' or 'ssl'
        $this->mailType   = env('email.mailType', 'html');
    }
}