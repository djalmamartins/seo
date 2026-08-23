<?php

declare(strict_types=1);

namespace MovesCode\Seo;

final class Seo extends MetaTags
{
    /** @var list<string> */
    private array $socialProfiles = [];

    public function optimize(string $title, string $description, string $url, string $image, bool $follow = true): self
    {
        $this->data($title, $description, $url, $image);
        $this->setTag('title', 'title', '', '', $title);
        $this->setTag('description', 'meta', 'name', 'description', $description);
        $this->setTag('robots', 'meta', 'name', 'robots', $follow ? 'index, follow' : 'noindex, nofollow');
        $this->setTag('canonical', 'link', 'rel', 'canonical', $url);

        $this->setTag('og.url', 'meta', 'property', 'og:url', $url);
        $this->setTag('og.title', 'meta', 'property', 'og:title', $title);
        $this->setTag('og.image', 'meta', 'property', 'og:image', $image);
        $this->setTag('og.description', 'meta', 'property', 'og:description', $description);

        $this->setTag('item.url', 'meta', 'itemprop', 'url', $url);
        $this->setTag('item.name', 'meta', 'itemprop', 'name', $title);
        $this->setTag('item.image', 'meta', 'itemprop', 'image', $image);
        $this->setTag('item.description', 'meta', 'itemprop', 'description', $description);
        return $this;
    }

    public function publisher(string $facebookPage, ?string $facebookAuthor = null): self
    {
        $this->setTag('article.publisher', 'meta', 'property', 'article:publisher', $this->socialUrl('facebook.com', $facebookPage));
        $this->setTag('article.author', 'meta', 'property', 'article:author', $this->socialUrl('facebook.com', $facebookAuthor));
        return $this;
    }

    public function openGraph(string $siteName, string $locale = 'pt_BR', string $schema = 'article'): self
    {
        $this->setTag('og.type', 'meta', 'property', 'og:type', $schema);
        $this->setTag('og.site_name', 'meta', 'property', 'og:site_name', $siteName);
        $this->setTag('og.locale', 'meta', 'property', 'og:locale', $locale);
        return $this;
    }

    /** @param array<string, string|null> $profiles */
    public function socialProfiles(array $profiles): self
    {
        $supported = ['facebook', 'instagram', 'tiktok', 'google_business', 'linkedin', 'youtube', 'pinterest', 'threads'];
        $this->socialProfiles = [];
        foreach ($profiles as $network => $url) {
            if (!in_array($network, $supported, true) || $url === null || !filter_var($url, FILTER_VALIDATE_URL)) {
                continue;
            }
            $this->socialProfiles[] = $url;
        }
        foreach ($this->structured as &$schema) {
            if (in_array($schema['@type'] ?? null, ['Organization', 'LocalBusiness'], true)) {
                $schema['sameAs'] = $this->socialProfiles;
            }
        }
        return $this;
    }

    public function organization(string $name, string $url, string $logo, ?string $description = null): self
    {
        $schema = ['@context' => 'https://schema.org', '@type' => 'Organization', 'name' => $name, 'url' => $url, 'logo' => $logo];
        if ($description !== null && trim($description) !== '') $schema['description'] = $description;
        if ($this->socialProfiles !== []) $schema['sameAs'] = $this->socialProfiles;
        $this->structured['organization'] = $schema;
        return $this;
    }

    /** @param array{streetAddress:string,addressLocality:string,addressRegion?:string,postalCode:string,addressCountry:string} $address */
    public function localBusiness(string $name, string $url, string $image, array $address, ?string $telephone = null, string $type = 'LocalBusiness'): self
    {
        $schema = ['@context' => 'https://schema.org', '@type' => $type, 'name' => $name, 'url' => $url, 'image' => $image, 'address' => ['@type' => 'PostalAddress'] + $address];
        if ($telephone !== null && trim($telephone) !== '') $schema['telephone'] = $telephone;
        if ($this->socialProfiles !== []) $schema['sameAs'] = $this->socialProfiles;
        $this->structured['local_business'] = $schema;
        return $this;
    }

    public function facebook(?string $appId = null, ?array $admins = null): self
    {
        $this->setTag('fb.app_id', 'meta', 'property', 'fb:app_id', $appId);
        $this->setTag('fb.admins', 'meta', 'property', 'fb:admins', $admins ? implode(',', $admins) : null);
        return $this;
    }

    private function socialUrl(string $domain, ?string $profile): ?string
    {
        if ($profile === null || trim($profile) === '') {
            return null;
        }
        if (filter_var($profile, FILTER_VALIDATE_URL)) {
            return $profile;
        }
        return 'https://www.' . $domain . '/' . ltrim($profile, '@/');
    }
}
