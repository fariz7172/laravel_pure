<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class PingDeviceGates extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'device:ping';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Pings all device gates to check connection status via API 11';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $api = \App\Models\Api::find(11);
        if (!$api) {
            $this->error('API Endpoint (ID: 11) not found.');
            return;
        }

        $url = $api->name;
        $gates = \App\Models\DeviceGate::all();

        foreach ($gates as $gate) {
            if (empty($gate->sn)) continue;

            try {
                $response = \Illuminate\Support\Facades\Http::timeout(5)->post($url, [
                    'sn' => $gate->sn
                ]);

                if ($response->status() === 200) {
                    $gate->flagstatus = 1;
                    $gate->save();
                    $this->info("Gate {$gate->sn} connected.");
                } else {
                    $gate->flagstatus = 0;
                    $gate->save();
                    $this->error("Gate {$gate->sn} returned status {$response->status()}.");
                }
            } catch (\Exception $e) {
                $gate->flagstatus = 0;
                $gate->save();
                $this->error("Gate {$gate->sn} failed: " . $e->getMessage());
            }
        }
    }
}
