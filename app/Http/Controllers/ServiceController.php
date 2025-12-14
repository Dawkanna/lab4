<?php

namespace App\Http\Controllers;

use App\Services\MessageService;

class ServiceController extends Controller
{
    protected $service;

    public function __construct(MessageService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        return $this->service->getMessage();
    }
}
