<?php

namespace App\DataTables;

use App\Models\Floor;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class FloorsRestoreDataTable extends DataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->addColumn('building_name', fn ($floor) => $floor->building?->name ?? '-')
            ->addColumn('floor_code', fn ($floor) => $floor->code)
            ->addColumn('floor_name', fn ($floor) => $floor->name)
            ->editColumn('description', fn ($floor) => $floor->description ?: '-')
            ->editColumn('deleted_at', fn ($floor) => $floor->deleted_at?->format('d-m-Y H:i') ?? '-')
            ->addColumn('action', function ($floor) {
                return view('buildings.partials.floor-restore-actions', compact('floor'))->render();
            })
            ->rawColumns(['action'])
            ->setRowId('id');
    }

    public function query(Floor $model): QueryBuilder
    {
        return $model->newQuery()
            ->with([
                'building' => function ($query) {
                    $query->withTrashed()
                        ->select('id', 'name');
                },
            ])
            ->onlyTrashed()
            ->latest('floors.deleted_at');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('floors-restore-table')
            ->columns($this->getColumns())
            ->postAjax([
                'url' => route('buildings.restore.floors.search'),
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
                    'searchPlaceholder' => 'Kode atau nama lantai...',
                    'lengthMenu' => 'Tampilkan _MENU_ data',
                    'info' => 'Menampilkan _START_–_END_ dari _TOTAL_ lantai',
                    'infoEmpty' => 'Tidak ada data',
                    'zeroRecords' => 'Data tidak ditemukan',
                    'emptyTable' => 'Tidak ada lantai di Recycle Bin',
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
            Column::make('deleted_at')
                ->title('Tanggal Dihapus')
                ->searchable(false),

            Column::computed('action')
                ->title('Aksi')
                ->searchable(false)
                ->orderable(false)
                ->width(120),
        ];
    }

    protected function filename(): string
    {
        return 'FloorsRestore_'.date('YmdHis');
    }
}
