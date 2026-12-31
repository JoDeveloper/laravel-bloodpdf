<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1286 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
do {
$t0 = (($l3 & 1) === 0);
if ($t0) { break 1; }
$t1 = __loadI328U($l1 + 709);
$t2 = $t1 & 1;
if ($t2) { break 1; }
$t3 = __loadI64($l2 + 16);
$l5 = $t3;
$t4 = __loadI64($l2 + 8);
$l6 = (($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t4;
$t5 = (((int)(($l6 === 0))) === 0);
if ($t5) { break 2; }
} while (false);
F925::run($l0, $l1, $l2, $l3, 1);
break 2;
} while (false);
F1692::run(($l4 + 40) & 0xFFFFFFFF, $l2);
do {
$t6 = __loadI328U($l4 + 40);
$t7 = $t6;
if ($t7) { break 1; }
F925::run($l0, $l1, $l2, 1, 1);
break 2;
} while (false);
$t8 = __loadI328U($l4 + 41);
$l3 = $t8;
F138::run(($l4 + 16) & 0xFFFFFFFF, 0, 0, 0, 20, $l6, 0, 2130320997);
__storeI64($l4 + 64, 0);
__storeI32($l4 + 60, 0);
$t9 = __loadI64($l4 + 32);
__storeI64($l4 + 72, $t9);
$t10 = __loadI64($l4 + 16);
__storeI6432($l4 + 56, $t10);
do {
$t11 = $l3 & 1;
if ($t11) { break 1; }
F1693::run($l1, $l2, 0, $l6, ($l4 + 56) & 0xFFFFFFFF);
$t12 = __loadI64($l4 + 72);
__storeI64($l0 + 16, $t12);
$t13 = __loadI64($l4 + 64);
__storeI64($l0 + 8, $t13);
$t14 = __loadI64($l4 + 56);
__storeI64($l0, $t14);
break 2;
} while (false);
$t15 = F183::run($l1, 32);
$l7 = $t15;
$t16 = __loadI32($l2);
$l8 = (($l5 < -6917529027641081856)) ? $l2 : $t16;
$l9 = ($l8 + 4294967295) & 0xFFFFFFFF;
$l10 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t17 = ($l10 === 0);
if ($t17) { break 1; }
$l5 = __add64($l10, -1);
$t18 = !__ltu64($l5, $l6);
if ($t18) { break 2; }
$t19 = __loadI328U((($l8 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t20 = ($t19 === 32);
if ($t20) { break 3; }
$l3 = ($l9 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l5 = $l10;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l11 = $l5;
$t21 = (((int)(($l11 === 0))) === 0);
if ($t21) { break 1; }
$l5 = 0;
break 3;
} while (false);
$l5 = __add64($l11, -1);
$t22 = __loadI328U($l3);
$l12 = $t22;
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$t23 = ($l12 !== 32);
if ($t23) { continue 1; }
break;
}
F238::run(($l4 + 40) & 0xFFFFFFFF, $l2, $l11);
$t24 = __loadI32($l4 + 40);
$t25 = F1529::run($t24);
$l5 = ((($t25 & 255) === 9)) ? $l5 : $l11;
} while (false);
F1693::run($l1, $l2, $l5, $l10, ($l4 + 56) & 0xFFFFFFFF);
$l10 = $l5;
continue 4;
} while (false);
$t26 = __loadI64($l4 + 72);
__storeI64($l0 + 16, $t26);
$t27 = __loadI64($l4 + 64);
__storeI64($l0 + 8, $t27);
$t28 = __loadI64($l4 + 56);
__storeI64($l0, $t28);
break 4;
} while (false);
F41::run(1065160498, 81);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t29 = __loadI32($l4 + 56);
$l3 = $t29;
do {
$t30 = __loadI64($l4 + 64);
$l11 = $t30;
$t31 = __loadI64($l4 + 72);
$l10 = $t31;
$t32 = __ltu64($l11, $l10);
if ($t32) { break 1; }
F68::run($l4, $l3, $l11, $l10, 20, 2130320997);
__storeI64($l4 + 56, 0);
$t33 = __loadI32($l4);
$l3 = $t33;
__storeI32($l4 + 56, $l3);
$t34 = __loadI64($l4 + 8);
__storeI64($l4 + 72, $t34);
} while (false);
$l3 = ($l3 + (__mul32((($l11 & 0xFFFFFFFF)), 20))) & 0xFFFFFFFF;
__storeI328($l3 + 18, 128);
__storeI32($l3 + 14, 256);
__storeI3216($l3 + 12, $l7);
__storeI32($l3 + 8, 0);
__storeI64($l3, 32);
__storeI64($l4 + 64, __add64($l11, 1));
$l10 = $l5;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
}
}
