<?php

namespace App\DataTables;

use App\Models\Canteen;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class CanteensInactiveDataTable extends DataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->editColumn('code', fn ($canteen) => $canteen->code)
            ->editColumn('name', fn ($canteen) => $canteen->name)
            ->editColumn('description', fn ($canteen) => $canteen->description ?: '-')
            ->addColumn('status_label', function ($canteen) {
                return '<span class="badge bg-secondary">Nonaktif</span>';
            })
            ->addColumn('action', function ($canteen) {
                return view(
                    'canteens.partials.inactive-actions',
                    compact('canteen')
                )->render();
            })
            ->filter(function ($query) {
                $query->where('is_active', false);
            }, true)
            ->rawColumns(['status_label', 'action'])
            ->setRowId('id');
    }

    public function query(Canteen $model): QueryBuilder
    {
        return $model->newQuery()
            ->where('is_active', false)
            ->latest();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('canteens-inactive-table')
            ->columns($this->getColumns())
            ->postAjax([
                'url' => route('canteens.inactive.search'),
                'headers' => [
                    'X-CSRF-TOKEN' => csrf_token(),
                ],
            ])
            ->orderBy(1)
            ->pageLength(10)
            ->parameters([
                'lengthMenu' => [10, 25, 50, 100],
                'searching' => true,
                'ordering' => true,
                'autoWidth' => false,
                'language' => [
                    'search' => 'Cari:',
                    'searchPlaceholder' => 'Kode atau nama kantin...',
                    'lengthMenu' => 'Tampilkan _MENU_ data',
                    'info' => 'Menampilkan _START_–_END_ dari _TOTAL_ kantin',
                    'infoEmpty' => 'Tidak ada data',
                    'zeroRecords' => 'Data tidak ditemukan',
                    'emptyTable' => 'Tidak ada kantin nonaktif',
                    'processing' => 'Memuat data...',
                    'paginate' => [
                        'first' => 'Pertama',
                        'last' => 'Terakhir',
                        'next' => 'Berikutnya',
                        'previous' => 'Sebelumnya',
                    ],
                ],
            ])
            ->processing(true)
            ->serverSide(true);
    }

    public function getColumns(): array
    {
        return [
            Column::make('DT_RowIndex')
                ->title('No')
                ->searchable(false)
                ->orderable(false)
                ->width(50),

            Column::make('code')->title('Kode Kantin'),
            Column::make('name')->title('Nama Kantin'),
            Column::make('description')->title('Deskripsi'),

            Column::computed('status_label')
                ->title('Status')
                ->searchable(false)
                ->orderable(false),

            Column::computed('action')
                ->title('Aksi')
                ->exportable(false)
                ->printable(false)
                ->searchable(false)
                ->orderable(false)
                ->width(150)
                ->addClass('text-center'),
        ];
    }

    protected function filename(): string
    {
        return 'CanteensInactive_'.date('YmdHis');
    }
}
