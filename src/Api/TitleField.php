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
use Flarum\Api\Context;
use Flarum\Api\Schema\Str;

class TitleField
{
    public function __construct(
        protected TitleLength $length,
    ) {
    }

    public function __invoke(Str $field): Str
    {
        $rules = $field->getRules();

        $field->rules([], true);

        // Resource fields are cached, so the settings are read when the request is validated.
        foreach ($rules as ['rule' => $rule, 'condition' => $condition]) {
            if (is_string($rule) && preg_match('/^(min|max):/', $rule)) {
                $condition = fn (Context $context) => ! $this->length->isEnabled()
                    && (is_bool($condition) ? $condition : $condition($context, $context->model));
            }

            $field->rule($rule, $condition);
        }

        return $field
            ->rule(fn () => 'min:'.$this->length->min(), fn () => $this->length->isEnabled())
            ->rule(fn () => 'max:'.$this->length->max(), fn () => $this->length->isEnabled());
    }
}
