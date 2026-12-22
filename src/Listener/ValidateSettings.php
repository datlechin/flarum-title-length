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

use Datlechin\TitleLength\TitleLength;
use Flarum\Locale\TranslatorInterface;
use Flarum\Settings\Event\Saving;
use Flarum\Settings\SettingsRepositoryInterface;
use Illuminate\Validation\Factory;

class ValidateSettings
{
    public function __construct(
        protected Factory $validator,
        protected SettingsRepositoryInterface $settings,
        protected TranslatorInterface $translator,
    ) {
    }

    public function handle(Saving $event): void
    {
        $keys = ['min' => 'datlechin-title-length.min', 'max' => 'datlechin-title-length.max'];

        if (! array_intersect_key($event->settings, array_flip($keys))) {
            return;
        }

        $data = array_map(
            fn (string $key) => array_key_exists($key, $event->settings) ? $event->settings[$key] : $this->settings->get($key),
            $keys
        );

        $between = 'between:1,'.TitleLength::LIMIT;

        $this->validator->make($data, [
            'min' => ['required', 'integer', $between],
            'max' => ['required', 'integer', $between, 'gte:min'],
        ], [], [
            'min' => $this->translator->trans('datlechin-title-length.admin.settings.min_label'),
            'max' => $this->translator->trans('datlechin-title-length.admin.settings.max_label'),
        ])->validate();
    }
}
