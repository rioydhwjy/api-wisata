<?php

namespace App\Controllers;

use App\Models\PlaceModel;
use App\Models\RatingModel;
use App\Models\UserModel;

class Home extends BaseController
{
    public function index(): string
    {
        $sourceQuery = trim((string) $this->request->getGet('place_source'));
        $sourcePlaces = [];
        $sourceError = null;
        if ($sourceQuery !== '') {
            try {
                $sourcePlaces = $this->searchOpenStreetMap(mb_substr($sourceQuery, 0, 100));
            } catch (\RuntimeException $exception) {
                $sourceError = $exception->getMessage();
            } catch (\Throwable) {
                $sourceError = 'Pencarian OpenStreetMap sedang tidak tersedia. Coba lagi nanti.';
            }
        }

        $storageAvailable = true;
        try {
            $places = (new PlaceModel())->where('source_url IS NOT NULL')->orderBy('place_name', 'ASC')->findAll();
            $users = (new UserModel())->where('data_origin', 'operator')->orderBy('user_id', 'DESC')->findAll();
            $ratings = (new RatingModel())
                ->select('ratings.*, places.place_name, users.location')
                ->join('places', 'places.place_id = ratings.place_id')
                ->join('users', 'users.user_id = ratings.user_id')
                ->where('ratings.data_origin', 'operator')
                ->orderBy('ratings.rating_id', 'DESC')
                ->findAll();
        } catch (\Throwable) {
            $places = [];
            $users = [];
            $ratings = [];
            $storageAvailable = false;
        }

        $integration = $this->crossAppOverview(count($places));

        return view('wisata_workspace', [
            'hubAppUrl' => rtrim((string) env('APPS_HUB_URL', 'http://localhost:8080/'), '/') . '/',
            'pilotsAppUrl' => rtrim((string) env('APPS_PILOTS_URL', 'http://localhost:8081/'), '/') . '/',
            'places' => $places,
            'users' => $users,
            'ratings' => $ratings,
            'storageAvailable' => $storageAvailable,
            'sourceQuery' => $sourceQuery,
            'sourcePlaces' => $sourcePlaces,
            'sourceError' => $sourceError,
            'tab' => (string) ($this->request->getGet('tab') ?? 'places'),
            'integration' => $integration,
            'notice' => session()->getFlashdata('workspaceNotice'),
            'error' => session()->getFlashdata('workspaceError'),
        ]);
    }

