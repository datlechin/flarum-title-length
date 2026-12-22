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

use Flarum\Testing\integration\RetrievesAuthorizedUsers;
use Flarum\Testing\integration\TestCase;
use PHPUnit\Framework\Attributes\Test;
use Psr\Http\Message\ResponseInterface;

class LimitsDiscussionTitlesTest extends TestCase
{
    use RetrievesAuthorizedUsers;

    protected function setUp(): void
    {
        parent::setUp();

        $this->extension('datlechin-title-length');

        $this->prepareDatabase([
            'users' => [$this->normalUser()],
            'group_permission' => [
                ['permission' => 'postWithoutThrottle', 'group_id' => 3],
            ],
        ]);
    }

    protected function start(string $title): ResponseInterface
    {
        return $this->send($this->request('POST', '/api/discussions', [
            'authenticatedAs' => 2,
            'json' => [
                'data' => [
                    'type' => 'discussions',
                    'attributes' => ['title' => $title, 'content' => 'Some content for the first post.'],
                ],
            ],
        ]));
    }

    protected function rename(string $id, string $title): ResponseInterface
    {
        return $this->send($this->request('PATCH', '/api/discussions/'.$id, [
            'authenticatedAs' => 2,
            'json' => [
                'data' => [
                    'type' => 'discussions',
                    'id' => $id,
                    'attributes' => ['title' => $title],
                ],
            ],
        ]));
    }

    protected function saveSettings(array $settings): void
    {
        $response = $this->send($this->request('POST', '/api/settings', [
            'authenticatedAs' => 1,
            'json' => $settings,
        ]));

        $this->assertSame(204, $response->getStatusCode(), (string) $response->getBody());
    }

    protected function assertRejectsTitle(ResponseInterface $response): void
    {
        $this->assertSame(422, $response->getStatusCode());

        $errors = json_decode((string) $response->getBody(), true)['errors'];

        $this->assertSame('/data/attributes/title', $errors[0]['source']['pointer']);
    }

    #[Test]
    public function uses_3_to_80_characters_by_default(): void
    {
        $this->assertRejectsTitle($this->start('ab'));
        $this->assertRejectsTitle($this->start(str_repeat('a', 81)));

        $this->assertSame(201, $this->start('abc')->getStatusCode());
        $this->assertSame(201, $this->start(str_repeat('a', 80))->getStatusCode());
    }

    #[Test]
    public function applies_the_configured_lengths(): void
    {
        $this->saveSettings([
            'datlechin-title-length.min' => '10',
            'datlechin-title-length.max' => '120',
        ]);

        $this->assertRejectsTitle($this->start('Too short'));
        $this->assertRejectsTitle($this->start(str_repeat('a', 121)));

        $this->assertSame(201, $this->start('Long enough')->getStatusCode());
        $this->assertSame(201, $this->start(str_repeat('a', 120))->getStatusCode());
    }

    #[Test]
    public function uses_the_core_lengths_when_disabled(): void
    {
        $this->saveSettings([
            'datlechin-title-length.limit' => '0',
            'datlechin-title-length.min' => '10',
            'datlechin-title-length.max' => '120',
        ]);

        $this->assertSame(201, $this->start('abc')->getStatusCode());
        $this->assertRejectsTitle($this->start(str_repeat('a', 81)));
    }

    #[Test]
    public function applies_a_change_without_a_restart(): void
    {
        $this->assertSame(201, $this->start('abc')->getStatusCode());

        $this->saveSettings(['datlechin-title-length.min' => '5']);

        $this->assertRejectsTitle($this->start('abcd'));

        $this->saveSettings(['datlechin-title-length.limit' => '0']);

        $this->assertSame(201, $this->start('abcd')->getStatusCode());
    }

    #[Test]
    public function counts_characters_not_bytes(): void
    {
        $this->saveSettings(['datlechin-title-length.max' => '5']);

        $this->assertSame(201, $this->start('Tiếng')->getStatusCode());
        $this->assertRejectsTitle($this->start('Tiếng Việt'));
    }

    #[Test]
    public function applies_the_lengths_when_renaming(): void
    {
        $this->saveSettings(['datlechin-title-length.max' => '20']);

        $response = $this->start('A short title');
        $this->assertSame(201, $response->getStatusCode());

        $id = json_decode((string) $response->getBody(), true)['data']['id'];

        $this->assertRejectsTitle($this->rename($id, str_repeat('a', 21)));
        $this->assertRejectsTitle($this->rename($id, 'ab'));

        $this->assertSame(200, $this->rename($id, str_repeat('a', 20))->getStatusCode());
    }

    #[Test]
    public function falls_back_to_the_default_for_an_empty_setting(): void
    {
        // The previous version saved an empty field as an empty string.
        $this->setting('datlechin-title-length.max', '');

        $this->assertSame(201, $this->start(str_repeat('a', 80))->getStatusCode());
        $this->assertRejectsTitle($this->start(str_repeat('a', 81)));
    }

    #[Test]
    public function caps_a_stored_value_at_1000(): void
    {
        $this->setting('datlechin-title-length.max', '5000');

        $this->assertSame(201, $this->start(str_repeat('a', 1000))->getStatusCode());
        $this->assertRejectsTitle($this->start(str_repeat('a', 1001)));
    }

    #[Test]
    public function cuts_the_slug_of_a_long_title_to_its_column(): void
    {
        $this->saveSettings(['datlechin-title-length.max' => '1000']);

        $response = $this->start(str_repeat('a', 1000));
        $this->assertSame(201, $response->getStatusCode(), (string) $response->getBody());

        $id = json_decode((string) $response->getBody(), true)['data']['id'];
        $slug = fn () => $this->database()->table('discussions')->where('id', $id)->value('slug');

        $this->assertSame(str_repeat('a', 255), $slug());

        $this->assertSame(200, $this->rename($id, str_repeat('b', 600))->getStatusCode());
        $this->assertSame(str_repeat('b', 255), $slug());
    }
}
