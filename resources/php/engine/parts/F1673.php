<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1673 {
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
$l3 = ($__bloodpdfEngineG0 - 672) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__fill($__bloodpdfEngineM, ($l3 + 416) & 0xFFFFFFFF, 0, 184);
do {
do {
$t0 = __loadI64($l1 + 8);
$l4 = $t0;
$t1 = (((int)(($l4 === 0))) === 0);
if ($t1) { break 1; }
$t2 = __loadI32($l1);
$t3 = __loadI64($l1 + 8);
$t4 = __loadI64($l1 + 16);
F1680::run($t2, $t3, $t4);
break 2;
} while (false);
$l5 = 0;
F78::run(($l3 + 32) & 0xFFFFFFFF, 0, 0, 0, 8, $l4, 0, 2681115361);
__storeI64($l3 + 632, 0);
__storeI32($l3 + 628, 0);
$t5 = __loadI64($l3 + 48);
__storeI64($l3 + 640, $t5);
$t6 = __loadI64($l3 + 32);
__storeI6432($l3 + 624, $t6);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t7 = ($l4 !== $l5);
if ($t7) { break 1; }
$t8 = __loadI64($l3 + 632);
$l6 = $t8;
$l7 = (__ltu64(1, $l6)) ? $l6 : 1;
$t9 = __loadI32($l1);
$l8 = $t9;
$t10 = __loadI32($l3 + 624);
$l9 = $t10;
$l10 = $l9;
$l5 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t11 = ($l5 === $l4);
if ($t11) { break 1; }
$t12 = ($l5 === $l7);
if ($t12) { break 2; }
$l11 = __add64($l5, 1);
$t13 = __loadI64((($l9 + (((($l5 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l12 = $t13;
$t14 = __loadI32((($l8 + (__mul32((($l12 & 0xFFFFFFFF)), 184))) & 0xFFFFFFFF));
$l13 = $t14;
$l14 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t15 = (((int)(($l5 === 0))) === 0);
if ($t15) { break 1; }
$l5 = 0;
break 6;
} while (false);
$t16 = __loadI64($l14);
$l15 = $t16;
$t17 = __loadI32((($l8 + (__mul32((($l15 & 0xFFFFFFFF)), 184))) & 0xFFFFFFFF));
$t18 = (__s32($t17) <= __s32($l13));
if ($t18) { break 5; }
__storeI64((($l14 + 8) & 0xFFFFFFFF), $l15);
$l5 = __add64($l5, -1);
$l14 = ($l14 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F78::run(($l3 + 8) & 0xFFFFFFFF, 0, 0, 0, 184, $l4, 0, 2681115361);
__storeI64($l3 + 608, 0);
__storeI32($l3 + 604, 0);
$t19 = __loadI64($l3 + 24);
__storeI64($l3 + 616, $t19);
$t20 = __loadI64($l3 + 8);
__storeI6432($l3 + 600, $t20);
$l13 = ((($l3 + 416) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$t21 = __loadI64($l1 + 16);
$l11 = $t21;
$l5 = $l4;
$l14 = $l8;
$l15 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t22 = ($l5 === 0);
if ($t22) { break 2; }
__copy($__bloodpdfEngineM, ($l3 + 416) & 0xFFFFFFFF, $l14, 184);
do {
$t23 = ($l11 !== 0);
if ($t23) { break 1; }
F1684::run(($l3 + 416) & 0xFFFFFFFF);
} while (false);
$t24 = F283::run(($l3 + 600) & 0xFFFFFFFF, 184, 2681115361);
$l10 = $t24;
__copy($__bloodpdfEngineM, ($l10 + 8) & 0xFFFFFFFF, $l13, 176);
__fill($__bloodpdfEngineM, $l13, 0, 176);
__storeI328($l10, 1);
$t25 = __loadI64($l3 + 608);
$l15 = __add64($t25, 1);
__storeI64($l3 + 608, $l15);
$l5 = __add64($l5, -1);
$l14 = ($l14 + 184) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t26 = __loadI64(0 + 1298392);
$l5 = $t26;
$l12 = $l5 & 4294967295;
__storeI64(0 + 1298392, ((($l12 === 4294967295)) ? 4294967295 : (__add64($l12, 1))) | ($l5 & -4294967296));
F1680::run($l8, ($l8) ? ((($l11 === 0)) ? $l4 : 0) : $l4, $l11);
__storeI6432(0 + 1298392, $l5);
$l12 = __add64($l4, -1);
$l14 = ((((((($l4 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + $l9) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
$l9 = ($l3 + 64) & 0xFFFFFFFF;
$t27 = __loadI64($l3 + 616);
$l11 = $t27;
$t28 = __loadI32($l3 + 600);
$l10 = $t28;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t29 = ($l4 === 0);
if ($t29) { break 1; }
$t30 = __ltu64($l12, $l6);
if ($t30) { break 2; }
F48::run(1340557680, 94);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1678::run($l10, $l15, $l11);
$t31 = __loadI64($l3 + 640);
$t32 = ($t31 === 0);
if ($t32) { break 9; }
$t33 = __loadI6432U($l3 + 624);
F85::run($t33);
break 9;
} while (false);
$t34 = __loadI64($l14);
$l5 = $t34;
$t35 = !__ltu64($l5, $l15);
if ($t35) { break 3; }
$l8 = ($l5 & 0xFFFFFFFF);
do {
$t36 = ($l11 !== 0);
if ($t36) { break 1; }
__storeI64($l3 + 664, 0);
__storeI64($l3 + 656, $l15);
__storeI32($l3 + 652, 0);
__storeI32($l3 + 648, $l10);
F1675::run(($l3 + 648) & 0xFFFFFFFF, $l15, $l15, 2681115361);
$t37 = __loadI64($l3 + 664);
$l11 = $t37;
$t38 = __loadI64($l3 + 656);
$l15 = $t38;
$t39 = __loadI32($l3 + 648);
$l10 = $t39;
} while (false);
$l8 = ($l10 + (__mul32($l8, 184))) & 0xFFFFFFFF;
$t40 = __loadI328U($l8);
$l13 = $t40;
__copy($__bloodpdfEngineM, ($l3 + 57) & 0xFFFFFFFF, ($l8 + 1) & 0xFFFFFFFF, 183);
__storeI328($l8, 0);
do {
$t41 = ($l13 === 0);
if ($t41) { break 1; }
__copy($__bloodpdfEngineM, ($l3 + 240) & 0xFFFFFFFF, $l9, 176);
F1677::run($l0, ($l3 + 240) & 0xFFFFFFFF, $l2);
} while (false);
$l4 = __add64($l4, -1);
$l14 = ($l14 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(1340557680, 29);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1340557680, 106);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64((($l9 + (((($l5 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l12);
$l10 = ($l10 + 8) & 0xFFFFFFFF;
$l5 = $l11;
continue 1;
}
} while (false);
$t42 = F74::run(($l3 + 624) & 0xFFFFFFFF, 8, 2681115361);
__storeI64($t42, $l5);
$l5 = __add64($l5, 1);
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l3 + 672) & 0xFFFFFFFF;
}
}
