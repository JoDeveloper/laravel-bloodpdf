<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F489 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l8 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$t0 = __loadI64($l2 + 8);
$l9 = $t0;
$t1 = __loadI32($l2);
$l10 = ((((__mul32((($l9 & 0xFFFFFFFF)), 136)) + $t1) & 0xFFFFFFFF) + 4294967248) & 0xFFFFFFFF;
$l11 = $l6 & 255;
$l12 = $l5 & 1;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l9 === 0);
if ($t2) { break 2; }
$t3 = __loadI328U((($l10 + 4294967208) & 0xFFFFFFFF));
$l5 = ($t3) ? (($l10 + 4294967216) & 0xFFFFFFFF) : $l3;
$t4 = __loadI64($l5);
__storeI64($l8 + 208, $t4);
$t5 = __loadI64($l5 + 8);
__storeI64($l8 + 216, $t5);
$t6 = __loadI64($l5 + 16);
__storeI64($l8 + 224, $t6);
$t7 = __loadI64($l5 + 24);
__storeI64($l8 + 232, $t7);
$t8 = __loadI32((($l10 + 32) & 0xFFFFFFFF));
$l5 = $t8;
do {
do {
$t9 = __loadI328U((($l10 + 44) & 0xFFFFFFFF));
$t10 = ($t9 !== 1);
if ($t10) { break 1; }
$t11 = __loadI64($l0 + 1624);
$t12 = !__ltu64($l5, $t11);
if ($t12) { break 5; }
$t13 = __loadI32((($l10 + 36) & 0xFFFFFFFF));
$t14 = __loadI32($l0 + 1616);
$t15 = __loadI32((((($t14 + (__mul32($l5, 28))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
$t16 = __loadI328U((($l10 + 45) & 0xFFFFFFFF));
$t17 = __loadF64($l10);
$t18 = __loadF64((($l10 + 8) & 0xFFFFFFFF));
$t19 = __loadF64((($l10 + 16) & 0xFFFFFFFF));
$t20 = __loadF64((($l10 + 24) & 0xFFFFFFFF));
F1040::run($l8, $l0, $l1, $t13, $t15, ($l10 + 4294967272) & 0xFFFFFFFF, ($l8 + 208) & 0xFFFFFFFF, ($l10 + 4294967248) & 0xFFFFFFFF, $l4, $t16, $t17, $t18, $t19, $t20);
break 2;
} while (false);
$t21 = __loadI32($l7);
$t22 = __loadI64($l7 + 8);
$l13 = $t22;
$t23 = __loadI328U((($l10 + 45) & 0xFFFFFFFF));
$t24 = __loadF64($l10);
$t25 = __loadF64((($l10 + 8) & 0xFFFFFFFF));
$t26 = __loadF64((($l10 + 16) & 0xFFFFFFFF));
$t27 = __loadF64((($l10 + 24) & 0xFFFFFFFF));
F1041::run($l8, $l0, $l1, $l5, ($l8 + 208) & 0xFFFFFFFF, ($l10 + 4294967248) & 0xFFFFFFFF, (($l13 === 0)) ? 1298624 : $t21, $l13, $l4, $t23, $t24, $t25, $t26, $t27);
} while (false);
__copy($__bloodpdfEngineM, ($l8 + 104) & 0xFFFFFFFF, $l8, 104);
do {
$t28 = ($l11 === 0);
if ($t28) { break 1; }
$t29 = __loadI328U($l8 + 207);
__storeI328($l8 + 207, $t29 | $l6);
} while (false);
do {
do {
do {
$t30 = ($l12 === 0);
if ($t30) { break 1; }
$t31 = F1738::run(($l8 + 104) & 0xFFFFFFFF, $l3, $l0, $l1, 0);
$t32 = $t31 & 1;
if ($t32) { break 2; }
} while (false);
F114::run($l7, ($l8 + 104) & 0xFFFFFFFF);
break 2;
} while (false);
$t33 = __loadI32($l8 + 136);
$t34 = __loadI64($l8 + 144);
$t35 = __loadI64($l8 + 152);
F476::run($t33, $t34, $t35);
} while (false);
$l9 = __add64($l9, -1);
$l10 = ($l10 + 4294967160) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t36 = __loadI32($l2);
$t37 = __loadI64($l2 + 8);
$t38 = __loadI64($l2 + 16);
F323::run($t36, $t37, $t38);
$__bloodpdfEngineG0 = ($l8 + 240) & 0xFFFFFFFF;
return;
} while (false);
F48::run(928833748, 28);
throw new \RuntimeException('wasm trap: unreachable');
}
}
