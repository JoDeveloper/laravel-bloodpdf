<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2493 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0;
$t0 = F2494::run($l0);
$l2 = $t0;
$t1 = F2494::run($l1);
$l3 = $t1;
do {
do {
do {
$l2 = $l2 & 1;
$t2 = ($l2 === 0);
if ($t2) { break 1; }
$t3 = (($l3 & 1) === 0);
if ($t3) { break 1; }
$t4 = __loadF64($l0);
$t5 = F1517::run($t4);
$l4 = $t5;
$t6 = __loadF64($l1);
$t7 = F1517::run($t6);
$l5 = $t7;
$t8 = ($l4 > ($l5 + (0.0001)));
if ($t8) { break 2; }
$l3 = 4294967295;
$t9 = (($l4 + (0.0001)) < $l5);
if ($t9) { break 3; }
$t10 = __loadI328U($l0 + 12);
$t11 = __loadI32((($t10 << (2 & 31)) & 0xFFFFFFFF) + 1244112);
$l2 = $t11;
$t12 = __loadI328U($l1 + 12);
$t13 = __loadI32((($t12 << (2 & 31)) & 0xFFFFFFFF) + 1244112);
$l6 = $t13;
$t14 = ($l2 > $l6);
if ($t14) { break 2; }
$t15 = ($l2 < $l6);
if ($t15) { break 3; }
$l3 = 1;
$t16 = __loadI32($l0 + 16);
$l0 = $t16;
$t17 = __loadI32($l1 + 16);
$l1 = $t17;
$t18 = ($l0 < $l1);
if ($t18) { break 3; }
$s0 = (($l0 > $l1)) ? 4294967295 : 0;
return $s0;
} while (false);
$s0 = ($l2) ? 1 : ((0 - ($l3 & 1)) & 0xFFFFFFFF);
return $s0;
} while (false);
$l3 = 1;
} while (false);
return $l3;
}
}