    private function crossAppOverview(int $localPlaceCount): array
    {
        $cache = service('cache');
        $cached = $cache->get('wisata_cross_app_overview');
        if (is_array($cached)) {
            $cached['places'] = $localPlaceCount;
            return $cached;
        }

        $overview = ['places' => $localPlaceCount, 'pilots' => null, 'gsgSchedules' => null, 'pilotStatus' => 'Belum terhubung', 'gsgStatus' => 'Belum terhubung'];

        $pilotUrl = rtrim((string) env('PILOTS_API_URL', env('APPS_PILOTS_URL', 'http://localhost:8081/')), '/') . '/api/pilots';
        $pilotToken = (string) env('PILOTS_API_TOKEN', env('API_BEARER_TOKEN', ''));
        if (strlen(trim($pilotToken)) >= 32) {
            try {
                $response = service('curlrequest', ['connect_timeout' => 4, 'timeout' => 8, 'headers' => ['Accept' => 'application/json', 'Authorization' => 'Bearer ' . trim($pilotToken), 'User-Agent' => 'WisataNetworkOverview/1.0']])->get($pilotUrl);
                $payload = json_decode($response->getBody(), true);
                $overview['pilots'] = is_array($payload['data'] ?? null) ? count($payload['data']) : (is_numeric($payload['total'] ?? null) ? (int) $payload['total'] : null);
                $overview['pilotStatus'] = $response->getStatusCode() === 200 ? 'Terhubung' : 'Tidak tersedia';
            } catch (\Throwable) {
                $overview['pilotStatus'] = 'Tidak dapat dijangkau';
            }
        }

        $gsgUrl = rtrim((string) env('GSG_API_URL', env('APPS_HUB_URL', 'http://localhost:8080/')), '/') . '/api/network/overview';
        $gsgToken = (string) env('GSG_API_TOKEN', env('API_ACCESS_TOKEN', env('API_BEARER_TOKEN', '')));
        if (strlen(trim($gsgToken)) >= 32) {
            try {
                $ch = curl_init($gsgUrl);
                curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_HEADER => true, CURLOPT_TIMEOUT => 8, CURLOPT_CONNECTTIMEOUT => 4, CURLOPT_HTTPHEADER => ['Accept: application/json', 'Authorization: Bearer ' . trim($gsgToken), 'User-Agent: WisataNetworkOverview/1.0']]);
                $raw = (string) curl_exec($ch);
                $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
                $hs = (int) curl_getinfo($ch, CURLINFO_HEADER_SIZE);
                curl_close($ch);
                $body = substr($raw, $hs);
                if ($code !== 200) { throw new \RuntimeException('HTTP ' . $code . ' body=' . mb_substr($body, 0, 200) . ' hdr=' . mb_substr(str_replace(["\r", "\n"], ' ', substr($raw, 0, $hs)), 0, 300)); }
                $payload = json_decode($body, true);
                $overview['gsgSchedules'] = is_numeric($payload['schedules'] ?? null) ? (int) $payload['schedules'] : null;
                $overview['gsgStatus'] = 'Terhubung';
            } catch (\Throwable $e) {
                log_message('error', 'GSG overview gagal ({url}): {msg}', ['url' => $gsgUrl, 'msg' => $e->getMessage()]);
                error_log('GSG overview gagal ' . $gsgUrl . ': ' . $e->getMessage());
                $overview['gsgStatus'] = 'Tidak dapat dijangkau (' . mb_substr($e->getMessage(), 0, 700) . ' len=' . strlen($gsgToken) . ' sha=' . substr(sha1(trim($gsgToken)), 0, 8) . ' url=' . $gsgUrl . ')';
            }
        }

        $failed = in_array('Tidak dapat dijangkau', [$overview['pilotStatus'], $overview['gsgStatus']], true);
        $cache->save('wisata_cross_app_overview', $overview, ($failed || $overview['gsgSchedules'] === null) ? 15 : 300);
        return $overview;
    }

    private function searchOpenStreetMap(string $query): array
    {
        if (mb_strlen($query) < 3) {
            return [];
        }

        $cache = service('cache');
        $cacheKey = 'tapak_nominatim_' . sha1(mb_strtolower($query));
        $cached = $cache->get($cacheKey);
        if (is_array($cached)) {
            return $cached;
        }

        $lastLookup = $cache->get('tapak_nominatim_last_lookup');
        if (is_numeric($lastLookup) && microtime(true) - (float) $lastLookup < 1.1) {
            throw new \RuntimeException('Tunggu sebentar sebelum melakukan pencarian tempat berikutnya.');
        }
        $cache->save('tapak_nominatim_last_lookup', microtime(true), 2);

        $client = service('curlrequest', [
            'connect_timeout' => 4,
            'timeout'         => 9,
            'headers'         => [
                'Accept'     => 'application/json',
                'User-Agent' => 'TapakWisata/1.0 (operator search)',
            ],
        ]);
        $response = $client->get('https://nominatim.openstreetmap.org/search', [
            'query' => [
                'q'              => $query,
                'format'         => 'jsonv2',
                'addressdetails' => 1,
                'extratags'      => 1,
                'namedetails'    => 1,
                'limit'          => 8,
            ],
        ]);
        $payload = json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR);
        $results = [];

        foreach ($payload as $place) {
            $address = is_array($place['address'] ?? null) ? $place['address'] : [];
            $name = $place['namedetails']['name'] ?? null;
            if (! is_string($name) || trim($name) === '') {
                $name = trim(explode(',', (string) ($place['display_name'] ?? ''))[0]);
            }
            if ($name === '') {
                continue;
            }

            $results[] = [
                'osm_type' => (string) ($place['osm_type'] ?? ''),
                'osm_id' => (string) ($place['osm_id'] ?? ''),
                'place_name' => $name,
                'category' => trim(str_replace('_', ' ', (string) ($place['type'] ?? $place['class'] ?? 'place'))),
                'city' => (string) ($address['city'] ?? $address['town'] ?? $address['village'] ?? $address['municipality'] ?? $address['county'] ?? $address['state'] ?? ''),
                'latitude' => (string) ($place['lat'] ?? ''),
                'longitude' => (string) ($place['lon'] ?? ''),
                'source_url' => 'https://www.openstreetmap.org/' . rawurlencode((string) ($place['osm_type'] ?? 'node')) . '/' . rawurlencode((string) ($place['osm_id'] ?? '')),
            ];
        }

        $cache->save($cacheKey, $results, 1800);

        return $results;
    }
}
