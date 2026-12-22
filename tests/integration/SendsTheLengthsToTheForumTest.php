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
use PHPUnit\Framework\Attributes\Test;

class SendsTheLengthsToTheForumTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->extension('datlechin-title-length');
    }

    /**
     * @return array<string, mixed>
     */
    protected function forumAttributes(): array
    {
        $response = $this->send($this->request('GET', '/api'));

        return json_decode((string) $response->getBody(), true)['data']['attributes'];
    }

    #[Test]
    public function sends_the_defaults(): void
    {
        $attributes = $this->forumAttributes();

        $this->assertSame(3, $attributes['titleLengthMin']);
        $this->assertSame(80, $attributes['titleLengthMax']);
    }

    #[Test]
    public function sends_the_saved_lengths(): void
    {
        $this->setting('datlechin-title-length.min', '10');
        $this->setting('datlechin-title-length.max', '150');

        $attributes = $this->forumAttributes();

        $this->assertSame(10, $attributes['titleLengthMin']);
        $this->assertSame(150, $attributes['titleLengthMax']);
    }

    #[Test]
    public function sends_null_when_disabled(): void
    {
        $this->setting('datlechin-title-length.limit', '0');

        $attributes = $this->forumAttributes();

        $this->assertNull($attributes['titleLengthMin']);
        $this->assertNull($attributes['titleLengthMax']);
    }
}
