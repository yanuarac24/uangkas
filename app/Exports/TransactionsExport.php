<?php

namespace App\Exports;

use App\Models\Transaction;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class TransactionsExport implements FromCollection, WithHeadings
{
    public function __construct(
        private Carbon $startDate,
        private Carbon $endDate,
        private $categoryId = null,
        private ?string $search = null,
        private $personId = null,
        private ?string $type = null,
    ) {
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $query = Transaction::query()
            ->with('category')
            ->whereBetween('date', [$this->startDate, $this->endDate]);

        if (!empty($this->search)) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('description', 'like', '%' . $this->search . '%');
            });
        }

        if (!empty($this->categoryId)) {
            $query->where('category_id', $this->categoryId);
        }

        if (in_array($this->type, ['income', 'expense'], true)) {
            $query->where('type', $this->type);
        }

        if (!empty($this->personId)) {
            $query->where('person_id', $this->personId);
        }

        return $query
            ->orderBy('date')
            ->get(['id', 'name', 'date', 'amount', 'type', 'category_id', 'person_id', 'description'])
            ->map(function ($transaction) {
                return [
                    'id' => $transaction->id,
                    'name' => $transaction->name,
                    'date' => $transaction->date->toDateString(),
                    'amount' => $transaction->amount,
                    'type' => $transaction->type,
                    'category' => $transaction->category?->name,
                    'person' => $transaction->person?->name,
                    'description' => $transaction->description,
                ];
            });
    }

    public function headings(): array
    {
        return ['ID', 'Nama', 'Tanggal', 'Jumlah', 'Tipe', 'Kategori', 'Orang', 'Deskripsi'];
    }
}
