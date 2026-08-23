<?php

declare(strict_types=1);

namespace MovesCode\Seo;

use SimpleXMLElement;
use SimpleXMLIterator;

abstract class MetaTags
{
    /** @var array<string, array{element: string, attribute: string, key: string, content: string}> */
    protected array $tags = [];
    /** @var array<string, array<string, mixed>> */
    protected array $structured = [];
    protected object $values;

    public function __construct()
    {
        $this->values = new \stdClass();
    }

    public function __set(string $name, mixed $value): void
    {
        $this->values->{$name} = $value === null ? null : (string) $value;
    }

    public function __isset(string $name): bool
    {
        return isset($this->values->{$name});
    }

    public function __get(string $name): ?string
    {
        $value = $this->values->{$name} ?? null;
        return is_string($value) ? $value : null;
    }

    public function data(?string $title = null, ?string $desc = null, ?string $url = null, ?string $image = null): ?object
    {
        if ($title === null && $desc === null && $url === null && $image === null) {
            return $this->values;
        }

        foreach (compact('title', 'desc', 'url', 'image') as $key => $value) {
            if ($value !== null) {
                $this->values->{$key} = $value;
            }
        }
        return $this->values;
    }

    public function meta(): SimpleXMLIterator
    {
        $xml = new SimpleXMLElement('<meta-tags/>');
        foreach ($this->tags as $tag) {
            if ($tag['element'] === 'title') {
                $node = $xml->addChild('title');
                $node[0] = $tag['content'];
                continue;
            }
            $node = $xml->addChild($tag['element']);
            $node->addAttribute($tag['attribute'], $tag['key']);
            $node->addAttribute($tag['element'] === 'link' ? 'href' : 'content', $tag['content']);
        }
        return new SimpleXMLIterator($xml->asXML() ?: '<meta-tags/>');
    }

    public function render(): string
    {
        $output = array_map([$this, 'renderTag'], $this->tags);
        foreach ($this->structured as $schema) {
            $json = json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR);
            $output[] = '<script type="application/ld+json">' . $json . '</script>';
        }
        return implode("\n", $output);
    }

    /** @return array<string, array<string, mixed>> */
    public function structured(): array
    {
        return $this->structured;
    }

    /** @return array<string, array{element: string, attribute: string, key: string, content: string}> */
    public function debug(bool $sort = true): array
    {
        $tags = $this->tags;
        if ($sort) {
            ksort($tags);
        }
        return $tags;
    }

    protected function setTag(string $id, string $element, string $attribute, string $key, ?string $content): void
    {
        if ($content === null || trim($content) === '') {
            unset($this->tags[$id]);
            return;
        }
        $this->tags[$id] = compact('element', 'attribute', 'key', 'content');
    }

    protected function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');
    }

    /** @param array{element: string, attribute: string, key: string, content: string} $tag */
    private function renderTag(array $tag): string
    {
        if ($tag['element'] === 'title') {
            return '<title>' . $this->escape($tag['content']) . '</title>';
        }
        if ($tag['element'] === 'link') {
            return '<link ' . $tag['attribute'] . '="' . $this->escape($tag['key']) . '" href="' . $this->escape($tag['content']) . '">';
        }
        return '<meta ' . $tag['attribute'] . '="' . $this->escape($tag['key']) . '" content="' . $this->escape($tag['content']) . '">';
    }
}
