<?php

declare(strict_types=1);

// Exercise the streaming parser, pagination, repeated headers and text layout.
// Keep the profile independent of the benchmark fixtures.
echo '<style>body{font:10pt Helvetica}table{border-collapse:collapse;width:100%}
th,td{padding:3pt 5pt;border-bottom:1px solid #bbb}.num{text-align:right}
th{background:#eee}</style><h1>Stock report</h1><table><thead><tr>
<th>Warehouse</th><th>Part</th><th>Count</th></tr></thead><tbody>';
for ($i = 1; $i <= 2400; ++$i) {
    $name = $i % 53 ? "Component $i" : "<b>Assembly $i</b>";
    echo '<tr><td>Site ', $i % 17, '</td><td>', $name, '</td><td class="num">', $i * 127 % 65537, '</td></tr>';
}
echo '</tbody></table>';
