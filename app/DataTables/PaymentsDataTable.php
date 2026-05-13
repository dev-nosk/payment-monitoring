<?php

namespace App\DataTables;

use App\Services\Contracts\PaymentRepositoryInterface;
use Yajra\DataTables\Facades\DataTables;

final class PaymentsDataTable
{
    public function __construct(private readonly PaymentRepositoryInterface $repo) {}

    public function json()
    {
        $query = $this->repo->query()->select([
            'id', 'reference', 'payer_name', 'amount', 'currency',
            'status', 'method', 'paid_at', 'created_by', 'created_at',
        ]);

        return DataTables::eloquent($query)
            ->addColumn('creator_name', fn ($p) => optional($p->creator)->name ?? '—')
            ->editColumn('amount', fn ($p) => number_format((float) $p->amount, 2).' '.$p->currency)
            ->editColumn('paid_at', fn ($p) => $p->paid_at?->format('Y-m-d H:i') ?? '—')
            ->editColumn('status', fn ($p) => '<span class="badge badge-'.e($p->status).'">'.e(ucfirst($p->status)).'</span>')
            ->addColumn('actions', function ($p) {
                $u = auth()->user();
                $btn = '';
                if ($u && $u->can('payments.edit')) {
                    $btn .= '<button class="btn btn-sm btn-secondary js-edit-payment" data-id="'.$p->id.'">Edit</button> ';
                }
                if ($u && $u->can('payments.delete')) {
                    $btn .= '<button class="btn btn-sm btn-danger js-delete-payment" data-id="'.$p->id.'">Delete</button>';
                }
                return $btn ?: '—';
            })
            ->rawColumns(['status', 'actions'])
            ->toJson();
    }
}
