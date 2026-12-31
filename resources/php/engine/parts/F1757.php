<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1757 {
public static function run($l0) {
$l1 = 0.0;
do {
$l1 = __fdiv(((float)($l0 & 255)), (255.0));
$t0 = (((int)(($l1 <= (0.04045)))) === 0);
if ($t0) { break 1; }
$s0 = __fdiv($l1, (12.92));
return $s0;
} while (false);
$t1 = F707::run(__fdiv(($l1 + (0.055)), (1.055)), 2.4);
return $t1;
}
}
