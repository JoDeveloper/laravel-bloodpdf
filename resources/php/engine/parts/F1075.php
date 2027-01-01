<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1075 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l11 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
F98::run($l1, 1068439, 2);
do {
do {
do {
do {
do {
do {
do {
$t0 = __loadI32($l10 + 268);
$l12 = $t0;
$t1 = ($l12 === 0);
if ($t1) { break 1; }
F848::run($l1, 1238912, $l12);
$t2 = __loadI64((($l10 + 224) & 0xFFFFFFFF));
$l4 = (int)(($t2 === 0));
break 2;
} while (false);
do {
do {
$t3 = ($l5 !== 0);
if ($t3) { break 1; }
$t4 = __loadI64((($l10 + 200) & 0xFFFFFFFF));
$t5 = ($t4 === 0);
if ($t5) { break 2; }
} while (false);
F98::run($l1, 1068328, 9);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l5 === 0);
if ($t6) { break 2; }
$t7 = ($l3 === 0);
if ($t7) { break 5; }
$t8 = __loadI6432U($l2);
$t9 = __loadI32($l4);
F1772::run($l1, 1244816, $t8, $t9);
$l5 = __add64($l5, -1);
$l3 = __add64($l3, -1);
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l4 = ($l4 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t10 = __loadI64($l10 + 200);
$l3 = $t10;
$l5 = 0;
$l4 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t11 = ($l3 === $l5);
if ($t11) { break 2; }
$t12 = __loadI32($l10 + 192);
$t13 = __loadI32((($t12 + $l4) & 0xFFFFFFFF));
F1772::run($l1, 1246256, $l5, $t13);
$l4 = ($l4 + 4) & 0xFFFFFFFF;
$l5 = __add64($l5, 1);
continue 1;
}
} while (false);
F98::run($l1, 1068089, 3);
} while (false);
$l4 = 1;
} while (false);
do {
$t14 = ($l4 === 0);
if ($t14) { break 1; }
$t15 = ($l9 !== 0);
if ($t15) { break 1; }
$t16 = __loadI64((($l10 + 176) & 0xFFFFFFFF));
$t17 = ($t16 === 0);
if ($t17) { break 6; }
} while (false);
F98::run($l1, 1068338, 12);
$t18 = ($l4 === 0);
if ($t18) { break 3; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t19 = ($l9 === 0);
if ($t19) { break 5; }
$t20 = ($l7 === 0);
if ($t20) { break 3; }
$t21 = __loadI6432U($l6);
$t22 = __loadI32($l8);
F1772::run($l1, 1246616, $t21, $t22);
$l9 = __add64($l9, -1);
$l7 = __add64($l7, -1);
$l6 = ($l6 + 4) & 0xFFFFFFFF;
$l8 = ($l8 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(590451694, 35);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(590451694, 114);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = ($l0 + 104) & 0xFFFFFFFF;
$t23 = __loadI64($l10 + 224);
$l3 = $t23;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t24 = ($l9 === $l3);
if ($t24) { break 2; }
do {
$t25 = __loadI64($l0 + 112);
$l7 = $t25;
$t26 = __loadI32($l10 + 216);
$t27 = __loadI32((($t26 + (((($l9 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l6 = $t27;
$l5 = $l6;
$t28 = __ltu64($l5, $l7);
if ($t28) { break 1; }
F1602::run($l8, __add64((__sub64($l5, $l7)), 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t29 = __loadI64($l0 + 112);
$t30 = __ltu64($l5, $t29);
if ($t30) { break 2; }
$t31 = F74::run($l8, 4, 2396089911);
__storeI32($t31, 0);
continue 1;
}
} while (false);
do {
do {
$t32 = __loadI32($l8);
$l4 = ($l6 << (2 & 31)) & 0xFFFFFFFF;
$t33 = __loadI32((($t32 + $l4) & 0xFFFFFFFF));
$l6 = $t33;
$t34 = $l6;
if ($t34) { break 1; }
$t35 = F100::run($l0);
$l6 = $t35;
$t36 = __loadI64($l0 + 112);
$l7 = $t36;
$t37 = !__ltu64($l5, $l7);
if ($t37) { break 2; }
$t38 = __loadI32($l0 + 104);
$l2 = $t38;
do {
$t39 = __loadI64($l0 + 120);
$t40 = ($t39 !== 0);
if ($t40) { break 1; }
__storeI64($l11 + 24, 0);
__storeI64($l11 + 16, $l7);
__storeI32($l11 + 12, 0);
__storeI32($l11 + 8, $l2);
F528::run(($l11 + 8) & 0xFFFFFFFF, $l7, $l7, 2396089911);
$t41 = __loadI32($l11 + 8);
$l2 = $t41;
$t42 = __loadI64($l11 + 16);
$l7 = $t42;
$t43 = __loadI64($l11 + 24);
__storeI64($l0 + 120, $t43);
__storeI64($l0 + 112, $l7);
__storeI32($l0 + 108, 0);
__storeI32($l0 + 104, $l2);
__storeI32((($l2 + $l4) & 0xFFFFFFFF), $l6);
$t44 = __ltu64($l5, $l7);
if ($t44) { break 2; }
F48::run(1198044955, 54);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32((($l2 + $l4) & 0xFFFFFFFF), $l6);
} while (false);
$l9 = __add64($l9, 1);
F1772::run($l1, 1246616, $l5, $l6);
continue 2;
} while (false);
break;
}
F48::run(1198044955, 46);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t45 = __loadI64($l10 + 176);
$l9 = $t45;
$l5 = 0;
$l0 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t46 = ($l9 === $l5);
if ($t46) { break 2; }
$t47 = __loadI32($l10 + 168);
$t48 = __loadI32((($t47 + $l0) & 0xFFFFFFFF));
F1772::run($l1, 1245752, $l5, $t48);
$l0 = ($l0 + 4) & 0xFFFFFFFF;
$l5 = __add64($l5, 1);
continue 1;
}
} while (false);
F98::run($l1, 1068089, 3);
} while (false);
$t49 = __loadI32($l10 + 96);
$t50 = __loadI64($l10 + 104);
$l5 = $t50;
F1996::run($l1, 1246352, 1245032, (($l5 === 0)) ? 1298368 : $t49, $l5);
$t51 = __loadI32($l10 + 120);
$t52 = __loadI64($l10 + 128);
$l5 = $t52;
F1996::run($l1, 1245224, 1245608, (($l5 === 0)) ? 1298368 : $t51, $l5);
$t53 = __loadI32($l10 + 144);
$t54 = __loadI64($l10 + 152);
$l5 = $t54;
F1996::run($l1, 1245128, 1245392, (($l5 === 0)) ? 1298368 : $t53, $l5);
F98::run($l1, 1068089, 3);
$__bloodpdfEngineG0 = ($l11 + 32) & 0xFFFFFFFF;
}
}
