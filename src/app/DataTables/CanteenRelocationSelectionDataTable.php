<?php

namespace App\DataTables;

use App\Models\Canteen;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class CanteenRelocationSelectionDataTable extends DataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->addColumn('location', function ($canteen) {
                if (! $canteen->building) {
                    return '-';
                }

                $building = $canteen->building;
                $floor = $canteen->floor;

                $buildingLabel = e($building->name);

                if ($building->trashed()) {
                    $buildingLabel .= ' <span class="badge bg-danger">Tidak dapat digunakan</span>';
                } elseif (! $building->is_active) {
                    $buildingLabel .= ' <span class="badge bg-secondary">Nonaktif</span>';
                }

                if (! $floor) {
                    return $buildingLabel;
                }

                $floorLabel = e($floor->name);

                if ($floor->trashed()) {
                    $floorLabel .= ' <span class="badge bg-danger">Tidak dapat digunakan</span>';
                } elseif (! $floor->is_active) {
                    $floorLabel .= ' <span class="badge bg-secondary">Nonaktif</span>';
                }

                return $buildingLabel . ' (' . $floorLabel . ')';
            })
            ->addColumn('action', function ($canteen) {
                return view(
                    'canteens.partials.relocation-selection-action',
                    compact('canteen')
                )->render();
            })
            ->rawColumns(['location', 'action']);
    }

    public function query(Canteen $model): QueryBuilder
    {
        return $model->newQuery()
            ->where('is_active', true)
            ->with(['building', 'floor'])
            ->latest();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('canteen-relocation-selection-table')
            ->columns($this->getColumns())
            ->postAjax([
                'url' => route('canteens.relocation.search'),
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
                    'searchPlaceholder' => 'Cari kode atau nama kantin...',
                    'lengthMenu' => 'Tampilkan _MENU_ data',
                    'info' => 'Menampilkan _START_–_END_ dari _TOTAL_ kantin',
                    'infoEmpty' => 'Tidak ada data',
                    'zeroRecords' => 'Data tidak ditemukan',
                    'emptyTable' => 'Belum ada kantin aktif',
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

            Column::computed('action')
                ->title('Aksi')
                ->exportable(false)
                ->printable(false)
                ->searchable(false)
                ->orderable(false)
                ->width(120)
                ->addClass('text-center'),
        ];
    }

    protected function filename(): string
    {
        return 'CanteenRelocationSelection_' . date('YmdHis');
    }
}