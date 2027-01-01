<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1019 {
public static function run($l0, $l1) {
$t0 = (($l0 & 255) + 4294967292) & 0xFFFFFFFF;
if ($t0 === 0) { goto B2; } elseif ($t0 === 1) { goto B1; } else { goto B0; }
B2:
$s0 = ($l1 & 1) ? 2 : 0;
return $s0;
B1:
$l0 = ($l1 & 1) ? 0 : 2;
B0:
return $l0;
}
}
