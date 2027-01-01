<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1396 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l5 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$t0 = F1431::run($l2);
$l6 = $t0;
$t1 = F1431::run($l3);
$l7 = $t1;
__storeI328($l5 + 14, $l4);
$l8 = $l6 & 65535;
__storeI3216($l5 + 10, $l8);
$l9 = $l7 & 65535;
__storeI3216($l5 + 12, $l9);
$l10 = ($l1 + 72) & 0xFFFFFFFF;
$t2 = __loadI32($l1 + 72);
$l6 = $t2;
$l7 = 0;
$l4 = $l4 & 255;
$t3 = __loadI64($l1 + 80);
$l11 = $t3;
$l12 = $l11;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l12 === 0);
if ($t4) { break 2; }
do {
$t5 = __loadI3216U($l6);
$t6 = ($t5 !== $l8);
if ($t6) { break 1; }
$t7 = __loadI3216U((($l6 + 2) & 0xFFFFFFFF));
$t8 = ($t7 !== $l9);
if ($t8) { break 1; }
$t9 = __loadI328U((($l6 + 4) & 0xFFFFFFFF));
$t10 = ($t9 === $l4);
if ($t10) { break 4; }
} while (false);
$l12 = __add64($l12, -1);
$l6 = ($l6 + 6) & 0xFFFFFFFF;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t11 = F74::run($l10, 6, 644441495);
$l6 = $t11;
$t12 = __loadI3216U($l5 + 14);
__storeI3216($l6 + 4, $t12);
$t13 = __loadI32($l5 + 10);
__storeI32($l6, $t13);
$l7 = ($l11 & 0xFFFFFFFF);
$t14 = __loadI328U($l1 + 274);
$t15 = $t14;
if ($t15) { break 1; }
$t16 = F1432::run($l0, ($l5 + 10) & 0xFFFFFFFF);
$l6 = $t16;
$t17 = F74::run(($l1 + 96) & 0xFFFFFFFF, 4, 644441495);
__storeI32($t17, $l6);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 16) & 0xFFFFFFFF;
return $l7;
}
}
