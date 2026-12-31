<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F737 {
public static function run($l0, $l1) {
$l2 = 0;
$l3 = 0.0;
do {
$l1 = $l1 & 65535;
$t0 = ($l1 === 0);
if ($t0) { break 1; }
$l2 = $l0 & 65535;
$l0 = 0;
$t1 = F1217::run(__fdiv((((float)$l2) * (1000.0)), ((float)$l1)));
$l3 = $t1;
$t2 = ($l3 < (0.0));
if ($t2) { break 1; }
$l0 = (($l3 > (65535.0))) ? 4294967295 : ((($l3 != $l3)) ? 0 : (__sat_u32((__fmin((__fmax($l3, (0.0))), (65535.0))))));
} while (false);
return $l0;
}
}
