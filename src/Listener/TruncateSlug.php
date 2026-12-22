<?php

/*
 * This file is part of datlechin/flarum-title-length.
 *
 * Copyright (c) 2022 Ngo Quoc Dat.
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */

namespace Datlechin\TitleLength\Listener;

use Flarum\Discussion\Discussion;

class TruncateSlug
{
    // The slug is made from the title, but its column is still 255 characters.
    // PostgreSQL rejects a longer value.
    public function handle(Discussion $discussion): void
    {
        if (mb_strlen($discussion->slug) > 255) {
            $discussion->slug = mb_substr($discussion->slug, 0, 255);
        }
    }
}
