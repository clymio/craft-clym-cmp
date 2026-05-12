<?php

namespace clymio\clymcmp\models;

use craft\base\Model;

class Settings extends Model
{
    public string $widgetId = '';

    public function rules(): array
    {
        return [
            [['widgetId'], 'string'],
            [['widgetId'], 'trim'],
        ];
    }
}
