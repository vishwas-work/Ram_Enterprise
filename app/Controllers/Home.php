<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('home');
    }

    public function plcHmi(): string
    {
        return view('plc-hmi');
    }

    public function labView(): string
    {
        return view('lab-view');
    }
    public function controlPanel(): string
    {
        return view('control-panel');
    }

    public function enduranceTest(): string
    {
        return view('endurance-test');
    }

    public function eol(): string
    {
        return view('eol');
    }

    public function iot(): string
    {
        return view('iot');
    }
}
