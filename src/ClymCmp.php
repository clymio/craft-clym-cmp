<?php

namespace clymio\clymcmp;

use Craft;
use craft\base\Plugin;
use clymio\clymcmp\models\Settings;
use yii\base\Event;
use yii\web\Response;

class ClymCmp extends Plugin
{
    public bool $hasCpSettings = true;

    public function init(): void
    {
        parent::init();

        if (
            Craft::$app->getRequest()->getIsCpRequest() ||
            Craft::$app->getRequest()->getIsConsoleRequest()
        ) {
            return;
        }

        Event::on(Response::class, Response::EVENT_AFTER_PREPARE, [$this, 'injectScripts']);
    }

    public function injectScripts(Event $event): void
    {
        /** @var Response $response */
        $response = $event->sender;

        $widgetId = $this->getSettings()->widgetId ?? '';
        if (!$widgetId || !$response->content) {
            return;
        }

        $contentType = $response->getHeaders()->get('Content-Type', 'text/html');
        if (
            !str_contains($contentType, 'text/html') &&
            !str_contains($contentType, 'application/xhtml')
        ) {
            return;
        }

        $widgetId = htmlspecialchars($widgetId, ENT_QUOTES, 'UTF-8');
        $scripts =
            "\n<script src='https://config.clym-widget.net/v2/{$widgetId}.js'></script>\n" .
            "<script src='https://widget-next.clym-sdk.net/v2/stub.js' data-property='{$widgetId}'></script>";

        $response->content = preg_replace(
            '/<head\b[^>]*>/i',
            '$0' . $scripts,
            $response->content,
            1
        );
    }

    protected function createSettingsModel(): Settings
    {
        return new Settings();
    }

    protected function settingsHtml(): ?string
    {
        return Craft::$app->getView()->renderTemplate(
            'clym-cmp/_settings',
            ['settings' => $this->getSettings()]
        );
    }
}
