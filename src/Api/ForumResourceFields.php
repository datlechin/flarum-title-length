<?php

/*
 * This file is part of datlechin/flarum-title-length.
 *
 * Copyright (c) 2022 Ngo Quoc Dat.
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */

namespace Datlechin\TitleLength\Api;

use Datlechin\TitleLength\TitleLength;
use Flarum\Api\Schema;

class ForumResourceFields
{
    public function __construct(
        protected TitleLength $length,
    ) {
    }

    /**
     * @return Schema\Integer[]
     */
    public function __invoke(): array
    {
        return [
            Schema\Integer::make('titleLengthMin')
                ->nullable()
                ->get(fn () => $this->length->isEnabled() ? $this->length->min() : null),
            Schema\Integer::make('titleLengthMax')
                ->nullable()
                ->get(fn () => $this->length->isEnabled() ? $this->length->max() : null),
        ];
    }
}
