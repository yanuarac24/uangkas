<?php

namespace App\Imports;

use App\Models\Category;
use App\Models\Person;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class TransactionsImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        DB::transaction(function () use ($rows) {
            foreach ($rows as $row) {
                $data = Validator::make($row->toArray(), [
                    'name' => ['required', 'string', 'max:255'],
                    'date' => ['required', 'date'],
                    'amount' => ['required', 'integer', 'min:0'],
                    'type' => ['required', 'in:income,expense'],
                    'person' => ['required', 'string', 'max:255'],
                    'category' => ['nullable', 'string', 'max:255'],
                    'description' => ['nullable', 'string', 'max:1000'],
                ])->validate();

                $person = Person::firstOrCreate(['name' => $data['person']]);

                $categoryId = null;
                if (!empty($data['category'])) {
                    $categoryId = Category::firstOrCreate(
                        ['name' => $data['category'], 'type' => $data['type']]
                    )->id;
                }

                Transaction::create([
                    'name' => $person->name,
                    'person_id' => $person->id,
                    'date' => Carbon::parse($data['date']),
                    'amount' => $data['amount'],
                    'type' => $data['type'],
                    'category_id' => $categoryId,
                    'description' => $data['description'] ?? null,
                ]);
            }
        });
    }
}
