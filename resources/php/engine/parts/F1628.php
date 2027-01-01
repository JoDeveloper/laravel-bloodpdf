<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1628 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l2 = 1;
do {
do {
$t0 = ($l1 !== 2294967296);
if ($t0) { break 1; }
$t1 = __loadI328U($l0 + 3036);
$t2 = ($t1 > 2);
if ($t2) { break 1; }
$t3 = __loadF64($l0 + 2792);
$t4 = ($t3 < (0.999));
if ($t4) { break 1; }
$t5 = F170::run($l0);
$l1 = $t5;
$t6 = __loadI328U($l0);
$t7 = $t6 & 255;
if ($t7) { break 1; }
$t8 = $l1 & 1;
if ($t8) { break 1; }
$t9 = __loadI328U($l0 + 3111);
$t10 = $t9;
if ($t10) { break 2; }
$t11 = __loadI328U($l0 + 3044);
$t12 = $t11;
if ($t12) { break 2; }
$l2 = 1;
$t13 = __loadI64((($l0 + 1936) & 0xFFFFFFFF));
$t14 = ($t13 !== 0);
if ($t14) { break 1; }
$l2 = 1;
$t15 = F548::run($l0);
$t16 = $t15 & 1;
if ($t16) { break 1; }
$t17 = __loadI328U($l0 + 3045);
$t18 = $t17;
if ($t18) { break 1; }
$t19 = __loadI328U($l0 + 3047);
$t20 = $t19;
if ($t20) { break 1; }
$t21 = __loadI328U($l0 + 3048);
$l2 = $t21;
} while (false);
$s0 = $l2;
return $s0;
} while (false);
return 1;
}
}
