<?php

namespace App\Controllers;

use App\Mapper\Messages\MessageXmlMapper;
use App\Models\OutboundMessageService;
use App\Models\SureScriptAdapter;
use App\Repositories\IncomingMessageService;
use App\Repositories\MessageRepository;
use Exception;

class Connectivity extends BaseController
{
    public function __construct()
    {
        $this->outboundMessageService = new OutboundMessageService();
    }

    public function index()
    {
        $options = [
            'certificate' => env('SURESCRIPT_CERT_PATH'),
            'certificate_type' => "PEM",
        ];
        $url = 'https://smr.surescripts.net/Connectivity';
        $result =  $this->outboundMessageService->send("", $url, $options);
        return $result;
    }

}