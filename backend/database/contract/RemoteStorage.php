<?php

namespace Database\contract;
use mysqli;

interface RemoteStorage
{
    public function getMysqliObject(): mysqli;
}
