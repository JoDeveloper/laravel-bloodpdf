<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F159 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
do {
$t0 = __loadI328U($l2 + 2867);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$t2 = __loadF64($l2 + 2632);
$t3 = F1723::run($l0, $l1, $t2);
$s0 = $t3;
return $s0;
} while (false);
do {
do {
do {
do {
$t4 = ($l1 > 13);
if ($t4) { break 1; }
$t5 = __loadI328U($l2 + 2866);
$t6 = $t5;
if ($t6) { break 2; }
break 4;
} while (false);
$t7 = __loadI328U($l2 + 2866);
$l3 = $t7;
do {
$t8 = __loadI64($l0 + 32);
$t9 = !__ltu64(((($l1 + 4294967282) & 0xFFFFFFFF)), $t8);
if ($t9) { break 1; }
$t10 = (($l3 & 1) === 0);
if ($t10) { break 3; }
$t11 = __loadF64($l2 + 2640);
$t12 = __loadF64($l2 + 2632);
$s0 = ((\floor((($t11 * (\floor(((($t12 * (1.3333333333333333)) * (64.0)) + (0.5))))) + (1.0E-9)))) * (0.015625)) * (0.75);
return $s0;
} while (false);
$t13 = (($l3 & 1) === 0);
if ($t13) { break 3; }
} while (false);
$t14 = __loadF64($l2 + 2632);
$t15 = __loadF64($l2 + 2640);
$s0 = $t14 * $t15;
return $s0;
} while (false);
$t16 = __loadF64($l2 + 2640);
$s0 = ((\floor(((($t16 * (1.3333333333333333)) * (64.0)) + (0.5)))) * (0.015625)) * (0.75);
return $s0;
} while (false);
$t17 = __loadF64($l2 + 2640);
return $t17;
}
}
