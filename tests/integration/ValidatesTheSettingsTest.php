<?php

/*
 * This file is part of datlechin/flarum-title-length.
 *
 * Copyright (c) 2022 Ngo Quoc Dat.
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */

namespace Datlechin\TitleLength\Tests\integration;

use Flarum\Testing\integration\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Psr\Http\Message\ResponseInterface;

class ValidatesTheSettingsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->extension('datlechin-title-length');
    }

    /**
     * @param array<string, string> $settings
     */
    protected function save(array $settings): ResponseInterface
    {
        return $this->send($this->request('POST', '/api/settings', [
            'authenticatedAs' => 1,
            'json' => $settings,
        ]));
    }

    protected function stored(string $key): mixed
    {
        return $this->database()->table('settings')->where('key', $key)->value('value');
    }

    #[Test]
    public function saves_valid_lengths(): void
    {
        $response = $this->save([
            'datlechin-title-length.min' => '1',
            'datlechin-title-length.max' => '1000',
        ]);

        $this->assertSame(204, $response->getStatusCode());
        $this->assertSame('1', $this->stored('datlechin-title-length.min'));
        $this->assertSame('1000', $this->stored('datlechin-title-length.max'));
    }

    /**
     * @param array<string, string> $settings
     */
    #[Test]
    #[DataProvider('invalidSettings')]
    public function rejects_invalid_lengths(array $settings): void
    {
        $response = $this->save($settings);

        $this->assertSame(422, $response->getStatusCode());
        $this->assertNull($this->stored('datlechin-title-length.min'));
        $this->assertNull($this->stored('datlechin-title-length.max'));
    }

    /**
     * @return array<string, array{array<string, string>}>
     */
    public static function invalidSettings(): array
    {
        return [
            'empty minimum' => [['datlechin-title-length.min' => '']],
            'zero minimum' => [['datlechin-title-length.min' => '0']],
            'text' => [['datlechin-title-length.max' => 'abc']],
            'decimal' => [['datlechin-title-length.max' => '50.5']],
            'over the column length' => [['datlechin-title-length.max' => '1001']],
            'minimum above maximum' => [['datlechin-title-length.min' => '50', 'datlechin-title-length.max' => '40']],
            'minimum above the saved maximum' => [['datlechin-title-length.min' => '81']],
        ];
    }

    #[Test]
    public function names_the_setting_in_the_error(): void
    {
        $response = $this->save(['datlechin-title-length.max' => '2000']);

        $errors = json_decode((string) $response->getBody(), true)['errors'];

        $this->assertStringContainsString('Maximum length', $errors[0]['detail']);
    }

    #[Test]
    public function ignores_other_settings(): void
    {
        $this->setting('datlechin-title-length.max', '');

        $this->assertSame(204, $this->save(['forum_title' => 'Forum'])->getStatusCode());
    }
}
