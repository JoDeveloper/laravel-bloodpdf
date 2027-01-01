<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F250 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 1216) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
__fill($__bloodpdfEngineM, ($l2 + 648) & 0xFFFFFFFF, 0, 568);
F251::run($l2, $l0, $l1, 0, 1244696);
$t0 = __loadI64($l0 + 32);
$l4 = $t0;
$t1 = __loadF64($l2);
$l5 = $t1;
$l6 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l4 === 0);
if ($t2) { break 2; }
$l4 = __add64($l4, -1);
$t3 = __loadI32($l0 + 24);
$t4 = __loadI328U((($t3 + $l3) & 0xFFFFFFFF));
$l6 = $t4 | $l6;
$l3 = ($l3 + 920) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l7 = 0.0;
do {
$t5 = (($l6 & 1) === 0);
if ($t5) { break 1; }
F252::run(($l2 + 648) & 0xFFFFFFFF, $l0, $l1, 0, 1244696, 0, 0);
$t6 = __loadI32($l2 + 968);
$t7 = __loadI64($l2 + 976);
$t8 = __loadI64($l2 + 984);
F253::run($t6, $t7, $t8);
$t9 = __loadI32($l2 + 992);
$t10 = __loadI64($l2 + 1000);
$t11 = __loadI64($l2 + 1008);
F254::run($t9, $t10, $t11);
$t12 = __loadI328U($l2 + 648);
$l3 = $t12;
__copy($__bloodpdfEngineM, ($l2 + 17) & 0xFFFFFFFF, (($l2 + 648) & 0xFFFFFFFF) | 1, 319);
$t13 = ($l3 === 0);
if ($t13) { break 1; }
__copy($__bloodpdfEngineM, ($l2 + 336) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF, 312);
$l7 = 0.0;
$l8 = 0.0;
do {
$t14 = __loadI328U($l2 + 636);
$t15 = ($t14 < 2);
if ($t15) { break 1; }
$t16 = __loadF64($l2 + 624);
$t17 = F152::run(0.0, $t16);
$l8 = $t17;
} while (false);
do {
$t18 = __loadI328U($l2 + 604);
$t19 = ($t18 < 2);
if ($t19) { break 1; }
$t20 = __loadF64($l2 + 592);
$t21 = F152::run(0.0, $t20);
$l7 = $t21;
} while (false);
$t22 = F255::run(($l2 + 408) & 0xFFFFFFFF, $l5);
$t23 = F152::run(0.0, $t22);
$l9 = $t23;
$t24 = F255::run(($l2 + 360) & 0xFFFFFFFF, $l5);
$t25 = F152::run(0.0, $t24);
$l10 = $t25;
$t26 = F255::run(($l2 + 504) & 0xFFFFFFFF, $l5);
$t27 = F152::run(0.0, $t26);
$l11 = $t27;
$t28 = F255::run(($l2 + 456) & 0xFFFFFFFF, $l5);
$l5 = $t28;
$t29 = __loadI32($l2 + 552);
$t30 = __loadI64($l2 + 560);
$t31 = __loadI64($l2 + 568);
F256::run($t29, $t30, $t31);
$t32 = F152::run(0.0, $l5);
$l7 = $l7 + ($l8 + (($l11 + ($l9 + $l10)) + $t32));
} while (false);
$__bloodpdfEngineG0 = ($l2 + 1216) & 0xFFFFFFFF;
return $l7;
}
}
