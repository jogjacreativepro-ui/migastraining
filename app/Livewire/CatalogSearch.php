<?php

namespace App\Livewire;

use App\Services\CatalogService;
use Livewire\Attributes\Url;
use Livewire\Component;

class CatalogSearch extends Component
{
    #[Url]
    public string $q = '';

    #[Url]
    public string $category = '';

    #[Url]
    public string $method = '';

    #[Url]
    public string $level = '';

    #[Url]
    public string $date = '';

    #[Url]
    public string $sort = '';

    #[Url]
    public string $view = 'grid';

    public bool $showMobileFilters = false;

    public function setView(string $view): void
    {
        $this->view = in_array($view, ['grid', 'list'], true) ? $view : 'grid';
    }

    public function removeFilter(string $key): void
    {
        if (in_array($key, ['q', 'category', 'method', 'level', 'date', 'sort'], true)) {
            $this->{$key} = '';
        }
    }

    public function resetFilters(): void
    {
        $this->reset(['q', 'category', 'method', 'level', 'date', 'sort']);
    }

    public function render(CatalogService $catalog)
    {
        $all = $catalog->activeProgramsWithStats();

        $categories = $all->pluck('category')->unique()->values();
        $categoryCounts = $all->groupBy('category')->map->count();
        $levels = $all->pluck('detail.level')->filter()->unique()->values();
        $levelCounts = $all
            ->filter(fn ($p) => filled($p->detail?->level))
            ->groupBy(fn ($p) => $p->detail->level)
            ->map->count();
        $methodCounts = $all
            ->filter(fn ($p) => filled($p->detail?->method?->value))
            ->groupBy(fn ($p) => $p->detail->method->value)
            ->map->count();

        $filtered = $all->filter(function ($program) {
            $matchesQ = $this->q === ''
                || mb_stripos($program->title.' '.$program->subtitle.' '.$program->description, $this->q) !== false;
            $matchesCat = $this->category === '' || $program->category === $this->category;
            $matchesMethod = $this->method === '' || ($program->detail?->method?->value ?? '') === $this->method;
            $matchesLevel = $this->level === '' || ($program->detail?->level ?? '') === $this->level;
            $matchesDate = $this->date === ''
                || ($program->nearest_date !== null && $program->nearest_date->format('Y-m-d') >= $this->date);

            return $matchesQ && $matchesCat && $matchesMethod && $matchesLevel && $matchesDate;
        });

        if ($this->sort === 'popular') {
            $filtered = $filtered->sortByDesc('approved_registrations_count');
        } elseif ($this->sort === 'schedule') {
            $filtered = $filtered->sortBy(fn ($p) => $p->nearest_date?->format('Y-m-d') ?? '9999-12-31');
        }

        $activeFilters = array_filter([
            'q' => $this->q !== '' ? 'Kata kunci: "'.$this->q.'"' : null,
            'category' => $this->category !== '' ? $this->category : null,
            'method' => match ($this->method) {
                'online' => 'Daring',
                'offline' => 'Tatap Muka',
                'hybrid' => 'Hybrid',
                default => null,
            },
            'level' => $this->level !== '' ? 'Level: '.$this->level : null,
            'date' => $this->date !== '' ? 'Mulai: '.$this->date : null,
        ]);

        return view('livewire.catalog-search', [
            'programs' => $filtered->values(),
            'totalCount' => $all->count(),
            'categories' => $categories,
            'categoryCounts' => $categoryCounts,
            'levels' => $levels,
            'levelCounts' => $levelCounts,
            'methodCounts' => $methodCounts,
            'activeFilters' => $activeFilters,
            'viewMode' => in_array($this->view, ['grid', 'list'], true) ? $this->view : 'grid',
        ]);
    }
}
