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

use Flarum\Settings\SettingsRepositoryInterface;

class TitleLength
{
    public const DEFAULT_MIN = 3;

    public const DEFAULT_MAX = 80;

    // The length of the discussions.title column after this extension's migration.
    public const LIMIT = 1000;

    public function __construct(
        protected SettingsRepositoryInterface $settings,
    ) {
    }

    public function isEnabled(): bool
    {
        return (bool) $this->settings->get('datlechin-title-length.limit');
    }

    public function min(): int
    {
        return $this->read('datlechin-title-length.min', self::DEFAULT_MIN);
    }

    public function max(): int
    {
        return $this->read('datlechin-title-length.max', self::DEFAULT_MAX);
    }

    protected function read(string $key, int $default): int
    {
        $value = $this->settings->get($key);

        if (! is_numeric($value)) {
            return $default;
        }

        return max(1, min(self::LIMIT, (int) $value));
    }
}
