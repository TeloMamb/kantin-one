<?php

namespace App\DataTables;

use App\Models\Floor;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class FloorsInactiveDataTable extends DataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->addColumn('building_code', fn ($floor) => $floor->building?->code ?? '-')
            ->addColumn('building_name', fn ($floor) => $floor->building?->name ?? '-')
            ->addColumn('floor_code', fn ($floor) => $floor->code)
            ->addColumn('floor_name', fn ($floor) => $floor->name)
            ->editColumn('description', fn ($floor) => $floor->description ?: '-')
            ->addColumn('status_label', function ($floor) {
                return $floor->is_active
                    ? '<span class="badge bg-success">Aktif</span>'
                    : '<span class="badge bg-secondary">Nonaktif</span>';
            })
            ->addColumn('action', function ($floor) {
                return view('buildings.partials.floor-actions', compact('floor'))->render();
            })
            ->rawColumns(['status_label', 'action'])
            ->setRowId('id');
    }

    public function query(Floor $model): QueryBuilder
    {
        return $model->newQuery()
            ->with([
                'building' => function ($query) {
                    $query->withTrashed()
                        ->select('id', 'code', 'name');
                },
            ])
            ->where('floors.is_active', false)
            ->latest('floors.created_at');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('floors-inactive-table')
            ->columns($this->getColumns())
            ->postAjax([
                'url' => route('buildings.inactive.floors.search'),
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
                    'searchPlaceholder' => 'Cari nama atau kode lantai...',
                    'lengthMenu' => 'Tampilkan _MENU_ data',
                    'info' => 'Menampilkan _START_–_END_ dari _TOTAL_ lantai',
                    'infoEmpty' => 'Tidak ada data',
                    'zeroRecords' => 'Data tidak ditemukan',
                    'emptyTable' => 'Tidak ada lantai nonaktif',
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

            Column::computed('building_name')->title('Nama Gedung'),
            Column::computed('floor_code')->title('Kode Lantai'),
            Column::computed('floor_name')->title('Nama Lantai'),
            Column::make('description')->title('Deskripsi'),

            Column::computed('status_label')
                ->title('Status')
                ->searchable(false)
                ->orderable(false),

            Column::computed('action')
                ->title('Aksi')
                ->searchable(false)
                ->orderable(false)
                ->width(120),
        ];
    }

    protected function filename(): string
    {
        return 'FloorsInactive_'.date('YmdHis');
    }
}
