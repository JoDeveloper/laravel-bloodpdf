<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2355 {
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
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
__storeI64($l4 + 72, 0);
__storeI64($l4 + 64, 0);
__storeI64($l4 + 56, 0);
$l5 = $l3 & 1;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l2 === 0);
if ($t0) { break 2; }
$t1 = __loadI32($l1);
$l6 = $t1;
do {
do {
$t2 = ($l5 === 0);
if ($t2) { break 1; }
$t3 = ($l6 === 65039);
if ($t3) { break 2; }
} while (false);
do {
$t4 = F79::run($l0, $l6);
$l7 = $t4;
$t5 = $l7 & 65535;
if ($t5) { break 1; }
$t6 = __loadI64($l4 + 72);
$t7 = (((int)(($t6 === 0))) === 0);
if ($t7) { break 5; }
break 7;
} while (false);
$t8 = F74::run(($l4 + 56) & 0xFFFFFFFF, 28, 2649095989);
$l3 = $t8;
__storeI64($l3 + 4, 0);
__storeI32($l3, $l6);
__storeI64($l3 + 12, 0);
__storeI32($l3 + 22, 0);
__storeI3216($l3 + 20, $l7);
__storeI3216($l3 + 26, 0);
} while (false);
$l2 = __add64($l2, -1);
$l1 = ($l1 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t9 = __loadI64($l4 + 64);
$t10 = ($t9 !== 1);
if ($t10) { break 1; }
$t11 = __loadI32($l4 + 56);
$l3 = $t11;
$t12 = __loadI3216U($l3 + 20);
$l1 = $t12;
$t13 = __loadI64($l4 + 72);
$t14 = (((int)(($t13 === 0))) === 0);
if ($t14) { break 3; }
break 5;
} while (false);
__storeI32($l4 + 52, 1667460464);
$t15 = __loadI6432U($l0 + 736);
$l8 = $t15;
$t16 = __loadI32($l0 + 40);
$t17 = __loadI64($l0 + 48);
$l9 = $t17;
$l7 = (($l9 === 0)) ? 1298624 : $t16;
$t18 = __loadI6432U($l0 + 728);
$l2 = $t18;
$t19 = __loadI6432U($l0 + 732);
$l10 = __add64($l2, $t19);
F281::run(($l4 + 24) & 0xFFFFFFFF, $l7, $l9, $l2, $l10, 1145457748, ($l4 + 52) & 0xFFFFFFFF, 1);
$t20 = __loadI64($l4 + 32);
$l2 = $t20;
$t21 = __loadI32($l4 + 24);
$l11 = $t21;
$l1 = $l11;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t22 = ($l2 === 0);
if ($t22) { break 2; }
do {
$t23 = __loadI64($l0 + 576);
$t24 = __loadI3216U($l1);
$l3 = $t24;
$t25 = !__ltu64($l3, $t23);
if ($t25) { break 1; }
$t26 = __loadI32($l0 + 568);
$t27 = __loadI32((($t26 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l6 = $t27;
$l5 = $l6 >> (16 & 31);
$t28 = ($l5 >= ($l6 & 65535));
if ($t28) { break 1; }
$t29 = __loadI64($l0 + 552);
$l6 = __mul32($l5, 5);
$t30 = !__ltu64($l6, $t29);
if ($t30) { break 5; }
$t31 = __loadI32($l0 + 544);
$t32 = __loadI328U((($t31 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 3);
$t33 = ((($t32 << (24 & 31)) & 0xFFFFFFFF) !== 67108864);
if ($t33) { break 1; }
$t34 = __loadI64($l4 + 64);
$l12 = $t34;
$l13 = $l12 << (6 & 63);
$l13 = (__ltu64(4096, $l13)) ? $l13 : 4096;
__storeI32($l4 + 20, (__ltu64(2048, $l12)) ? 131072 : ((((__ltu64($l13, 131072)) ? $l13 : 131072) & 0xFFFFFFFF)));
$t35 = __loadI6432U($l0 + 740);
$l12 = ((__ltu64($l12, 512)) ? $l12 : 512) << (3 & 63);
F1873::run($l4, $l0, $l7, $l9, $l10, $l8, __add64($t35, $l8), $l3, 0, 0, 0, (__ltu64(64, $l12)) ? $l12 : 64, ($l4 + 20) & 0xFFFFFFFF, ($l4 + 56) & 0xFFFFFFFF);
$t36 = __loadI64($l4);
$t37 = ($t36 !== 0);
if ($t37) { break 4; }
} while (false);
$l2 = __add64($l2, -1);
$l1 = ($l1 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t38 = __loadI64($l4 + 40);
$t39 = ($t38 === 0);
if ($t39) { break 1; }
F85::run($l11);
} while (false);
$t40 = __loadI64($l4 + 72);
$t41 = ($t40 === 0);
if ($t41) { break 6; }
break 4;
} while (false);
do {
$t42 = __loadI64($l4 + 40);
$t43 = ($t42 === 0);
if ($t43) { break 1; }
F85::run($l11);
} while (false);
$t44 = __loadI64($l4 + 64);
$t45 = ($t44 !== 1);
if ($t45) { break 2; }
$t46 = __loadI32($l4 + 56);
$l3 = $t46;
$t47 = __loadI3216U($l3 + 20);
$l1 = $t47;
$t48 = __loadI3216U($l0 + 772);
$l1 = (($l1 < $t48)) ? $l1 : 0;
$t49 = __loadI64($l4 + 72);
$t50 = (((int)(($t49 === 0))) === 0);
if ($t50) { break 4; }
break 6;
} while (false);
F48::run(1324547994, 110);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t51 = __loadI64($l4 + 72);
$t52 = ($t51 === 0);
if ($t52) { break 3; }
} while (false);
$l1 = 0;
$t53 = __loadI32($l4 + 56);
$l3 = $t53;
} while (false);
F85::run($l3);
break 2;
} while (false);
$l1 = 0;
} while (false);
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
return $l1;
}
}
