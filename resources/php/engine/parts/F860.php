<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F860 {
public static function run($l0, $l1) {
$l2 = 0.0;
$l2 = 0.0;
do {
$t0 = ($l0 <= (0.0));
if ($t0) { break 1; }
$l1 = $l1 & 65535;
$t1 = ($l1 === 0);
if ($t1) { break 1; }
$l2 = __fdiv(((__fdiv((\floor((($l0 * (133.33333333333334)) + (5.0E-5)))), (100.0))) * (0.75)), ((float)$l1));
} while (false);
return $l2;
}
}
