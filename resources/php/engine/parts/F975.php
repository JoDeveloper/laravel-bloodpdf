<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F975 {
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
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l8 = ($__bloodpdfEngineG0 - 256) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$t0 = __loadI64($l2 + 8);
$l9 = $t0;
$t1 = __loadI32($l2);
$l10 = ((((__mul32((($l9 & 0xFFFFFFFF)), 136)) + $t1) & 0xFFFFFFFF) + 4294967160) & 0xFFFFFFFF;
$t2 = __loadI32($l7);
$l11 = $t2;
$t3 = __loadI64($l7 + 16);
$l12 = $t3;
$t4 = __loadI64($l7 + 8);
$l13 = $t4;
$l14 = $l6 & 255;
$l15 = $l5 & 1;
$l16 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l17 = (($l13 === 0)) ? 437376 : $l11;
$l5 = ($l10 + (__mul32((($l16 & 0xFFFFFFFF)), 4294967160))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l9 === $l16);
if ($t5) { break 2; }
$t6 = __loadI328U($l5);
$l18 = ($t6) ? (($l5 + 8) & 0xFFFFFFFF) : $l3;
$t7 = __loadF64($l18 + 24);
__storeF64($l8 + 248, $t7);
$t8 = __loadF64($l18 + 16);
__storeF64($l8 + 240, $t8);
$t9 = __loadF64($l18 + 8);
__storeF64($l8 + 232, $t9);
$t10 = __loadF64($l18);
__storeF64($l8 + 224, $t10);
$t11 = __loadI32((($l5 + 120) & 0xFFFFFFFF));
$l18 = $t11;
do {
do {
$t12 = __loadI328U((($l5 + 132) & 0xFFFFFFFF));
$t13 = ($t12 !== 1);
if ($t13) { break 1; }
$t14 = __loadI64($l0 + 1512);
$t15 = !__ltu64($l18, $t14);
if ($t15) { break 6; }
$t16 = __loadI32((($l5 + 124) & 0xFFFFFFFF));
$t17 = __loadI32($l0 + 1504);
$t18 = __loadI32((($t17 + (__mul32($l18, 28))) & 0xFFFFFFFF) + 20);
$t19 = __loadI328U((($l5 + 133) & 0xFFFFFFFF));
$t20 = __loadF64((($l5 + 88) & 0xFFFFFFFF));
$t21 = __loadF64((($l5 + 96) & 0xFFFFFFFF));
$t22 = __loadF64((($l5 + 104) & 0xFFFFFFFF));
$t23 = __loadF64((($l5 + 112) & 0xFFFFFFFF));
F1097::run(($l8 + 16) & 0xFFFFFFFF, $l0, $l1, $t16, $t18, ($l5 + 64) & 0xFFFFFFFF, ($l8 + 224) & 0xFFFFFFFF, ($l5 + 40) & 0xFFFFFFFF, $l4, $t19, $t20, $t21, $t22, $t23);
break 2;
} while (false);
$t24 = __loadI328U((($l5 + 133) & 0xFFFFFFFF));
$t25 = __loadF64((($l5 + 88) & 0xFFFFFFFF));
$t26 = __loadF64((($l5 + 96) & 0xFFFFFFFF));
$t27 = __loadF64((($l5 + 104) & 0xFFFFFFFF));
$t28 = __loadF64((($l5 + 112) & 0xFFFFFFFF));
F976::run(($l8 + 16) & 0xFFFFFFFF, $l0, $l1, $l18, ($l8 + 224) & 0xFFFFFFFF, ($l5 + 40) & 0xFFFFFFFF, $l17, $l13, $l4, $t24, $t25, $t26, $t27, $t28);
} while (false);
__copy($__bloodpdfEngineM, ($l8 + 120) & 0xFFFFFFFF, ($l8 + 16) & 0xFFFFFFFF, 104);
do {
$t29 = ($l14 === 0);
if ($t29) { break 1; }
$t30 = __loadI328U($l8 + 223);
__storeI328($l8 + 223, $t30 | $l6);
} while (false);
do {
do {
$t31 = ($l15 === 0);
if ($t31) { break 1; }
$t32 = F1098::run(($l8 + 120) & 0xFFFFFFFF, $l3, $l0, $l1, 0);
$t33 = $t32 & 1;
if ($t33) { break 2; }
} while (false);
$l16 = __add64($l16, 1);
do {
$t34 = __ltu64($l13, $l12);
if ($t34) { break 1; }
F68::run($l8, $l11, $l13, $l12, 104, 1857667497);
$t35 = __loadI32($l8);
$l11 = $t35;
$t36 = __loadI64($l8 + 8);
$l12 = $t36;
__storeI64($l7, 0);
__storeI64($l7 + 16, $l12);
__storeI32($l7, $l11);
} while (false);
__copy($__bloodpdfEngineM, ($l11 + (__mul32((($l13 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l8 + 120) & 0xFFFFFFFF, 104);
$l13 = __add64($l13, 1);
__storeI64($l7 + 8, $l13);
continue 4;
} while (false);
$t37 = __loadI32($l8 + 152);
$t38 = __loadI64($l8 + 160);
$t39 = __loadI64($l8 + 168);
F141::run($t37, $t38, $t39);
$l16 = __add64($l16, 1);
$l5 = ($l5 + 4294967160) & 0xFFFFFFFF;
continue 1;
}
} while (false);
break;
}
$t40 = __loadI32($l2);
$t41 = __loadI64($l2 + 8);
$t42 = __loadI64($l2 + 16);
F446::run($t40, $t41, $t42);
$__bloodpdfEngineG0 = ($l8 + 256) & 0xFFFFFFFF;
return;
} while (false);
F41::run(928833748, 28);
throw new \RuntimeException('wasm trap: unreachable');
}
}
