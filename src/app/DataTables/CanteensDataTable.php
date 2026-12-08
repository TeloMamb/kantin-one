<?php

namespace App\DataTables;

use App\Models\Canteen;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class CanteensDataTable extends DataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->editColumn('code', fn ($canteen) => $canteen->code)
            ->editColumn('name', fn ($canteen) => $canteen->name)
            ->addColumn('location', function ($canteen) {
                if (! $canteen->building) {
                    return '-';
                }

                $building = $canteen->building;
                $floor = $canteen->floor;

                $buildingLabel = $building->name;

                if ($building->trashed()) {
                    $buildingLabel .= ' <span class="badge bg-danger">Tidak dapat digunakan</span>';
                } elseif (! $building->is_active) {
                    $buildingLabel .= ' <span class="badge bg-secondary">Nonaktif</span>';
                }

                if (! $floor) {
                    return $buildingLabel;
                }

                $floorLabel = $floor->name;

                if ($floor->trashed()) {
                    $floorLabel .= ' <span class="badge bg-danger">Tidak dapat digunakan</span>';
                } elseif (! $floor->is_active) {
                    $floorLabel .= ' <span class="badge bg-secondary">Nonaktif</span>';
                }

                return $buildingLabel . ' (' . $floorLabel . ')';
            })
            ->editColumn('description', fn ($canteen) => $canteen->description ?: '-')
            ->addColumn('status_label', function ($canteen) {
                return $canteen->is_active
                    ? '<span class="badge bg-success">Aktif</span>'
                    : '<span class="badge bg-secondary">Nonaktif</span>';
            })
            ->addColumn('action', function ($canteen) {
                if (! $canteen->is_active) {
                    return '-';
                }

                return view(
                    'canteens.partials.master-actions',
                    compact('canteen')
                )->render();
            })
            ->filter(function ($query) {
                // Filter Status
                if (request()->filled('status')) {
                    $query->where('is_active', request('status'));
                }

                // Filter Lokasi Gedung
                if (request()->filled('building_id')) {
                    $query->where('building_id', request('building_id'));
                }
            })
            ->rawColumns(['location', 'status_label', 'action'])
            ->setRowId('id');
    }

    public function query(Canteen $model): QueryBuilder
    {
        return $model->newQuery()
            ->with(['building', 'floor'])
            ->latest();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('canteens-table')
            ->columns($this->getColumns())
            ->postAjax([
                'url' => route('canteens.search'),
                'headers' => [
                    'X-CSRF-TOKEN' => csrf_token(),
                ],
                'data' => 'function(data) {
                    data.building_id = document.querySelector("#canteenLocation")?.value ?? "";
                    data.status = document.querySelector("#canteenStatus")?.value ?? "";
                }',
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
                    'searchPlaceholder' => 'Cari kode atau nama kantin...',
                    'lengthMenu' => 'Tampilkan _MENU_ data',
                    'info' => 'Menampilkan _START_–_END_ dari _TOTAL_ kantin',
                    'infoEmpty' => 'Tidak ada data',
                    'zeroRecords' => 'Data tidak ditemukan',
                    'emptyTable' => 'Belum ada data kantin',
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
                ->title('#')
                ->searchable(false)
                ->orderable(false)
                ->width(50),

            Column::make('code')
                ->title('Kode Kantin'),

            Column::make('name')
                ->title('Nama Kantin'),

            Column::computed('location')
                ->title('Lokasi')
                ->searchable(false)
                ->orderable(false),

            Column::make('description')
                ->title('Deskripsi'),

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
        return 'Canteens_' . date('YmdHis');
    }
}
