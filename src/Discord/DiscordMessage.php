<?php

namespace Gizburdt\Talk\Discord;

use Illuminate\Contracts\Support\Arrayable;

class DiscordMessage implements Arrayable
{
    /**
     * @param  array<int, DiscordEmbed>  $embeds
     * @param  array<string, array<int, string>>|null  $allowedMentions
     */
    public function __construct(
        protected ?string $content = null,
        protected ?string $username = null,
        protected ?string $avatarUrl = null,
        protected bool $tts = false,
        protected array $embeds = [],
        protected ?array $allowedMentions = null,
    ) {}

    public static function make(?string $content = null): static
    {
        return new static($content);
    }

    public function content(string $content): static
    {
        $this->content = $content;

        return $this;
    }

    public function username(string $username): static
    {
        $this->username = $username;

        return $this;
    }

    public function avatar(string $url): static
    {
        $this->avatarUrl = $url;

        return $this;
    }

    public function tts(bool $tts = true): static
    {
        $this->tts = $tts;

        return $this;
    }

    public function embed(DiscordEmbed|callable $embed): static
    {
        if (is_callable($embed)) {
            $embed = tap(DiscordEmbed::make(), $embed);
        }

        $this->embeds[] = $embed;

        return $this;
    }

    /**
     * Limit who gets notified by the mentions in the content. Without arguments nobody is.
     *
     * @param  array<int, int|string>  $users
     * @param  array<int, int|string>  $roles
     * @param  array<int, string>  $parse  mention types that are always allowed: users, roles or everyone
     */
    public function allowedMentions(array $users = [], array $roles = [], array $parse = []): static
    {
        $this->allowedMentions = [
            'parse' => array_values($parse),
            ...array_filter([
                'users' => array_map(strval(...), array_values($users)),
                'roles' => array_map(strval(...), array_values($roles)),
            ]),
        ];

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return array_filter([
            'content' => $this->content,
            'username' => $this->username,
            'avatar_url' => $this->avatarUrl,
            'tts' => $this->tts,
            'embeds' => array_map(fn (DiscordEmbed $embed) => $embed->toArray(), $this->embeds),
            'allowed_mentions' => $this->allowedMentions,
        ]);
    }
}
