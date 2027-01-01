<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1299 {
public static function run($l0, $l1, $l2, $l3) {
$l4 = 0.0;
$l4 = $l2;
do {
$t0 = ($l2 <= (0.0));
if ($t0) { break 1; }
$l4 = (__fdiv((\floor((($l2 * (133.33333333333334)) + (5.0E-5)))), (100.0))) * (0.75);
} while (false);
$t1 = F860::run($l2, $l3);
return ($l0 * $t1) + ((__fdiv($l1, (1000.0))) * $l4);
}
}
