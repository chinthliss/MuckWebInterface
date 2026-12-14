<?php


namespace App;

use App\User as User;
use Carbon\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class HostLogManager
{

    public function logHost(string $ip, ?User $user): void
    {
        if (!$user) return;
        //Not ideal, but we don't want to log proxy entries in production, and in testing everything comes from localhost
        if (App::environment() === 'production' && $ip === '127.0.0.1') {
            Log::Debug("Disregarded logging a host because it was from 127.0.0.1, User= $user");
            return;
        }

        $character = $user->getCharacter();
        $hostname = gethostbyaddr($ip);
        DB::table('log_hosts')->upsert([
            'host_ip' => $ip,
            'aid' => $user->id(),
            'plyr_ref' => $character ? $character->dbref : -1, // To match existing format
            'game_code' => config('muck.code'),
            'host_name' => $hostname,
            'plyr_name' => $character?->name,
            'plyr_tstamp' => $character?->createdTimestamp->timestamp,
            'tstamp' => Carbon::now()->timestamp
        ], ['host_ip', 'aid', 'plyr_ref', 'game_code'], ['host_name', 'plyr_name', 'plyr_tstamp', 'tstamp']);
    }

    public function getLastTimestampForUser(User $user): ?Carbon
    {
        $value = DB::table('log_hosts')->where([
            'aid' => $user->id(),
            'game_code' => config('muck.code')
        ])->value('tstamp');
        return $value ? Carbon::createFromTimestamp($value) : null;
    }

    public function getAllLoginsForUser(User $user): array
    {
        $rows = DB::table('log_hosts')->where([
            'aid' => $user->id(),
        ])->select([
            'host_ip', 'host_name', 'tstamp'
        ])->orderBy('tstamp', direction: 'desc')->get();

        $result = [];
        foreach ($rows as $row) {
            $result[] = [
                'when' => Carbon::createFromTimestamp($row->tstamp),
                'ip' => $row->host_ip,
                'hostname' => $row->host_name
            ];
        }
        return $result;
    }

    public function getMostRecentLoginsForUser(User $user): array
    {
        $rows = DB::table('log_hosts')
            ->select(DB::raw('max(tstamp) as tstamp, host_ip, host_name'))
            ->groupBy('host_ip', 'host_name')
            ->where('aid', '=', $user->id())
            ->orderBy('tstamp', direction: 'desc')
            ->get();

        $result = [];
        foreach ($rows as $row) {
            $result[] = [
                'when' => Carbon::createFromTimestamp($row->tstamp),
                'ip' => $row->host_ip,
                'hostname' => $row->host_name
            ];
        }
        return $result;
    }

}
