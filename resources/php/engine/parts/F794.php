<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F794 {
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
$t8 = __loadI328U($l0 + 72);
$t9 = __loadI328U($l1 + 72);
$t10 = ($t8 !== $t9);
if ($t10) { break 1; }
$t11 = __loadI328U($l0 + 74);
$t12 = __loadI328U($l1 + 74);
$t13 = ($t11 !== $t12);
if ($t13) { break 1; }
$t14 = __loadI32($l0 + 8);
$t15 = __loadI64($l0 + 16);
$l2 = $t15;
$t16 = __loadI32($l1 + 8);
$t17 = __loadI64($l1 + 16);
$l3 = $t17;
$t18 = F808::run((($l2 === 0)) ? 1298624 : $t14, $l2, (($l3 === 0)) ? 1298624 : $t16, $l3);
$s0 = $t18;
return $s0;
} while (false);
return 0;
}
}
