<?php

namespace App\Services;

use App\Models\User;

class DeviceLimitService
{
    public function registerDevice(User $user){
        $devicesInfo = $this->getDevicesInfo();
    }

    private function getDevicesInfo(){
        
    }
}
