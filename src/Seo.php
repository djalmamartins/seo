<?php

declare(strict_types=1);

namespace MovesCode\Seo;

final class Seo extends MetaTags
{
    public function optimize(string $title, string $description, string $url, string $image, bool $follow = true): self
    {
        $this->data($title, $description, $url, $image);
        $this->setTag('title', 'title', '', '', $title);
        $this->setTag('description', 'meta', 'name', 'description', $description);
        $this->setTag('robots', 'meta', 'name', 'robots', $follow ? 'index, follow' : 'noindex, nofollow');
        $this->setTag('canonical', 'link', 'rel', 'canonical', $url);

        foreach (['og' => 'property', 'twitter' => 'name'] as $prefix => $attribute) {
            $this->setTag($prefix . '.url', 'meta', $attribute, $prefix . ':url', $url);
            $this->setTag($prefix . '.title', 'meta', $attribute, $prefix . ':title', $title);
            $this->setTag($prefix . '.image', 'meta', $attribute, $prefix . ':image', $image);
            $this->setTag($prefix . '.description', 'meta', $attribute, $prefix . ':description', $description);
        }

        $this->setTag('item.url', 'meta', 'itemprop', 'url', $url);
        $this->setTag('item.name', 'meta', 'itemprop', 'name', $title);
        $this->setTag('item.image', 'meta', 'itemprop', 'image', $image);
        $this->setTag('item.description', 'meta', 'itemprop', 'description', $description);
        return $this;
    }

    public function publisher(string $facebookPage, ?string $facebookAuthor = null, ?string $googlePage = null, ?string $googleAuthor = null): self
    {
        $this->setTag('article.publisher', 'meta', 'property', 'article:publisher', $this->socialUrl('facebook.com', $facebookPage));
        $this->setTag('article.author', 'meta', 'property', 'article:author', $this->socialUrl('facebook.com', $facebookAuthor));
        $this->setTag('google.publisher', 'link', 'rel', 'publisher', $googlePage);
        $this->setTag('google.author', 'link', 'rel', 'author', $googleAuthor);
        return $this;
    }

    public function openGraph(string $siteName, string $locale = 'pt_BR', string $schema = 'article'): self
    {
        $this->setTag('og.type', 'meta', 'property', 'og:type', $schema);
        $this->setTag('og.site_name', 'meta', 'property', 'og:site_name', $siteName);
        $this->setTag('og.locale', 'meta', 'property', 'og:locale', $locale);
        return $this;
    }

    public function twitterCard(string $creator, string $site, string $domain, ?string $card = null): self
    {
        $this->setTag('twitter.site', 'meta', 'name', 'twitter:site', $site);
        $this->setTag('twitter.domain', 'meta', 'name', 'twitter:domain', $domain);
        $this->setTag('twitter.creator', 'meta', 'name', 'twitter:creator', $creator);
        $this->setTag('twitter.card', 'meta', 'name', 'twitter:card', $card ?? 'summary_large_image');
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
