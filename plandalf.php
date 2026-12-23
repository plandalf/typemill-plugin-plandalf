<?php

namespace Plugins\plandalf;

use Typemill\Plugin;

final class Plandalf extends Plugin
{
    private const FIELDS = [
        'plandalfbuy' => ['link', 'label', 'frame', 'size', 'timer', 'align', 'css', 'mode'],
        'plandalfcheckout' => ['link', 'mode'],
        'plandalftimer' => ['timer', 'frame'],
    ];

    public static function getSubscribedEvents(): array
    {
        return [
            'onShortcodeFound' => 'shortcode',
            'onMetaLoaded' => 'metadata',
            'onHtmlLoaded' => 'assets',
            'onCspLoaded' => 'policy',
        ];
    }

    private function host(): string
    {
        $host = $this->getPluginSettings('plandalf')['shophost'] ?? 'admin.plandalf.dev';
        return is_string($host) && Markup::host($host) ? strtolower($host) : '';
    }

    public function editor(): void
    {
        if ($this->adminroute) {
            $this->addJS('/plandalf/editor.js', 'defer');
        }
    }

    public function policy($event): void
    {
        $this->editor();
        if ($this->host() && !$this->adminroute) {
            $sources = array_merge(...array_values(Markup::policy($this->host())));
            $event->setData(array_values(array_unique(array_merge($event->getData(), $sources))));
        }
    }

    // Automatic excerpts can end partway through a shortcode.
    public function metadata($event): void
    {
        $data = $event->getData();
        $description = $data['meta']['description'] ?? '';
        if (is_string($description) && str_contains($description, '[:plandalf')) {
            $data['meta']['description'] = trim(preg_replace(
                '/\[:plandalf(?:buy|checkout|timer)\b.*?(?::\]|$)/s',
                '',
                $description
            ));
            $event->setData($data);
        }
    }

    public function assets($event): void
    {
        $settings = $this->getPluginSettings('plandalf');
        if ($this->host() && (!empty($settings['everypage']) || str_contains($event->getData(), 'data-plandalf-'))) {
            $this->addJS('https://' . $this->host() . '/js/plandalf-sdk.js', 'async');
        }
    }

    public function shortcode($event): void
    {
        $data = $event->getData();
        $name = $data['name'] ?? '';
        if ($name === 'registershortcode') {
            foreach (self::FIELDS as $tag => $fields) {
                $data['data'][$tag] = array_fill_keys($fields, '');
            }
            $event->setData($data);
            return;
        }
        if (!isset(self::FIELDS[$name])) {
            return;
        }
        $event->stopPropagation();
        $params = $data['params'] ?: [];
        $params['class'] = $params['css'] ?? 'button';
        $mode = $this->getPluginSettings('plandalf')['defaultmode'] ?? 'live';
        $html = $this->host() ? Markup::render(substr($name, 8), $params, $mode) : '';
        // The editor shows no live Checkout or timer, so name the block instead of leaving a gap.
        if ($html !== '' && $this->editing() && $name !== 'plandalfbuy') {
            $value = basename((string) ($params['link'] ?? $params['timer'] ?? ''));
            $title = $name === 'plandalftimer' ? 'Deadline timer: ' : 'Checkout on the page: ';
            $html = '<p>' . $title . htmlspecialchars($value, ENT_QUOTES) . '</p>';
        }
        $event->setData($html);
    }

    private function editing(): bool
    {
        return $this->adminroute || preg_match('~^api/v1/(?:block|moveblock|draft|article)~', $this->route);
    }
}
