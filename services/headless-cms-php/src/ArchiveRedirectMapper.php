<?php

declare(strict_types=1);

namespace Clothyyy\Cms;

/**
 * Resolves seasonal lookbook archive redirects, permanent retirements (410 Gone),
 * and cycle-safe multi-hop canonical paths.
 */
class ArchiveRedirectMapper
{
    /** @var array<string, array{target: ?string, status: int}> */
    private array $rules = [];

    public function registerRedirect(string $sourceSlug, string $targetSlug, int $statusCode = 301): void
    {
        $this->rules[$this->normalize($sourceSlug)] = [
            'target' => $this->normalize($targetSlug),
            'status' => $statusCode,
        ];
    }

    public function registerRetiredSlug(string $sourceSlug): void
    {
        $this->rules[$this->normalize($sourceSlug)] = [
            'target' => null,
            'status' => 410,
        ];
    }

    /**
     * @return array{matched: bool, status: int, target_slug: ?string, hops: int}
     */
    public function resolve(string $requestedSlug, int $maxHops = 5): array
    {
        $current = $this->normalize($requestedSlug);
        $visited = [$current => true];
        $hops = 0;
        $status = 200;

        while (isset($this->rules[$current]) && $hops < $maxHops) {
            $rule = $this->rules[$current];
            $status = $rule['status'];

            if ($rule['target'] === null) {
                return [
                    'matched' => true,
                    'status' => 410,
                    'target_slug' => null,
                    'hops' => $hops + 1,
                ];
            }

            $next = $rule['target'];
            if (isset($visited[$next])) {
                return [
                    'matched' => false,
                    'status' => 508,
                    'target_slug' => null,
                    'hops' => $hops + 1,
                ];
            }

            $visited[$next] = true;
            $current = $next;
            $hops++;
        }

        if ($hops === 0) {
            return [
                'matched' => false,
                'status' => 200,
                'target_slug' => $current,
                'hops' => 0,
            ];
        }

        return [
            'matched' => true,
            'status' => $status,
            'target_slug' => $current,
            'hops' => $hops,
        ];
    }

    private function normalize(string $slug): string
    {
        return '/' . trim(strtolower($slug), '/');
    }
}
