<?php

namespace App\Helpers;

use Carbon\Carbon;

class MetaAdsHelper
{
    /**
     * Formatear números para mostrar en dashboard
     */
    public static function formatNumber($number, $decimals = 2): string
    {
        if ($number >= 1000000) {
            return number_format($number / 1000000, $decimals) . 'M';
        } elseif ($number >= 1000) {
            return number_format($number / 1000, $decimals) . 'K';
        }
        
        return number_format($number, $decimals);
    }

    /**
     * Formatear moneda
     */
    public static function formatCurrency($amount, $currency = 'USD'): string
    {
        $symbols = [
            'USD' => '$',
            'EUR' => '€',
            'GBP' => '£',
            'MXN' => '$',
        ];

        $symbol = $symbols[$currency] ?? $currency;
        return $symbol . number_format($amount, 2);
    }

    /**
     * Calcular porcentaje de cambio
     */
    public static function calculatePercentageChange($current, $previous): float
    {
        if ($previous == 0) {
            return $current > 0 ? 100 : 0;
        }

        return (($current - $previous) / $previous) * 100;
    }

    /**
     * Generar color basado en porcentaje
     */
    public static function getPercentageColor($percentage): string
    {
        if ($percentage > 0) {
            return 'text-green-600';
        } elseif ($percentage < 0) {
            return 'text-red-600';
        }
        
        return 'text-gray-600';
    }

    /**
     * Validar formato de archivo CSV
     */
    public static function validateCsvFormat($filePath): array
    {
        $errors = [];
        
        if (!file_exists($filePath)) {
            $errors[] = 'Archivo no encontrado';
            return $errors;
        }

        $handle = fopen($filePath, 'r');
        if (!$handle) {
            $errors[] = 'No se puede leer el archivo';
            return $errors;
        }

        // Validar headers esperados
        $expectedHeaders = [
            'campaign_name',
            'impressions',
            'clicks',
            'spend',
            'conversions'
        ];

        $headers = fgetcsv($handle);
        if (!$headers) {
            $errors[] = 'Archivo CSV vacío o mal formateado';
            fclose($handle);
            return $errors;
        }

        foreach ($expectedHeaders as $expected) {
            if (!in_array($expected, $headers)) {
                $errors[] = "Header faltante: {$expected}";
            }
        }

        fclose($handle);
        return $errors;
    }

    /**
     * Generar reporte de rendimiento
     */
    public static function generatePerformanceMetrics($data): array
    {
        $totalImpressions = array_sum(array_column($data, 'impressions'));
        $totalClicks = array_sum(array_column($data, 'clicks'));
        $totalSpend = array_sum(array_column($data, 'spend'));
        $totalConversions = array_sum(array_column($data, 'conversions'));

        return [
            'ctr' => $totalImpressions > 0 ? ($totalClicks / $totalImpressions) * 100 : 0,
            'cpc' => $totalClicks > 0 ? $totalSpend / $totalClicks : 0,
            'conversion_rate' => $totalClicks > 0 ? ($totalConversions / $totalClicks) * 100 : 0,
            'cost_per_conversion' => $totalConversions > 0 ? $totalSpend / $totalConversions : 0,
            'roas' => $totalSpend > 0 ? ($totalConversions * 50) / $totalSpend : 0, // Asumiendo $50 por conversión
        ];
    }
}