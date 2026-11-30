<?php

namespace App\Services;

use App\Models\CaseStudy;
use App\Models\Services;
use Illuminate\Support\Facades\Cache;

/**
 * Which case studies a page shows.
 *
 * Service pages show AT LEAST self::MIN, with no maximum:
 *   1. all case studies linked to the service, lowest priority number first;
 *   2. if fewer than MIN: random ones linked to the parent, then the grandparent ...;
 *   3. if still fewer: random ones from all the other active case studies.
 *
 * The random fill-ins are kept for an hour per service (a page must not change on every view); the cache key carries a
 * signature of the whole list, so any change to a case study or its links makes a new pick.
 */
class CaseStudySelector
{
    public const MIN = 4;

    public const CACHE_KEY = 'case_studies:active';

    private const TTL = 3600;

    /** All active case studies by priority: [['id', 'name', 'cover', 'pdf', 'priority', 'updated_at', 'services' => [id, ...]], ...] */
    public function all(): array
    {
        try {
            return Cache::remember(self::CACHE_KEY, self::TTL, fn () => CaseStudy::query()
                ->select(['id', 'name', 'cover', 'pdf', 'priority', 'updated_at'])
                ->where('is_active', 1)
                ->with('services:id')
                ->orderBy('priority')->orderBy('id')
                ->get()
                ->map(fn (CaseStudy $c) => [
                    'id'         => (int) $c->id,
                    'name'       => $c->name,
                    'cover'      => $c->cover,
                    'pdf'        => $c->pdf,
                    'priority'   => $c->priority,
                    'updated_at' => (string) $c->updated_at,
                    'services'   => $c->services->pluck('id')->map(fn ($id) => (int) $id)->sort()->values()->all(),
                ])
                ->all());
        } catch (\Throwable $e) {
            /* e.g. the tables are not created yet on this server: the pages still load, and nothing wrong is cached */
            report($e);

            return [];
        }
    }

    /** Case studies of one service page (see the class comment). */
    public function forService(int $serviceId, int $min = self::MIN): array
    {
        $all = $this->all();
        $own = array_values(array_filter($all, fn ($c) => in_array($serviceId, $c['services'], true)));
        if (count($own) >= $min || count($own) === count($all)) {
            return $own;
        }

        $key = 'case_studies:pick:' . $serviceId . ':' . $min . ':' . md5(json_encode($all));
        $ids = Cache::remember($key, self::TTL, fn () => $this->fillIds($serviceId, $all, array_column($own, 'id'), $min - count($own)));

        $byId = array_column($all, null, 'id');

        return array_merge($own, array_values(array_filter(array_map(fn ($id) => $byId[$id] ?? null, $ids))));
    }

    /** Forget the cached list (after a change in the admin panel). */
    public function forget(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /** Ids of up to $need random fill-ins: parent first, then each level above it, then anything left. */
    private function fillIds(int $serviceId, array $all, array $taken, int $need): array
    {
        $picked = [];
        $take = function (array $pool) use (&$picked, &$taken, &$need) {
            $ids = array_values(array_diff(array_column($pool, 'id'), $taken));
            shuffle($ids);
            $ids = array_slice($ids, 0, max($need, 0));
            $picked = array_merge($picked, $ids);
            $taken = array_merge($taken, $ids);
            $need -= count($ids);
        };

        foreach ($this->ancestorIds($serviceId) as $ancestor) {
            if ($need <= 0) {
                break;
            }
            $take(array_filter($all, fn ($c) => in_array($ancestor, $c['services'], true)));
        }
        if ($need > 0) {
            $take($all);
        }

        return $picked;
    }

    /** [parent id, grandparent id, ...] */
    private function ancestorIds(int $serviceId): array
    {
        $parents = Services::query()->pluck('parent_id', 'id')->all();
        $chain = [];
        $id = (int) ($parents[$serviceId] ?? 0);
        while ($id > 0 && $id !== $serviceId && !in_array($id, $chain, true)) { /* guards against a parent loop */
            $chain[] = $id;
            $id = (int) ($parents[$id] ?? 0);
        }

        return $chain;
    }
}
