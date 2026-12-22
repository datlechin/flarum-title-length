<?php

/*
 * This file is part of datlechin/flarum-title-length.
 *
 * Copyright (c) 2022 Ngo Quoc Dat.
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */

namespace Datlechin\TitleLength;

use Flarum\Api\Resource\DiscussionResource;
use Flarum\Api\Resource\ForumResource;
use Flarum\Discussion\Discussion;
use Flarum\Extend;
use Flarum\Settings\Event\Saving;

return [
    (new Extend\Frontend('forum'))
        ->js(__DIR__.'/js/dist/forum.js'),

    (new Extend\Frontend('admin'))
        ->js(__DIR__.'/js/dist/admin.js'),

    new Extend\Locales(__DIR__.'/locale'),

    (new Extend\ApiResource(DiscussionResource::class))
        ->field('title', Api\TitleField::class),

    (new Extend\ApiResource(ForumResource::class))
        ->fields(Api\ForumResourceFields::class),

    (new Extend\Event())
        ->listen(Saving::class, Listener\ValidateSettings::class)
        ->listen('eloquent.saving: '.Discussion::class, Listener\TruncateSlug::class),

    (new Extend\Settings())
        ->default('datlechin-title-length.limit', true)
        ->default('datlechin-title-length.min', TitleLength::DEFAULT_MIN)
        ->default('datlechin-title-length.max', TitleLength::DEFAULT_MAX),
];
