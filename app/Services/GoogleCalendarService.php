<?php
declare(strict_types=1);

/**
 * Pure-PHP cURL Google Calendar API v3 Service (OAuth2 Refresh Token Flow)
 */
class GoogleCalendarService
{
    private const AUTH_URL = 'https://accounts.google.com/o/oauth2/v2/auth';
    private const TOKEN_URL = 'https://oauth2.googleapis.com/token';
    private const CALENDAR_API = 'https://www.googleapis.com/calendar/v3';

    private array $config;

    public function __construct()
    {
        require_once APP_PATH . '/Models/CmsContent.php';
        $all = require CONFIG_PATH . '/config.php';
        $this->config = $all['google'] ?? [];
        $cid = CmsContent::getSetting('google_client_id', '');
        $csec = CmsContent::getSetting('google_client_secret', '');
        if ($cid !== '') $this->config['client_id'] = $cid;
        if ($csec !== '') $this->config['client_secret'] = $csec;
    }

    public function getAuthUrl(string $state = 'tutor'): string
    {
        $params = [
            'client_id' => $this->config['client_id'] ?? '',
            'redirect_uri' => $this->config['redirect_uri'] ?? base_url('google/callback'),
            'response_type' => 'code',
            'scope' => 'https://www.googleapis.com/auth/calendar.events https://www.googleapis.com/auth/calendar.readonly',
            'access_type' => 'offline',
            'prompt' => 'consent',
            'state' => $state,
        ];
        return self::AUTH_URL . '?' . http_build_query($params);
    }

    public function exchangeCode(string $code): ?array
    {
        $resp = $this->httpPost(self::TOKEN_URL, [
            'code' => $code,
            'client_id' => $this->config['client_id'] ?? '',
            'client_secret' => $this->config['client_secret'] ?? '',
            'redirect_uri' => $this->config['redirect_uri'] ?? base_url('google/callback'),
            'grant_type' => 'authorization_code',
        ]);
        return !empty($resp['access_token']) ? $resp : null;
    }

    public function refreshAccessToken(string $refreshToken): ?string
    {
        if (empty($refreshToken) || empty($this->config['client_id'])) {
            return null;
        }

        $resp = $this->httpPost(self::TOKEN_URL, [
            'refresh_token' => $refreshToken,
            'client_id' => $this->config['client_id'],
            'client_secret' => $this->config['client_secret'] ?? '',
            'grant_type' => 'refresh_token',
        ]);
        return $resp['access_token'] ?? null;
    }

    public function createEvent(string $refreshToken, array $eventData): ?string
    {
        $token = $this->refreshAccessToken($refreshToken);
        if (!$token) {
            return null;
        }

        $payload = [
            'summary' => $eventData['summary'] ?? 'Kabyankur Recitation Class',
            'description' => $eventData['description'] ?? '',
            'start' => ['dateTime' => $eventData['start_iso'], 'timeZone' => 'Asia/Kolkata'],
            'end' => ['dateTime' => $eventData['end_iso'], 'timeZone' => 'Asia/Kolkata'],
        ];

        if (!empty($eventData['attendees'])) {
            $payload['attendees'] = array_map(fn($email) => ['email' => $email], $eventData['attendees']);
        }

        $resp = $this->httpJson('POST', self::CALENDAR_API . '/calendars/primary/events', $token, $payload);
        return $resp['id'] ?? null;
    }

    public function updateEvent(string $refreshToken, string $eventId, array $eventData): bool
    {
        $token = $this->refreshAccessToken($refreshToken);
        if (!$token || empty($eventId)) {
            return false;
        }

        $payload = [];
        if (isset($eventData['summary'])) $payload['summary'] = $eventData['summary'];
        if (isset($eventData['description'])) $payload['description'] = $eventData['description'];
        if (isset($eventData['start_iso'])) $payload['start'] = ['dateTime' => $eventData['start_iso'], 'timeZone' => 'Asia/Kolkata'];
        if (isset($eventData['end_iso'])) $payload['end'] = ['dateTime' => $eventData['end_iso'], 'timeZone' => 'Asia/Kolkata'];
        if (isset($eventData['status'])) $payload['status'] = $eventData['status'];

        $resp = $this->httpJson('PATCH', self::CALENDAR_API . '/calendars/primary/events/' . urlencode($eventId), $token, $payload);
        return !empty($resp['id']);
    }

    public function deleteEvent(string $refreshToken, string $eventId): bool
    {
        $token = $this->refreshAccessToken($refreshToken);
        if (!$token || empty($eventId)) {
            return false;
        }
        $ch = curl_init(self::CALENDAR_API . '/calendars/primary/events/' . urlencode($eventId));
        curl_setopt_array($ch, [
            CURLOPT_CUSTOMREQUEST => 'DELETE',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $token],
        ]);
        curl_exec($ch);
        $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        return $code >= 200 && $code < 300;
    }

    private function httpPost(string $url, array $fields): array
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query($fields),
            CURLOPT_RETURNTRANSFER => true,
        ]);
        $raw = curl_exec($ch);
        curl_close($ch);
        return json_decode((string)$raw, true) ?: [];
    }

    private function httpJson(string $method, string $url, string $token, array $payload): array
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $token,
                'Content-Type: application/json',
            ],
        ]);
        $raw = curl_exec($ch);
        curl_close($ch);
        return json_decode((string)$raw, true) ?: [];
    }
}
