<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F796 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
do {
$t0 = __loadI328U($l0);
$t1 = $t0;
if ($t1) { break 1; }
$t2 = __loadI328U($l1);
$s0 = (int)(($t2 === 0));
return $s0;
} while (false);
do {
$t3 = __loadI328U($l1);
$t4 = ($t3 === 0);
if ($t4) { break 1; }
$t5 = __loadF64($l0 + 32);
$t6 = __loadF64($l1 + 32);
$t7 = ($t5 != $t6);
if ($t7) { break 1; }
$t8 = __loadF64($l0 + 40);
$t9 = __loadF64($l1 + 40);
$t10 = ($t8 != $t9);
if ($t10) { break 1; }
$t11 = __loadF64($l0 + 48);
$t12 = __loadF64($l1 + 48);
$t13 = ($t11 != $t12);
if ($t13) { break 1; }
$t14 = __loadI328U($l0 + 56);
$t15 = __loadI328U($l1 + 56);
$t16 = ($t14 !== $t15);
if ($t16) { break 1; }
$t17 = __loadI328U($l0 + 57);
$t18 = __loadI328U($l1 + 57);
$t19 = ($t17 !== $t18);
if ($t19) { break 1; }
$t20 = __loadI328U($l0 + 58);
$t21 = __loadI328U($l1 + 58);
$t22 = ($t20 !== $t21);
if ($t22) { break 1; }
$t23 = __loadI32($l0 + 8);
$t24 = __loadI64($l0 + 16);
$l2 = $t24;
$t25 = __loadI32($l1 + 8);
$t26 = __loadI64($l1 + 16);
$l3 = $t26;
$t27 = F808::run((($l2 === 0)) ? 1298624 : $t23, $l2, (($l3 === 0)) ? 1298624 : $t25, $l3);
$s0 = $t27;
return $s0;
} while (false);
return 0;
}
}
