<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1463 {
public static function run($l0) {
$l1 = 0;
$t0 = F372::run($l0, 0.0, 1.0);
$l1 = __sat_u64((($t0 * (1000.0)) + (0.5)));
return ((((($l1 ^ \PHP_INT_MIN) < (1000 ^ \PHP_INT_MIN))) ? $l1 : 1000) & 0xFFFFFFFF);
}
}
