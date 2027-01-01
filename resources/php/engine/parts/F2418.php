<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2418 {
public static function run($l0, $l1, $l2) {
$l3 = 0.0;
$l3 = 1.0E-6;
do {
$l2 = $l2 - $l1;
$t0 = ($l2 < (1.0E-6));
if ($t0) { break 1; }
$t1 = ($l2 != $l2);
if ($t1) { break 1; }
$l3 = $l2;
$t2 = ($l2 != (1.0E-6));
if ($t2) { break 1; }
$l3 = 1.0E-6;
} while (false);
$t3 = F372::run(__fdiv(($l0 - $l1), $l3), 0.0, 1.0);
$l2 = \floor((($t3 * (65535.0)) + (0.5)));
return (($l2 != $l2)) ? 0 : (__sat_u32((__fmin((__fmax($l2, (0.0))), (65535.0)))));
}
}
