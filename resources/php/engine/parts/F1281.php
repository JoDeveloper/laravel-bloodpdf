<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1281 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0.0;
$l6 = 0;
$l5 = 0.0;
do {
$t0 = F186::run($l2);
$t1 = $t0 & 1;
if ($t1) { break 1; }
do {
$t2 = ($l1 < 14);
if ($t2) { break 1; }
$t3 = __loadI64($l0 + 32);
$l6 = ($l1 + 4294967282) & 0xFFFFFFFF;
$t4 = !__ltu64($l6, $t3);
if ($t4) { break 1; }
do {
$t5 = ($l3 <= (0.0));
if ($t5) { break 1; }
$l3 = (__fdiv((\floor((($l3 * (133.33333333333334)) + (1.0E-6)))), (100.0))) * (0.75);
} while (false);
$t6 = __loadI32($l0 + 24);
$l1 = ($t6 + (__mul32($l6, 1384))) & 0xFFFFFFFF;
$t7 = F183::run($l1, $l2);
$l2 = $t7;
do {
$t8 = $l4 & 1;
if ($t8) { break 1; }
$t9 = F221::run($l1, $l2, (\floor((($l3 * (85.33333333333333)) + (1.0E-9)))) * (0.01171875));
$s0 = $t9;
return $s0;
} while (false);
$t10 = F738::run($l1, $l2);
$s0 = $l3 * (__fdiv(((float)($t10 & 65535)), (1000.0)));
return $s0;
} while (false);
$t11 = F931::run((((($l1 + 4294967295) & 0xFFFFFFFF) < 13)) ? $l1 : 0, $l2);
$l5 = $l3 * (__fdiv(((float)($t11 & 65535)), (1000.0)));
} while (false);
return $l5;
}
}
