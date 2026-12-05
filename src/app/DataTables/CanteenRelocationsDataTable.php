<?php

namespace App\DataTables;

use App\Models\CanteenRelocation;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class CanteenRelocationsDataTable extends DataTable
{
    
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->editColumn('created_at', function ($relocation) {
                return $relocation->created_at
                    ? $relocation->created_at->format('d-m-Y H:i')
                    : '-';
            })
            ->rawColumns([]);
    }

    public function query(CanteenRelocation $model): QueryBuilder
    {
        return $model->newQuery()
            ->with([
                'canteen',
                'oldBuilding',
                'oldFloor',
                'newBuilding',
                'newFloor',
                'relocatedBy',
            ]);
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('canteen-relocations-table')
            ->columns($this->getColumns())
            ->postAjax([
                'url' => route('canteens.relocation-history.search'),
                'headers' => [
                    'X-CSRF-TOKEN' => csrf_token(),
                ],
            ])
            ->orderBy(7, 'desc')
            ->pageLength(10)
            ->parameters([
                'lengthMenu' => [10, 25, 50, 100],
                'searching' => true,
                'ordering' => true,
                'autoWidth' => false,
                'language' => [
                    'search' => 'Cari:',
                    'searchPlaceholder' => 'Cari riwayat relokasi...',
                    'lengthMenu' => 'Tampilkan _MENU_ data',
                    'info' => 'Menampilkan _START_–_END_ dari _TOTAL_ riwayat',
                    'infoEmpty' => 'Tidak ada data',
                    'zeroRecords' => 'Data tidak ditemukan',
                    'emptyTable' => 'Belum ada riwayat relokasi',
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
            Column::make('canteen_code')->title('Kode Kantin'),
            Column::make('canteen_name')->title('Nama Kantin'),
            Column::make('old_building_name')->title('Gedung Lama'),
            Column::make('old_floor_name')->title('Lantai Lama'),
            Column::make('new_building_name')->title('Gedung Baru'),
            Column::make('new_floor_name')->title('Lantai Baru'),
            Column::make('relocated_by_name')->title('Direlokasi Oleh'),
            Column::make('created_at')->title('Waktu Relokasi'),
        ];
    }

    protected function filename(): string
    {
        return 'CanteenRelocations_' . date('YmdHis');
    }
}