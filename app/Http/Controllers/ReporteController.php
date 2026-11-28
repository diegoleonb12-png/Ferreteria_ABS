<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Venta;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReporteController extends Controller
{
    private function consultarVentas(Request $request)
    {
        $request->validate([
            'desde' => 'nullable|date',
            'hasta' => 'nullable|date|after_or_equal:desde',
        ]);

        return Venta::with(['usuario', 'metodoPago', 'detalles'])
            ->when($request->desde, fn ($q, $d) => $q->whereDate('fecha', '>=', $d))
            ->when($request->hasta, fn ($q, $h) => $q->whereDate('fecha', '<=', $h))
            ->orderBy('fecha')
            ->get();
    }

    
    public function ventas(Request $request)
    {
        $ventas = $this->consultarVentas($request);

        $porMetodo = $ventas->groupBy(fn ($v) => $v->metodoPago->nombre)
            ->map(fn ($g) => ['cantidad' => $g->count(), 'total' => $g->sum(fn ($v) => $v->total)]);

        return Pdf::loadView('reportes.ventas', [
            'ventas'    => $ventas,
            'porMetodo' => $porMetodo,
            'total'     => $ventas->sum(fn ($v) => $v->total),
            'desde'     => $request->desde,
            'hasta'     => $request->hasta,
        ])->stream('reporte-ventas.pdf');
    }

    
    public function ventasExcel(Request $request)
    {
        $ventas = $this->consultarVentas($request);

        return response()->streamDownload(function () use ($ventas) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['# Venta', 'Fecha', 'Vendedor', 'Método de pago', 'Total'], ';');
            foreach ($ventas as $v) {
                fputcsv($out, [
                    $v->id_venta,
                    $v->fecha->format('d/m/Y H:i'),
                    $v->usuario->nombre . ' ' . $v->usuario->apellido,
                    $v->metodoPago->nombre,
                    $v->total,
                ], ';');
            }
            fclose($out);
        }, 'reporte-ventas.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    
    public function inventario()
    {
        $productos = Producto::with(['categoria', 'marca', 'presentacion'])->orderBy('stock')->get();

        return Pdf::loadView('reportes.inventario', [
            'productos' => $productos,
            'valorTotal' => $productos->sum(fn ($p) => $p->stock * $p->precio),
        ])->stream('reporte-inventario.pdf');
    }

    
    public function factura(Venta $venta)
    {
        $venta->load(['usuario', 'metodoPago', 'detalles.producto']);

        return Pdf::loadView('reportes.factura', compact('venta'))->stream("factura-{$venta->id_venta}.pdf");
    }
}
