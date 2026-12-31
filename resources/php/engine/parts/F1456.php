<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1456 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l4 = ($__bloodpdfEngineG0 - 416) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
$t0 = __loadI64($l0 + 8);
$l5 = $t0;
$t1 = ($l5 === 0);
if ($t1) { break 1; }
$t2 = __loadI32($l0);
$l6 = $t2;
$l7 = ($l6 + 304) & 0xFFFFFFFF;
$l8 = 1.0E+18;
$l9 = -1.0E+18;
$l10 = $l5;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l10 === 0);
if ($t3) { break 2; }
$t4 = __loadF64((($l7 + 4294967288) & 0xFFFFFFFF));
$l11 = $t4;
$l8 = (($l11 < $l8)) ? $l11 : $l8;
$t5 = __loadF64($l7);
$l11 = $l11 + $t5;
$l9 = (($l11 > $l9)) ? $l11 : $l9;
$l10 = __add64($l10, -1);
$l7 = ($l7 + 320) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l4 + 88, 0);
__storeI64($l4 + 80, 12);
__storeI32($l4 + 76, 0);
__storeI32($l4 + 72, 297880);
$l11 = 0.0;
do {
do {
do {
$t6 = F58::run(($l4 + 72) & 0xFFFFFFFF, $l1);
$t7 = $t6;
if ($t7 === 0) { break 1; } elseif ($t7 === 1) { break 2; } else { break 3; }
} while (false);
$l11 = $l2 + (($l9 + $l8) * (-0.5));
break 2;
} while (false);
$l11 = $l2 - $l9;
} while (false);
$t8 = __loadI64($l3 + 16);
$l12 = $t8;
$t9 = __loadI64($l3 + 8);
$l10 = $t9;
$l13 = ((($l4 + 96) & 0xFFFFFFFF) + 240) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t10 = ($l5 === 0);
if ($t10) { break 2; }
__copy($__bloodpdfEngineM, ($l4 + 96) & 0xFFFFFFFF, $l6, 320);
F1474::run(($l4 + 96) & 0xFFFFFFFF);
$t11 = __loadF64($l4 + 240);
$t12 = __loadF64($l4 + 384);
__storeF64($l4 + 240, $t11 + ($l11 * $t12));
$t13 = __loadI32($l3);
$l7 = $t13;
do {
$t14 = __loadI328U($l4 + 408);
$l1 = $t14;
$t15 = $l1;
if ($t15) { break 1; }
do {
$t16 = __ltu64($l10, $l12);
if ($t16) { break 1; }
F68::run(($l4 + 56) & 0xFFFFFFFF, $l7, $l10, $l12, 584, 3296430151);
$t17 = __loadI32($l4 + 56);
$l7 = $t17;
$t18 = __loadI64($l4 + 64);
$l12 = $t18;
__storeI64($l3, 0);
__storeI64($l3 + 16, $l12);
__storeI32($l3, $l7);
} while (false);
$l14 = __add64($l10, 1);
__storeI64($l3 + 8, $l14);
__storeI328((($l7 + (__mul32((($l10 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF), 2);
do {
$t19 = __ltu64($l14, $l12);
if ($t19) { break 1; }
F68::run(($l4 + 40) & 0xFFFFFFFF, $l7, $l14, $l12, 584, 3296430151);
$t20 = __loadI32($l4 + 40);
$l7 = $t20;
$t21 = __loadI64($l4 + 48);
$l12 = $t21;
__storeI64($l3, 0);
__storeI64($l3 + 16, $l12);
__storeI32($l3, $l7);
} while (false);
$l7 = ($l7 + (__mul32((($l14 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l7 + 8) & 0xFFFFFFFF, $l13, 48);
__storeI328($l7, 11);
$l10 = __add64($l10, 2);
$t22 = __loadI32($l3);
$l7 = $t22;
} while (false);
do {
$t23 = __ltu64($l10, $l12);
if ($t23) { break 1; }
F68::run(($l4 + 24) & 0xFFFFFFFF, $l7, $l10, $l12, 584, 3296430151);
$t24 = __loadI32($l4 + 24);
$l7 = $t24;
$t25 = __loadI64($l4 + 32);
$l12 = $t25;
__storeI64($l3, 0);
__storeI64($l3 + 16, $l12);
__storeI32($l3, $l7);
} while (false);
$l7 = ($l7 + (__mul32((($l10 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l7 + 8) & 0xFFFFFFFF, ($l4 + 96) & 0xFFFFFFFF, 240);
__fill($__bloodpdfEngineM, ($l4 + 96) & 0xFFFFFFFF, 0, 240);
__storeI328($l7, 23);
$l14 = __add64($l10, 1);
__storeI64($l3 + 8, $l14);
do {
do {
$t26 = ($l1 === 0);
if ($t26) { break 1; }
$l10 = $l14;
break 2;
} while (false);
$t27 = __loadI32($l3);
$l7 = $t27;
do {
$t28 = __ltu64($l14, $l12);
if ($t28) { break 1; }
F68::run(($l4 + 8) & 0xFFFFFFFF, $l7, $l14, $l12, 584, 3296430151);
$t29 = __loadI32($l4 + 8);
$l7 = $t29;
$t30 = __loadI64($l4 + 16);
$l12 = $t30;
__storeI64($l3, 0);
__storeI64($l3 + 16, $l12);
__storeI32($l3, $l7);
} while (false);
$l10 = __add64($l10, 2);
__storeI64($l3 + 8, $l10);
__storeI328((($l7 + (__mul32((($l14 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF), 3);
} while (false);
$l5 = __add64($l5, -1);
$l6 = ($l6 + 320) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t31 = __loadI32($l0);
$l3 = $t31;
$t32 = ($l3 === 0);
if ($t32) { break 1; }
$t33 = __loadI64($l0 + 8);
$l10 = $t33;
$t34 = ($l10 === 0);
if ($t34) { break 1; }
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t35 = ($l10 === 0);
if ($t35) { break 2; }
$l10 = __add64($l10, -1);
F1475::run($l3);
$l3 = ($l3 + 320) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l0 + 8, 0);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 416) & 0xFFFFFFFF;
}
}
