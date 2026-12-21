<?php

namespace App\Services;

use App\Models\CatalogItem;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class PartServiceMatcher
{
    private const RULES = [
        [['oli', 'oil'], ['ganti oli']],
        [['kampas rem', 'brake pad'], ['servis rem']],
        [['v-belt', 'vbelt', 'roller', 'cvt'], ['servis cvt']],
        [['rantai', 'gear set', 'chain'], ['rantai']],
        [['ban', 'tire'], ['ganti ban']],
        [['aki', 'accu', 'battery', 'lampu', 'kelistrikan'], ['aki', 'kelistrikan']],
        [['busi', 'filter udara', 'air filter'], ['tune up']],
        [['coolant', 'radiator'], ['servis besar', 'overhaul']],
    ];

    /** @param Collection<int, CatalogItem> $parts
     *  @param Collection<int, CatalogItem> $services
     *  @return Collection<int, CatalogItem>
     */
    public function servicesForParts(Collection $parts, Collection $services): Collection
    {
        $matched = collect();

        foreach ($parts as $part) {
            $text = Str::lower($part->code.' '.$part->name);
            foreach (self::RULES as [$partKeywords, $serviceKeywords]) {
                if (! $this->containsAny($text, $partKeywords)) continue;

                $service = $services->first(fn (CatalogItem $candidate): bool =>
                    $this->containsAny(Str::lower($candidate->name), $serviceKeywords)
                );
                if ($service) $matched->put($service->id, $service);
                break;
            }
        }

        return $matched->values();
    }

    /** @param array<int, string> $keywords */
    private function containsAny(string $text, array $keywords): bool
    {
        foreach ($keywords as $keyword) {
            if (str_contains($text, $keyword)) return true;
        }

        return false;
    }
}
