<?php

namespace App\Ai\Tools;

use App\Models\Car;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;
use Stringable;

class SearchCarsTool implements Tool
{
    /**
     * @param  int  $userId  The authenticated user ID to scope inventory access.
     */
    public function __construct(protected int $userId) {}

    /**
     * Get the description of the tool's purpose.
     */
    public function description(): Stringable|string
    {
        return 'Search cars for the current user by make, model, year, color, registration number, VIN, fuel type, transmission, mileage, price, or notes. Use an empty query to return all cars and total count.';
    }

    /**
     * Execute the tool.
     */
    public function handle(Request $request): Stringable|string
    {
        $query = Str::of($request->string('query')->toString())
            ->squish()
            ->toString();

        $limit = max(1, min($request->integer('limit', 8), 25));

        $carsQuery = Car::query()
            ->where('user_id', $this->userId);

        if ($query !== '') {
            $this->applySearch($carsQuery, $query);
        }

        $totalMatches = (clone $carsQuery)->count();

        $cars = $carsQuery
            ->orderByDesc('updated_at')
            ->limit($limit)
            ->get([
                'id',
                'make',
                'model',
                'year',
                'color',
                'registration_number',
                'vin',
                'mileage',
                'price',
                'fuel_type',
                'transmission',
                'notes',
            ]);

        $payload = [
            'query' => $query,
            'total_matches' => $totalMatches,
            'displayed' => $cars->count(),
            'cars' => $cars->map(fn (Car $car): array => [
                'id' => $car->id,
                'make' => $car->make,
                'model' => $car->model,
                'year' => $car->year,
                'color' => $car->color,
                'registration_number' => $car->registration_number,
                'vin' => $car->vin,
                'mileage' => $car->mileage,
                'price' => $car->price,
                'fuel_type' => $car->fuel_type,
                'transmission' => $car->transmission,
                'notes' => $car->notes ? Str::limit($car->notes, 200) : null,
            ])->values()->all(),
        ];

        $result = json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

        return is_string($result)
            ? $result
            : "{\n  \"query\": \"\",\n  \"total_matches\": 0,\n  \"displayed\": 0,\n  \"cars\": []\n}";
    }

    /**
     * Get the tool's schema definition.
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'query' => $schema
                ->string()
                ->description('Natural-language search query for the current user\'s cars. Use empty string to get all cars and total count. Example: "red honda 2022"'),
            'limit' => $schema
                ->integer()
                ->description('Maximum number of cars to return. Use values between 1 and 25.'),
        ];
    }

    /**
     * Apply a flexible search against user-scoped cars.
     */
    protected function applySearch(Builder $carsQuery, string $query): void
    {
        $searchableColumns = [
            'make',
            'model',
            'color',
            'registration_number',
            'vin',
            'fuel_type',
            'transmission',
            'notes',
        ];

        $tokens = $this->extractTokens($query);

        $carsQuery->where(function (Builder $searchQuery) use ($searchableColumns, $query, $tokens): void {
            $this->addLikeGroup($searchQuery, $searchableColumns, $query);

            foreach ($tokens as $token) {
                $searchQuery->orWhere(function (Builder $tokenQuery) use ($searchableColumns, $token): void {
                    $this->addLikeGroup($tokenQuery, $searchableColumns, $token);
                });
            }

            $this->addNumericMatches($searchQuery, $query);
        });
    }

    /**
     * Add LIKE comparisons across a set of columns.
     *
     * @param  array<int, string>  $columns
     */
    protected function addLikeGroup(Builder $query, array $columns, string $value): void
    {
        $query->where(function (Builder $columnQuery) use ($columns, $value): void {
            foreach ($columns as $column) {
                $columnQuery->orWhere($column, 'like', '%'.$value.'%');
            }
        });
    }

    /**
     * Add numeric comparisons for common numeric fields.
     */
    protected function addNumericMatches(Builder $query, string $rawQuery): void
    {
        preg_match_all('/\d+/', $rawQuery, $matches);

        $numbers = collect($matches[0] ?? [])
            ->unique()
            ->take(3)
            ->values();

        foreach ($numbers as $number) {
            $intValue = (int) $number;

            if ($intValue <= 0) {
                continue;
            }

            $query->orWhere('id', $intValue)
                ->orWhere('year', $intValue)
                ->orWhere('mileage', $intValue);
        }
    }

    /**
     * Extract useful text tokens from a query.
     *
     * @return Collection<int, string>
     */
    protected function extractTokens(string $query): Collection
    {
        $normalized = Str::of($query)
            ->lower()
            ->replaceMatches('/[^a-z0-9]+/', ' ')
            ->squish()
            ->toString();

        if ($normalized === '') {
            return collect();
        }

        return collect(explode(' ', $normalized))
            ->filter(fn (string $token): bool => strlen($token) >= 2)
            ->unique()
            ->take(8)
            ->values();
    }
}