<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1139 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l13 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l13;
__storeI64($l13 + 128, 0);
__storeI64($l13 + 120, 0);
__storeI64($l13 + 112, 0);
__storeI64($l13 + 104, 0);
do {
$t0 = __loadI64($l2 + 8);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
do {
do {
$t2 = __loadI328U($l10);
$t3 = $t2;
if ($t3) { break 1; }
$t4 = __loadF64($l4);
$l14 = $t4;
break 2;
} while (false);
__storeI328($l10, 0);
$t5 = __loadF64($l11);
$l14 = $t5;
__storeI64($l11, 0);
$t6 = __loadF64($l11 + 8);
$l15 = $t6;
__storeI64($l11 + 8, 0);
$t7 = __loadF64($l4);
$l14 = ($l14 + $l15) + $t7;
} while (false);
$t8 = __loadI64($l2);
$l16 = $t8;
__storeI64($l2, 0);
$t9 = __loadI64($l2 + 8);
$l17 = $t9;
__storeI64($l2 + 8, 0);
$t10 = __loadI64($l2 + 16);
$l18 = $t10;
__storeI64($l2 + 16, 0);
__storeI64($l13 + 152, $l18);
__storeI64($l13 + 144, $l17);
__storeI64($l13 + 136, $l16);
F1143::run(($l13 + 104) & 0xFFFFFFFF, $l0, $l1, ($l13 + 136) & 0xFFFFFFFF, $l3, $l14, $l5, $l6, $l7, $l8);
$t11 = __loadF64($l13 + 128);
$l5 = $t11;
$t12 = __loadI64($l13 + 120);
$l16 = $t12;
$t13 = __loadI64($l13 + 112);
$l17 = $t13;
$l8 = $l17;
$t14 = __loadI32($l13 + 104);
$l11 = $t14;
$l2 = $l11;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t15 = ($l8 === 0);
if ($t15) { break 2; }
__copy($__bloodpdfEngineM, $l13, $l2, 104);
F114::run($l9, $l13);
$l8 = __add64($l8, -1);
$l2 = ($l2 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t16 = __loadI64(0 + 1298392);
$l8 = $t16;
$l18 = $l8 & 4294967295;
__storeI64(0 + 1298392, ((($l18 === 4294967295)) ? 4294967295 : (__add64($l18, 1))) | ($l8 & -4294967296));
F154::run($l11, ($l11) ? ((($l16 === 0)) ? $l17 : 0) : $l17, $l16);
__storeF64($l4, $l14 + $l5);
__storeI6432(0 + 1298392, $l8);
__storeI328($l12, 1);
} while (false);
$__bloodpdfEngineG0 = ($l13 + 160) & 0xFFFFFFFF;
}
}
