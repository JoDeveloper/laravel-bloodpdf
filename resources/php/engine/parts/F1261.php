<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1261 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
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
$l19 = 0;
$l3 = ($__bloodpdfEngineG0 - 448) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
do {
$t0 = ($l2 > 127);
if ($t0) { break 1; }
$t1 = __loadI64($l1 + 8);
$l4 = $t1;
$t2 = (((int)(($l4 === 0))) === 0);
if ($t2) { break 2; }
} while (false);
$t3 = __loadI32($l1);
$t4 = __loadI64($l1 + 8);
$t5 = __loadI64($l1 + 16);
F1251::run($t3, $t4, $t5);
break 2;
} while (false);
F138::run(($l3 + 40) & 0xFFFFFFFF, 0, 0, 0, 184, $l4, 0, 1136573449);
$t6 = __loadI64($l1 + 16);
$l5 = $t6;
$l6 = 8;
$t7 = __loadI32($l3 + 40);
$l7 = $t7;
$t8 = __loadI64($l3 + 56);
$l8 = $t8;
$t9 = __loadI32($l1);
$l9 = $t9;
$l1 = $l9;
$l10 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t10 = ($l4 === $l10);
if ($t10) { break 2; }
__copy($__bloodpdfEngineM, ($l3 + 248) & 0xFFFFFFFF, $l1, 176);
do {
$t11 = ($l5 !== 0);
if ($t11) { break 1; }
F1249::run(($l3 + 248) & 0xFFFFFFFF);
} while (false);
do {
$t12 = __ltu64($l10, $l8);
if ($t12) { break 1; }
F68::run(($l3 + 24) & 0xFFFFFFFF, $l7, $l10, $l8, 184, 1136573449);
$t13 = __loadI32($l3 + 24);
$l7 = $t13;
$t14 = __loadI64($l3 + 32);
$l8 = $t14;
} while (false);
$l11 = ($l7 + $l6) & 0xFFFFFFFF;
__storeI328((($l11 + 4294967288) & 0xFFFFFFFF), 1);
__copy($__bloodpdfEngineM, $l11, ($l3 + 248) & 0xFFFFFFFF, 176);
$l10 = __add64($l10, 1);
$l1 = ($l1 + 176) & 0xFFFFFFFF;
$l6 = ($l6 + 184) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t15 = __loadI64(0 + 437080);
$l10 = $t15;
$l12 = $l10 & 4294967295;
__storeI64(0 + 437080, ((($l12 === 4294967295)) ? 4294967295 : (__add64($l12, 1))) | ($l10 & -4294967296));
F1251::run($l9, ($l9) ? ((($l5 === 0)) ? $l4 : 0) : $l4, $l5);
__storeI6432(0 + 437080, $l10);
$l13 = __add64($l4, -1);
$l14 = __mul32((($l4 & 0xFFFFFFFF)), 184);
$l15 = ($l3 + 224) & 0xFFFFFFFF;
$l16 = ($l3 + 200) & 0xFFFFFFFF;
$l17 = ($l3 + 176) & 0xFFFFFFFF;
$l18 = ($l3 + 72) & 0xFFFFFFFF;
$t16 = __loadI64($l0 + 16);
$l19 = $t16;
$t17 = __loadI64($l0 + 8);
$l12 = $t17;
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = __sub64($l13, $l5);
$l6 = ($l14 - (__mul32((($l5 & 0xFFFFFFFF)), 184))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t18 = ($l10 === -1);
if ($t18) { break 1; }
$t19 = __ltu64($l10, $l4);
if ($t19) { break 2; }
F41::run(568286724, 39);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1260::run($l7, $l4, $l8);
break 4;
} while (false);
do {
$t20 = ($l8 !== 0);
if ($t20) { break 1; }
__storeI64($l3 + 424, 0);
__storeI64($l3 + 440, 0);
__storeI64($l3 + 432, $l4);
__storeI32($l3 + 424, $l7);
F1259::run(($l3 + 424) & 0xFFFFFFFF, $l4, $l4, 1136573449);
$t21 = __loadI64($l3 + 440);
$l8 = $t21;
$t22 = __loadI64($l3 + 432);
$l4 = $t22;
$t23 = __loadI32($l3 + 424);
$l7 = $t23;
} while (false);
$l1 = ($l7 + $l6) & 0xFFFFFFFF;
$l11 = ($l1 + 4294967112) & 0xFFFFFFFF;
$t24 = __loadI328U($l11);
$l9 = $t24;
__copy($__bloodpdfEngineM, ($l3 + 65) & 0xFFFFFFFF, ($l1 + 4294967113) & 0xFFFFFFFF, 183);
__storeI328($l11, 0);
$l5 = __add64($l5, 1);
$l10 = __add64($l10, -1);
$l6 = ($l6 + 4294967112) & 0xFFFFFFFF;
$t25 = ($l9 === 0);
if ($t25) { continue 1; }
break;
}
$t26 = __loadI32($l0);
$l6 = $t26;
do {
$t27 = __ltu64($l12, $l19);
if ($t27) { break 1; }
F180::run(($l3 + 8) & 0xFFFFFFFF, $l6, $l12, $l19, 224, 1136573449);
$t28 = __loadI32($l3 + 8);
$l6 = $t28;
$t29 = __loadI64($l3 + 16);
$l19 = $t29;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l19);
__storeI32($l0, $l6);
} while (false);
$l6 = ($l6 + (__mul32((($l12 & 0xFFFFFFFF)), 224))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l6 + 8) & 0xFFFFFFFF, $l18, 104);
$t30 = __loadI64($l17 + 16);
__storeI64($l6 + 136, $t30);
$t31 = __loadI64($l17 + 8);
__storeI64($l6 + 128, $t31);
$t32 = __loadI64($l17);
__storeI64($l6 + 120, $t32);
$t33 = __loadI64($l16);
__storeI64($l6 + 144, $t33);
$t34 = __loadI64($l16 + 8);
__storeI64($l6 + 152, $t34);
$t35 = __loadI64($l16 + 16);
__storeI64($l6 + 160, $t35);
$t36 = __loadI64($l15);
__storeI64($l6 + 168, $t36);
$t37 = __loadI64($l15 + 8);
__storeI64($l6 + 176, $t37);
$t38 = __loadI64($l15 + 16);
__storeI64($l6 + 184, $t38);
__storeI328($l6 + 192, 0);
__storeI32($l6 + 112, $l2);
__storeI328($l6, 0);
$l12 = __add64($l12, 1);
__storeI64($l0 + 8, $l12);
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l3 + 448) & 0xFFFFFFFF;
}
}
