<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2436 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0;
$l13 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l13;
$t0 = F1983::run($l0, $l1, 1238816);
$l14 = $t0;
do {
do {
$t1 = __loadI328U((($l2 + 1464) & 0xFFFFFFFF));
$l15 = $t1;
$t2 = ($l15 === 0);
if ($t2) { break 1; }
$t3 = __loadI32($l2 + 1465);
__storeI32($l13 + 16, $t3);
$t4 = __loadI32($l2 + 1468);
__storeI32($l13 + 19, $t4);
$t5 = __loadF64($l2 + 1456);
$l16 = $t5;
$t6 = __loadI64($l2 + 1448);
$l17 = $t6;
break 2;
} while (false);
F1581::run($l13, $l0, $l1, 1246712);
$t7 = __loadI64($l13 + 8);
$t8 = __loadI64($l13);
$l15 = (int)(($t8 === 1));
$l17 = ($l15) ? $t7 : 0;
$l16 = 0.0;
} while (false);
__storeI328($l13 + 40, $l15);
__storeF64($l13 + 32, $l16);
__storeI64($l13 + 24, $l17);
$t9 = __loadI32($l13 + 16);
__storeI32($l13 + 41, $t9);
$t10 = __loadI32($l13 + 19);
__storeI32($l13 + 44, $t10);
do {
do {
do {
$t11 = (($l5 & 1) === 0);
if ($t11) { break 1; }
$t12 = __loadI64($l6);
$l17 = $t12;
$t13 = F74::run($l7, 24, 446345665);
$l1 = $t13;
__storeI32($l1 + 16, $l3);
__storeI64($l1 + 8, $l14);
__storeI64($l1, $l17);
$t14 = F895::run($l2);
$t15 = $t14 & 1;
if ($t15) { break 2; }
$t16 = F889::run($l2);
$l1 = $t16;
$t17 = $l4 & 1;
if ($t17) { break 2; }
$t18 = (($l1 & 1) === 0);
if ($t18) { break 3; }
break 2;
} while (false);
$t19 = (($l4 & 1) === 0);
if ($t19) { break 2; }
} while (false);
__storeI328($l12, 1);
} while (false);
$l2 = ($l2 + 1496) & 0xFFFFFFFF;
$l17 = $l14;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t20 = ($l17 === 0);
if ($t20) { break 2; }
F2439::run($l8, ($l13 + 24) & 0xFFFFFFFF);
F2439::run($l9, $l2);
F908::run($l10, $l4);
F2440::run($l11, 0);
$l17 = __add64($l17, -1);
continue 1;
}
} while (false);
do {
$t21 = __loadI64($l6);
$l17 = $t21;
$l14 = __add64($l17, $l14);
$t22 = __ltu64($l14, $l17);
if ($t22) { break 1; }
__storeI64($l6, $l14);
$__bloodpdfEngineG0 = ($l13 + 48) & 0xFFFFFFFF;
return;
} while (false);
F45::run(223172832, 69);
throw new \RuntimeException('wasm trap: unreachable');
}
}
