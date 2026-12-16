<?php

namespace App\Libraries;

use CodeIgniter\HTTP\ResponseInterface;
use Dompdf\Dompdf;
use Dompdf\Options;

class PdfGenerator
{
    /**
     * Render a view into a PDF response using Dompdf.
     */
    public static function render(
        string $view,
        array $data,
        string $filename,
        string $paper = 'A4',
        string $orientation = 'portrait',
        bool $download = false
    ): ResponseInterface {
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', false);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new Dompdf($options);
        $html   = view($view, $data);

        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper($paper, $orientation);
        $dompdf->render();

        $disposition = $download ? 'attachment' : 'inline';

        return service('response')
            ->setStatusCode(200)
            ->setContentType('application/pdf')
            ->setHeader('Content-Disposition', $disposition . '; filename="' . $filename . '"')
            ->setBody($dompdf->output());
    }

    /**
     * Build a base64 SVG data URI for an area/line chart compatible with Dompdf.
     *
     * @param string[]        $labels
     * @param array<int|float> $values
     */
    public static function buildAreaChartDataUri(array $labels, array $values, int $labelStep = 1): string
    {
        $width   = 680;
        $height  = 190;
        $padL    = 72;
        $padR    = 18;
        $padT    = 16;
        $padB    = 28;
        $plotW   = $width - $padL - $padR;
        $plotH   = $height - $padT - $padB;

        $numeric = array_map('floatval', array_values($values));
        $count   = count($numeric);
        if ($count === 0) {
            $numeric = [0.0];
            $labels  = ['-'];
            $count   = 1;
        }

        $maxVal = max($numeric);
        if ($maxVal <= 0) {
            $maxVal = 100000.0;
        }

        $points = [];
        for ($i = 0; $i < $count; $i++) {
            $x = $count > 1 ? $padL + ($i / ($count - 1)) * $plotW : $padL + ($plotW / 2);
            $y = $padT + $plotH - (($numeric[$i] / $maxVal) * $plotH);
            $points[] = [round($x, 2), round($y, 2)];
        }

        $lineCoords = implode(' ', array_map(static fn ($p) => $p[0] . ',' . $p[1], $points));
        $bottomY    = $padT + $plotH;
        $firstX     = $points[0][0];
        $lastX      = $points[$count - 1][0];
        $areaCoords = "{$firstX},{$bottomY} {$lineCoords} {$lastX},{$bottomY}";

        $gridSvg = '';
        $steps   = 4;
        for ($s = 0; $s <= $steps; $s++) {
            $gy  = round($padT + ($s / $steps) * $plotH, 2);
            $val = $maxVal * (1 - $s / $steps);
            $lbl = 'Rp ' . number_format($val, 0, ',', '.');
            $gridSvg .= "<line x1=\"{$padL}\" y1=\"{$gy}\" x2=\"" . ($padL + $plotW) . "\" y2=\"{$gy}\" stroke=\"#e5e7eb\" stroke-width=\"1\" />";
            $gridSvg .= "<text x=\"" . ($padL - 6) . "\" y=\"" . ($gy + 3) . "\" text-anchor=\"end\" font-family=\"DejaVu Sans, sans-serif\" font-size=\"8.5\" fill=\"#6b7280\">{$lbl}</text>";
        }

        $xLabelsSvg = '';
        $dotsSvg    = '';
        for ($i = 0; $i < $count; $i++) {
            [$px, $py] = $points[$i];
            $dotsSvg .= "<circle cx=\"{$px}\" cy=\"{$py}\" r=\"2.8\" fill=\"#D6006E\" stroke=\"#ffffff\" stroke-width=\"1\" />";
            if ($labelStep <= 1 || $i % $labelStep === 0 || $i === $count - 1) {
                $lbl = htmlspecialchars((string) ($labels[$i] ?? ''), ENT_QUOTES, 'UTF-8');
                $xLabelsSvg .= "<text x=\"{$px}\" y=\"" . ($bottomY + 14) . "\" text-anchor=\"middle\" font-family=\"DejaVu Sans, sans-serif\" font-size=\"8.5\" fill=\"#4b5563\">{$lbl}</text>";
            }
        }

        $svg = "<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"{$width}\" height=\"{$height}\" viewBox=\"0 0 {$width} {$height}\">"
            . "<rect width=\"{$width}\" height=\"{$height}\" fill=\"#ffffff\" />"
            . $gridSvg
            . "<line x1=\"{$padL}\" y1=\"{$padT}\" x2=\"{$padL}\" y2=\"{$bottomY}\" stroke=\"#d1d5db\" stroke-width=\"1\" />"
            . "<polygon points=\"{$areaCoords}\" fill=\"#fce7f3\" fill-opacity=\"0.75\" />"
            . "<polyline points=\"{$lineCoords}\" fill=\"none\" stroke=\"#D6006E\" stroke-width=\"2.2\" stroke-linejoin=\"round\" stroke-linecap=\"round\" />"
            . $dotsSvg
            . $xLabelsSvg
            . '</svg>';

        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }
}
