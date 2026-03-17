<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\HdndCandidate;
use App\Models\HdndQhCandidate;
use App\Models\HdndXaCandidate;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class CandidatesDataController extends Controller
{
    private const PER_PAGE = 20;

    private const PER_PAGE_MAX = 50;

    private const FILTER_LIMIT = 200;

    private const SEARCH_MAX_LENGTH = 200;

    private const FILTERS_CACHE_TTL = 600; // 10 phút

    /**
     * Sanitize search: giới hạn độ dài, escape LIKE wildcards.
     */
    private function sanitizeSearch(string $search): string
    {
        $search = trim($search);
        $search = Str::limit($search, self::SEARCH_MAX_LENGTH, '');
        $search = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search);

        return $search;
    }

    /**
     * Danh sách + filter + search + pagination (cursor)
     */
    public function data(Request $request, string $type): JsonResponse
    {
        $config = match ($type) {
            'hdnd-tinh' => [HdndCandidate::query()->with('detailInfo'), config('candidates_columns.hdnd_tinh'), true],
            'quoc-hoi' => [HdndQhCandidate::query()->with('detailInfo'), config('candidates_columns.quoc_hoi'), true],
            'xa' => [HdndXaCandidate::query(), config('candidates_columns.xa'), false],
            default => null,
        };

        if (! $config) {
            return response()->json(['error' => 'Invalid type'], 404);
        }

        return $this->candidatesData($config[0], $request, $config[1], $config[2]);
    }

    private function candidatesData($query, Request $request, array $columns, bool $mergeDetail): JsonResponse
    {
        $search = $this->sanitizeSearch((string) $request->get('search', ''));
        $province = Str::limit(trim((string) $request->get('province', '')), 100, '');
        $perPage = min((int) $request->get('per_page', self::PER_PAGE), self::PER_PAGE_MAX);
        $perPage = max($perPage, 1);

        if ($search !== '') {
            $query->where(function ($q) use ($search, $mergeDetail) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('province', 'like', '%' . $search . '%')
                    ->orWhere('constituency', 'like', '%' . $search . '%')
                    ->orWhere('position', 'like', '%' . $search . '%')
                    ->orWhere('hometown', 'like', '%' . $search . '%');
                if ($mergeDetail) {
                    $q->orWhereHas('detailInfo', fn ($h) => $h->where('name', 'like', '%' . $search . '%')
                        ->orWhere('education', 'like', '%' . $search . '%')
                        ->orWhere('professional', 'like', '%' . $search . '%'));
                }
            });
        }

        if ($province !== '') {
            $query->where('province', $province);
        }

        $query->orderBy('id');
        $paginator = $query->cursorPaginate($perPage);

        $rows = [];
        foreach ($paginator as $c) {
            $row = [];
            foreach (array_keys($columns) as $key) {
                $val = $mergeDetail ? (optional($c->detailInfo)->{$key} ?? $c->{$key} ?? null) : ($c->{$key} ?? null);
                if ($val instanceof \DateTimeInterface) {
                    $val = $val->format('d/m/Y H:i');
                } elseif (is_string($val) && in_array($key, ['description', 'current_address', 'professional', 'work_place'])) {
                    $val = Str::limit($val, 80);
                } elseif (is_string($val)) {
                    $val = Str::limit($val, 60);
                }
                $row[$key] = $val;
            }
            $rows[] = $row;
        }

        return response()->json([
            'data' => $rows,
            'columns' => $columns,
            'next_page_url' => $paginator->nextPageUrl(),
            'prev_page_url' => $paginator->previousPageUrl(),
            'count' => $paginator->count(),
        ]);
    }

    /**
     * Chi tiết ứng viên (full data, không truncate)
     */
    public function detail(Request $request, string $type, int $id): JsonResponse
    {
        if ($id < 1) {
            return response()->json(['error' => 'Invalid id'], 400);
        }

        $config = match ($type) {
            'hdnd-tinh' => [HdndCandidate::query()->with('detailInfo'), config('candidates_columns.hdnd_tinh'), true],
            'quoc-hoi' => [HdndQhCandidate::query()->with('detailInfo'), config('candidates_columns.quoc_hoi'), true],
            'xa' => [HdndXaCandidate::query(), config('candidates_columns.xa'), false],
            default => null,
        };

        if (! $config) {
            return response()->json(['error' => 'Invalid type'], 404);
        }

        $c = $config[0]->find($id);
        if (! $c) {
            return response()->json(['error' => 'Not found'], 404);
        }

        $columns = $config[1];
        $mergeDetail = $config[2];
        $row = [];
        foreach (array_keys($columns) as $key) {
            $val = $mergeDetail ? (optional($c->detailInfo)->{$key} ?? $c->{$key} ?? null) : ($c->{$key} ?? null);
            if ($val instanceof \DateTimeInterface) {
                $val = $val->format('d/m/Y H:i');
            }
            $row[$key] = $val;
        }

        return response()->json(['data' => $row]);
    }

    /**
     * Filter options (distinct province) – cache 10 phút
     */
    public function filters(string $type): JsonResponse
    {
        $model = match ($type) {
            'hdnd-tinh' => HdndCandidate::class,
            'quoc-hoi' => HdndQhCandidate::class,
            'xa' => HdndXaCandidate::class,
            default => null,
        };

        if (! $model) {
            return response()->json(['provinces' => []], 404);
        }

        $cacheKey = "candidates_filters_provinces_{$type}";

        $provinces = Cache::remember($cacheKey, self::FILTERS_CACHE_TTL, function () use ($model) {
            return $model::query()
                ->select('province')
                ->whereNotNull('province')
                ->where('province', '!=', '')
                ->distinct()
                ->orderBy('province')
                ->limit(self::FILTER_LIMIT)
                ->pluck('province')
                ->values()
                ->all();
        });

        return response()->json(['provinces' => $provinces]);
    }
}
