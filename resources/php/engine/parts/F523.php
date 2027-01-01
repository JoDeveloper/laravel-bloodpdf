<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F523 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l10 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
do {
do {
$t0 = (((int)(($l4 === 0))) === 0);
if ($t0) { break 1; }
$l11 = 0;
break 2;
} while (false);
$t1 = F270::run($l4, 16, 3891308017);
$l11 = ($t1 & 0xFFFFFFFF);
} while (false);
do {
$t2 = !__ltu64($l3, $l2);
if ($t2) { break 1; }
$l12 = ($l7 + (($l9 & 1) ? 2728 : 2696)) & 0xFFFFFFFF;
$l1 = ($l1 + (((($l3 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t3 = __loadI64($l1 + 8);
$l13 = $t3;
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l2 === $l13);
if ($t4) { break 2; }
$l3 = 0;
do {
$t5 = __loadI32($l1);
$l9 = ($t5 + (__mul32((($l2 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
$t6 = __loadI32($l9);
$l7 = $t6;
$t7 = !__ltu64($l7, $l6);
if ($t7) { break 1; }
$t8 = __loadI6432U((($l5 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l3 = $t8;
} while (false);
$t9 = __loadI6416U($l9 + 20);
$l14 = $t9;
$t10 = __loadI32($l9 + 4);
$l9 = $t10;
do {
do {
$t11 = !__ltu64($l3, $l8);
if ($t11) { break 1; }
F524::run(($l10 + 16) & 0xFFFFFFFF, ($l12 + (__mul32((($l3 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l10 + 23, 0);
__storeI64($l10 + 16, 0);
} while (false);
$l2 = __add64($l2, 1);
$l3 = $l9;
$l14 = __add64($l14, $l3);
$l14 = (__ltu64($l14, $l4)) ? $l14 : $l4;
$l3 = __sub64($l14, $l3);
$l3 = (__ltu64($l14, $l3)) ? 0 : $l3;
$l9 = ($l11 + (($l9 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t12 = ($l3 === 0);
if ($t12) { continue 2; }
F525::run($l10, $l9, ($l10 + 16) & 0xFFFFFFFF);
$t13 = __loadI64($l10 + 8);
__storeI64($l9 + 8, $t13);
$t14 = __loadI64($l10);
__storeI64($l9, $t14);
$l3 = __add64($l3, -1);
$l9 = ($l9 + 16) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
__storeI64($l0 + 16, $l4);
__storeI64($l0 + 8, $l4);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l11);
$__bloodpdfEngineG0 = ($l10 + 32) & 0xFFFFFFFF;
}
}
