<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2412 {
public static function run($l0, $l1, $l2) {
$t0 = F152::run(1.0E-6, $l2 - $l1);
$t1 = F375::run(__fdiv(($l0 - $l1), $t0), 0.0, 1.0);
$l1 = \floor((($t1 * (65535.0)) + (0.5)));
return (($l1 != $l1)) ? 0 : (__sat_u32((__fmin((__fmax($l1, (0.0))), (65535.0)))));
}
}
