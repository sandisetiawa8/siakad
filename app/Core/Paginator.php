<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Metadata dan tautan pagination Bootstrap.
 */
final class Paginator
{
    /** @return array<string,int> */
    public static function meta(int $total, int $perPage, int $currentPage): array
    {
        $perPage = max(1, $perPage);
        $lastPage = max(1, (int) ceil($total / $perPage));
        $currentPage = min(max(1, $currentPage), $lastPage);
        $offset = ($currentPage - 1) * $perPage;

        return [
            'total'        => $total,
            'per_page'     => $perPage,
            'current_page' => $currentPage,
            'last_page'    => $lastPage,
            'from'         => $total > 0 ? $offset + 1 : 0,
            'to'           => min($total, $offset + $perPage),
            'offset'       => $offset,
        ];
    }

    /** @param array<string,int> $meta */
    public static function render(array $meta, string $page, array $query = []): string
    {
        if (($meta['last_page'] ?? 1) <= 1) {
            return '';
        }

        $current = (int) $meta['current_page'];
        $last = (int) $meta['last_page'];

        $url = static function (int $target) use ($page, $query): string {
            return route($page, array_merge($query, ['hal' => $target]));
        };

        $html = '<nav aria-label="Navigasi halaman"><ul class="pagination pagination-sm mb-0">';

        // Previous
        $html .= '<li class="page-item' . ($current <= 1 ? ' disabled' : '') . '">';
        $html .= '<a class="page-link" href="' . e($url(max(1, $current - 1))) . '" aria-label="Sebelumnya">'
            . '<i class="bi bi-chevron-left"></i></a></li>';

        $start = max(1, $current - 2);
        $end = min($last, $current + 2);

        if ($start > 1) {
            $html .= '<li class="page-item"><a class="page-link" href="' . e($url(1)) . '">1</a></li>';
            if ($start > 2) {
                $html .= '<li class="page-item disabled"><span class="page-link">…</span></li>';
            }
        }

        for ($i = $start; $i <= $end; $i++) {
            $active = $i === $current ? ' active' : '';
            $html .= '<li class="page-item' . $active . '">';
            $html .= '<a class="page-link" href="' . e($url($i)) . '">' . $i . '</a></li>';
        }

        if ($end < $last) {
            if ($end < $last - 1) {
                $html .= '<li class="page-item disabled"><span class="page-link">…</span></li>';
            }
            $html .= '<li class="page-item"><a class="page-link" href="' . e($url($last)) . '">' . $last . '</a></li>';
        }

        // Next
        $html .= '<li class="page-item' . ($current >= $last ? ' disabled' : '') . '">';
        $html .= '<a class="page-link" href="' . e($url(min($last, $current + 1))) . '" aria-label="Berikutnya">'
            . '<i class="bi bi-chevron-right"></i></a></li>';

        $html .= '</ul></nav>';

        return $html;
    }
}
