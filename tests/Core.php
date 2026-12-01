<?php

use PHPUnit\Framework\TestCase;
use poster\src\PosterApi;


final class Core extends TestCase
{
    public function test_MakeApiRequest() {
        PosterApi::init([
            'account_name' => 'api-demo',
            'access_token' => '4164553abf6a031302898da7800b59fb',
        ]);

        $result = (object)PosterAPI::makeApiRequest('settings.getAllSettings', 'get');

        $this->assertEquals($result->response->COMPANY_ID, 'api-demo');
    }

    public function test_Settings_GetAllSettings()
    {
        PosterApi::init([
            'account_name' => 'api-demo',
            'access_token' => '4164553abf6a031302898da7800b59fb',
        ]);
        $result = (object)PosterAPI::settings()->getAllSettings();

        $this->assertEquals($result->response->COMPANY_ID, 'api-demo');
    }

    public function test_GetOauthUrl() {
        PosterApi::init([
            'application_id' => 'aaaaa',
            'application_secret' => 'poster-the-best',
            'redirect_uri' => 'http://redirect.com',
        ]);

        $oAuthUrl = PosterAPI::auth()->getOauthUrl();
        $this->assertEquals(
            "https://joinposter.com/api/auth?response_type=code&client_id=aaaaa&redirect_uri=http%3A%2F%2Fredirect.com",
            $oAuthUrl
        );
    }

    public function test_Application_SetEntityExtras() {
        PosterApi::init([
            'account_name' => 'api-demo',
            'access_token' => '4164553abf6a031302898da7800b59fb',
        ]);
        $result = (object)PosterAPI::application()->setEntityExtras([
            'entity_type' => 'settings',
            'extras' => [
                'param' => 'value'
            ]
        ]);

        $this->assertEquals($result->response, true);
    }

    public function invalidAccountNames()
    {
        return [
            'foreign host with path' => ['evil.com/x?'],
            'foreign host with fragment' => ['evil.com#'],
            'userinfo' => ['user@evil.com'],
            'port' => ['evil.com:443'],
            'dot' => ['demo.evil'],
            'full poster host' => ['demo.joinposter.com'],
            'backslash' => ['evil.com\\'],
            'encoded char' => ['evil%2ecom'],
            'underscore' => ['demo_account'],
            'leading hyphen' => ['-demo'],
            'trailing hyphen' => ['demo-'],
            'trailing newline' => ["demo\n/evil"],
            'cyrillic' => ['демо'],
            'too long' => [str_repeat('a', 46)],
            'empty' => [''],
            'array' => [['demo']],
        ];
    }

    /**
     * @dataProvider invalidAccountNames
     */
    public function test_SetAccountName_RejectsInvalidAccountName($accountName)
    {
        PosterApi::init([
            'account_name' => 'api-demo',
            'access_token' => 'token',
        ]);

        $this->expectException(\InvalidArgumentException::class);
        PosterApi::setAccountName($accountName);
    }

    public function test_Init_RejectsInvalidAccountName()
    {
        $this->expectException(\InvalidArgumentException::class);
        PosterApi::init([
            'account_name' => 'evil.com/x?',
            'access_token' => 'token',
        ]);
    }

    public function test_GetOauthToken_RejectsInvalidAccountNameBeforeRequest()
    {
        PosterApi::init([
            'application_id' => 'aaaaa',
            'application_secret' => 'poster-the-best',
            'redirect_uri' => 'http://redirect.com',
        ]);

        $this->expectException(\InvalidArgumentException::class);
        PosterApi::auth()->getOauthToken('evil.com/x?', 'code');
    }

    public function test_GetApiUrl_RejectsAccountNameSetDirectly()
    {
        PosterApi::init([
            'account_name' => 'api-demo',
            'access_token' => 'token',
        ]);
        PosterApi::singleton()->account_name = 'evil.com/x?';

        $this->expectException(\InvalidArgumentException::class);
        PosterApi::getApiUrl();
    }

    public function test_SetAccountName_NormalizesValidAccountName()
    {
        PosterApi::init([
            'account_name' => ' API-Demo ',
            'access_token' => 'token',
        ]);

        $this->assertEquals('https://api-demo.joinposter.com/api/', PosterApi::getApiUrl());
    }

    public function validAccountNames()
    {
        return [
            'single letter' => ['a'],
            'single digit' => ['1'],
            'letters' => ['demo'],
            'inner hyphen' => ['api-demo'],
            'leading digit' => ['2go'],
            'max length' => [str_repeat('a', 45)],
        ];
    }

    /**
     * @dataProvider validAccountNames
     */
    public function test_SetAccountName_AcceptsValidAccountName($accountName)
    {
        PosterApi::init([
            'account_name' => 'api-demo',
            'access_token' => 'token',
        ]);

        PosterApi::setAccountName($accountName);

        $this->assertEquals('https://' . $accountName . '.joinposter.com/api/', PosterApi::getApiUrl());
    }
}
