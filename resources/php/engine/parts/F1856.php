<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1856 {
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
$l13 = 0;
$l4 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
__storeI64($l4 + 72, 0);
$l5 = $l3 & 1;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l3 = ($l1 + (((($l9 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l2 === $l9);
if ($t0) { break 2; }
$l9 = __add64($l9, 1);
$t1 = __loadI32($l3);
$l10 = $t1;
do {
$t2 = ($l5 === 0);
if ($t2) { break 1; }
$l3 = ($l3 + 4) & 0xFFFFFFFF;
$t3 = ($l10 === 65039);
if ($t3) { continue 2; }
} while (false);
break;
}
do {
$t4 = F183::run($l0, $l10);
$l11 = $t4;
$t5 = $l11 & 65535;
if ($t5) { break 1; }
$l3 = 0;
$t6 = ($l7 === 0);
if ($t6) { break 5; }
break 4;
} while (false);
do {
$t7 = __ltu64($l8, $l7);
if ($t7) { break 1; }
F68::run(($l4 + 16) & 0xFFFFFFFF, $l6, $l8, $l7, 20, 2649095989);
__storeI64($l4 + 72, 0);
$t8 = __loadI32($l4 + 16);
$l6 = $t8;
__storeI32($l4 + 72, $l6);
$t9 = __loadI64($l4 + 24);
$l7 = $t9;
} while (false);
$l3 = ($l6 + (__mul32((($l8 & 0xFFFFFFFF)), 20))) & 0xFFFFFFFF;
__storeI32($l3 + 14, 0);
__storeI3216($l3 + 12, $l11);
__storeI64($l3 + 4, 0);
__storeI32($l3, $l10);
__storeI328($l3 + 18, 0);
$l8 = __add64($l8, 1);
continue 2;
} while (false);
break;
}
__storeI64($l4 + 88, $l7);
__storeI64($l4 + 80, $l8);
do {
$t10 = ($l8 !== 1);
if ($t10) { break 1; }
$t11 = __loadI3216U($l6 + 12);
$l3 = $t11;
$t12 = (((int)(($l7 === 0))) === 0);
if ($t12) { break 2; }
break 3;
} while (false);
__storeI32($l4 + 68, 1667460464);
$t13 = __loadI6432U($l0 + 664);
$l8 = $t13;
$t14 = __loadI32($l0 + 40);
$t15 = __loadI64($l0 + 48);
$l12 = $t15;
$l1 = (($l12 === 0)) ? 437376 : $t14;
$t16 = __loadI6432U($l0 + 656);
$l9 = $t16;
$t17 = __loadI6432U($l0 + 660);
$l13 = __add64($l9, $t17);
F740::run(($l4 + 40) & 0xFFFFFFFF, $l1, $l12, $l9, $l13, 1145457748, ($l4 + 68) & 0xFFFFFFFF, 1);
$t18 = __loadI64($l4 + 48);
$l9 = $t18;
$t19 = __loadI32($l4 + 40);
$l11 = $t19;
$l3 = $l11;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t20 = ($l9 === 0);
if ($t20) { break 2; }
do {
$t21 = __loadI64($l0 + 504);
$t22 = __loadI3216U($l3);
$l10 = $t22;
$t23 = !__ltu64($l10, $t21);
if ($t23) { break 1; }
$t24 = __loadI32($l0 + 496);
$t25 = __loadI32((($t24 + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l5 = $t25;
$l6 = $l5 >> (16 & 31);
$t26 = ($l6 >= ($l5 & 65535));
if ($t26) { break 1; }
$t27 = __loadI64($l0 + 480);
$l5 = __mul32($l6, 5);
$t28 = !__ltu64($l5, $t27);
if ($t28) { break 6; }
$t29 = __loadI32($l0 + 472);
$t30 = __loadI328U((($t29 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 3);
$t31 = ((($t30 << (24 & 31)) & 0xFFFFFFFF) !== 67108864);
if ($t31) { break 1; }
$t32 = __loadI64($l4 + 80);
$l2 = $t32;
$l7 = $l2 << (6 & 63);
$l7 = (__ltu64(4096, $l7)) ? $l7 : 4096;
__storeI32($l4 + 36, (__ltu64(2048, $l2)) ? 131072 : ((((__ltu64($l7, 131072)) ? $l7 : 131072) & 0xFFFFFFFF)));
$t33 = __loadI6432U($l0 + 668);
$l2 = ((__ltu64($l2, 512)) ? $l2 : 512) << (3 & 63);
F1423::run($l4, $l0, $l1, $l12, $l13, $l8, __add64($t33, $l8), $l10, 0, 0, 0, (__ltu64(64, $l2)) ? $l2 : 64, ($l4 + 36) & 0xFFFFFFFF, ($l4 + 72) & 0xFFFFFFFF);
$t34 = __loadI64($l4);
$t35 = ($t34 !== 0);
if ($t35) { break 4; }
} while (false);
$l9 = __add64($l9, -1);
$l3 = ($l3 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t36 = __loadI64($l4 + 56);
$t37 = ($t36 === 0);
if ($t37) { break 1; }
F70::run($l11);
} while (false);
$t38 = __loadI64($l4 + 88);
$t39 = (((int)(($t38 === 0))) === 0);
if ($t39) { break 2; }
break 4;
} while (false);
do {
$t40 = __loadI64($l4 + 56);
$t41 = ($t40 === 0);
if ($t41) { break 1; }
F70::run($l11);
} while (false);
do {
$t42 = __loadI64($l4 + 80);
$t43 = ($t42 !== 1);
if ($t43) { break 1; }
$t44 = __loadI32($l4 + 72);
$l6 = $t44;
$t45 = __loadI3216U($l6 + 12);
$l3 = $t45;
$t46 = __loadI3216U($l0 + 696);
$l3 = (($l3 < $t46)) ? $l3 : 0;
$t47 = __loadI64($l4 + 88);
$t48 = (((int)(($t47 === 0))) === 0);
if ($t48) { break 5; }
break 6;
} while (false);
$t49 = __loadI64($l4 + 88);
$t50 = ($t49 === 0);
if ($t50) { break 3; }
} while (false);
$l3 = 0;
$t51 = __loadI32($l4 + 72);
$l6 = $t51;
break 3;
} while (false);
F41::run(1324547994, 110);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = 0;
break 2;
} while (false);
F70::run($l6);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 96) & 0xFFFFFFFF;
return $l3;
}
}
