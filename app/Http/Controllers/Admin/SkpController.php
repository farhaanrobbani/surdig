<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KuaActivityTheme;
use App\Models\KuaDailyData;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SkpController extends Controller
{
    public function index(Request $request): View
    {
        $year = min(max($request->integer('tahun', now()->year), 2000), 2100);
        $periode = $request->string('periode', 'bulan')->toString() === 'kuartal' ? 'kuartal' : 'bulan';

        $columns = KuaActivityTheme::activeList();

        $data = KuaDailyData::whereYear('tanggal', $year)
            ->orderBy('tanggal')
            ->get(['tanggal', 'data']);

        $monthly = [];

        foreach ($data as $item) {
            $month = (int) date('n', strtotime((string) $item->tanggal));

            foreach (array_keys($columns) as $key) {
                $monthly[$month][$key] = ($monthly[$month][$key] ?? 0) + ($item->value($key) ?? 0);
            }
        }

        if ($periode === 'kuartal') {
            $periods = [
                ['label' => 'Januari – Maret', 'months' => [1, 2, 3]],
                ['label' => 'April – Juni', 'months' => [4, 5, 6]],
                ['label' => 'Juli – September', 'months' => [7, 8, 9]],
                ['label' => 'Oktober – Desember', 'months' => [10, 11, 12]],
            ];
        } else {
            $periods = array_map(fn (int $m): array => [
                'label' => tanggal_indonesia(now()->startOfYear()->month($m), 'F'),
                'months' => [$m],
            ], range(1, 12));
        }

        $tableRows = [];

        foreach ($periods as $period) {
            $cells = array_fill_keys(array_keys($columns), 0);

            foreach ($period['months'] as $m) {
                foreach ($monthly[$m] ?? [] as $key => $sum) {
                    $cells[$key] += $sum;
                }
            }

            $tableRows[] = [
                'label' => $period['label'],
                'cells' => $cells,
                'total' => array_sum($cells),
            ];
        }

        $footer = array_fill_keys(array_keys($columns), 0);

        foreach ($tableRows as $row) {
            foreach ($row['cells'] as $key => $sum) {
                $footer[$key] += $sum;
            }
        }

        return view('admin.skp.index', [
            'columns' => $columns,
            'tableRows' => $tableRows,
            'footer' => $footer,
            'footerTotal' => array_sum($footer),
            'year' => $year,
            'periode' => $periode,
        ]);
    }
}
