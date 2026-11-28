<?php

namespace App\Support\Socialite;

use Firebase\JWT\JWT;
use Firebase\JWT\JWK;
use Illuminate\Support\Arr;
use Laravel\Socialite\Two\AbstractProvider;
use Laravel\Socialite\Two\InvalidStateException;
use Laravel\Socialite\Two\ProviderInterface;
use Laravel\Socialite\Two\User;

class AppleProvider extends AbstractProvider implements ProviderInterface
{
    public const IDENTIFIER = 'APPLE';

    /**
     * The separating character for the requested scopes.
     */
    protected $scopeSeparator = ' ';

    /**
     * The scopes being requested.
     */
    protected $scopes = ['name', 'email'];

    /**
     * The encoding style of the request query string.
     */
    protected $encodingType = PHP_QUERY_RFC3986;

    /**
     * The full provider configuration array.
     */
    protected $config = [];

    public function setConfig(array $config)
    {
        $this->config = $config;

        return $this;
    }

    protected function getConfig($key)
    {
        return $this->config[$key] ?? null;
    }

    protected function getAuthUrl($state)
    {
        return $this->buildAuthUrlFromBase('https://appleid.apple.com/auth/authorize', $state);
    }

    protected function getCodeFields($state = null)
    {
        $fields = parent::getCodeFields($state);
        $fields['response_mode'] = 'form_post';

        return $fields;
    }

    protected function getTokenUrl()
    {
        return 'https://appleid.apple.com/auth/token';
    }

    protected function getTokenFields($code)
    {
        return [
            'code' => $code,
            'client_id' => $this->clientId,
            'client_secret' => $this->makeClientSecret(),
            'redirect_uri' => $this->redirectUrl,
            'grant_type' => 'authorization_code',
        ];
    }

    public function getAccessTokenResponse($code)
    {
        $response = $this->getHttpClient()->post($this->getTokenUrl(), [
            'headers' => ['Accept' => 'application/json'],
            'form_params' => $this->getTokenFields($code),
        ]);

        return json_decode($response->getBody(), true);
    }

    public function user()
    {
        if ($this->user) {
            return $this->user;
        }

        if ($this->hasInvalidState()) {
            throw new InvalidStateException;
        }

        $response = $this->getAccessTokenResponse($this->getCode());

        $appleUser = $this->mapUserToObject(
            $this->getIdTokenPayload(Arr::get($response, 'id_token'))
        );

        return $this->userInstance($response, $appleUser->getRaw());
    }

    protected function getUserByToken($token)
    {
        return $this->getIdTokenPayload($token);
    }

    protected function getIdTokenPayload($idToken)
    {
        $response = $this->getHttpClient()->get('https://appleid.apple.com/auth/keys');

        $keys = JWK::parseKeySet(json_decode($response->getBody(), true));

        return (array) JWT::decode($idToken, $keys);
    }

    protected function mapUserToObject(array $user)
    {
        return (new User)->setRaw($user)->map([
            'id' => $user['sub'],
            'name' => null,
            'email' => Arr::exists($user, 'email') ? $user['email'] : null,
            'avatar' => null,
        ]);
    }

    protected function makeClientSecret()
    {
        return JWT::encode(
            [
                'iss' => $this->getConfig('team_id'),
                'iat' => time(),
                'exp' => time() + (60 * 60 * 24 * 180),
                'aud' => 'https://appleid.apple.com',
                'sub' => $this->clientId,
            ],
            $this->getPrivateKey(),
            'ES256'
        );
    }

    protected function getPrivateKey()
    {
        $key = $this->getConfig('private_key');

        if (blank($key)) {
            $path = $this->getConfig('private_key_path');

            if ($path) {
                $key = file_get_contents($path);
            }
        }

        return $key;
    }
}
