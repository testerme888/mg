<?php

namespace App\Services;

interface OLogger
{

    public function setTableHeader();

    public function tableRow();

    public function startOLogger();

    public function bulidTable($headerColor = 'dark', $striped = false, $hovered  = false);

    public function alert($color, $message);

    public function error($message);

    public function success($message);

    public function info($message);

    public function warning($message);

    public function card($message, $valuesArray);

    public function valueCard($key, $value, $background = "light", $border = "0", $keycolor = "dark", $valuecolor = "dark");

    public function groupCard($message, $valuesArray);

    public function buildGroup($md);
}
