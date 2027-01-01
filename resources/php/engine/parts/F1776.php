<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1776 {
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
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l4 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
__storeI64($l4 + 88, 0);
__storeI64($l4 + 80, 0);
__storeI64($l4 + 72, 0);
do {
do {
$t0 = (((int)(($l2 === 0))) === 0);
if ($t0) { break 1; }
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
F966::run(($l4 + 48) & 0xFFFFFFFF, $l1, $l2, $l3);
__storeI64($l4 + 40, 0);
__storeI64($l4 + 32, 0);
__storeI64($l4 + 24, 0);
$l6 = ($l1 + 4) & 0xFFFFFFFF;
$t1 = __loadI32($l4 + 48);
$l7 = $t1;
$l8 = ($l7 + 1) & 0xFFFFFFFF;
$t2 = __loadI64($l4 + 56);
$l9 = $t2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t3 = !__ltu64($l5, $l2);
if ($t3) { break 1; }
$l10 = __add64($l5, 1);
$l11 = ($l5 & 0xFFFFFFFF);
$l12 = ($l8 + $l11) & 0xFFFFFFFF;
$l3 = ($l11 << (2 & 31)) & 0xFFFFFFFF;
$l13 = ($l6 + $l3) & 0xFFFFFFFF;
$l3 = ($l1 + $l3) & 0xFFFFFFFF;
$l14 = $l5;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l2 === $l14);
if ($t4) { break 2; }
$l15 = __add64($l14, 1);
$t5 = __loadI32($l3);
$t6 = F965::run($t5);
$l16 = $t6 & 255;
$t7 = ($l16 > 16);
if ($t7) { break 3; }
$t8 = ((((1 << ($l16 & 31)) & 0xFFFFFFFF) & 128000) === 0);
if ($t8) { break 3; }
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$l13 = ($l13 + 4) & 0xFFFFFFFF;
$l10 = __add64($l10, 1);
$l3 = ($l3 + 4) & 0xFFFFFFFF;
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$l14 = $l15;
continue 1;
}
} while (false);
$t9 = __loadI64($l4 + 64);
$t10 = (((int)(($t9 === 0))) === 0);
if ($t10) { break 3; }
break 4;
} while (false);
$t11 = !__ltu64($l14, $l9);
if ($t11) { break 5; }
$l14 = (__ltu64($l15, $l2)) ? $l2 : $l15;
$t12 = __loadI328U((($l7 + $l11) & 0xFFFFFFFF));
$l3 = $t12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t13 = __ltu64($l10, $l2);
if ($t13) { break 1; }
$l10 = $l14;
break 9;
} while (false);
$t14 = ($l9 === $l10);
if ($t14) { break 5; }
do {
$t15 = __loadI328U($l12);
$t16 = ($t15 === ($l3 & 255));
if ($t16) { break 1; }
$t17 = __loadI32($l13);
$t18 = F965::run($t17);
$l11 = $t18 & 255;
$t19 = ($l11 > 16);
if ($t19) { break 9; }
$t20 = ((((1 << ($l11 & 31)) & 0xFFFFFFFF) & 128000) === 0);
if ($t20) { break 9; }
} while (false);
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$l13 = ($l13 + 4) & 0xFFFFFFFF;
$l10 = __add64($l10, 1);
continue 1;
}
} while (false);
$t21 = __loadI64($l4 + 64);
$t22 = ($t21 === 0);
if ($t22) { break 2; }
} while (false);
F85::run($l7);
} while (false);
$l6 = 0;
$t23 = __loadI64($l4 + 32);
$l17 = $t23;
$l14 = $l17;
$t24 = __loadI32($l4 + 24);
$l8 = $t24;
$l3 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t25 = ($l14 !== 0);
if ($t25) { break 1; }
$t26 = __loadI32($l4 + 72);
$l7 = $t26;
$l18 = ($l7 + 4294967272) & 0xFFFFFFFF;
$l19 = ($l8 + 4294967295) & 0xFFFFFFFF;
$t27 = __loadI64($l4 + 80);
$l20 = $t27;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = $l6 & 255;
$t28 = ($l1 === 0);
if ($t28) { break 6; }
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = (__ltu64($l17, $l14)) ? $l14 : $l17;
$l10 = (__ltu64($l20, $l14)) ? $l14 : $l20;
$l3 = ($l14 & 0xFFFFFFFF);
$l13 = ($l8 + $l3) & 0xFFFFFFFF;
$l3 = ($l7 + (__mul32($l3, 24))) & 0xFFFFFFFF;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t29 = ($l10 === $l14);
if ($t29) { break 2; }
$t30 = ($l15 === $l14);
if ($t30) { break 3; }
do {
$t31 = __loadI328U($l13);
$t32 = ($t31 >= $l1);
if ($t32) { break 1; }
$l3 = ($l3 + 24) & 0xFFFFFFFF;
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l14 = __add64($l14, 1);
continue 2;
} while (false);
break;
}
$l12 = $l13;
$l9 = $l14;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t33 = ($l20 !== $l9);
if ($t33) { break 1; }
$l9 = $l20;
break 6;
} while (false);
$t34 = ($l17 === $l9);
if ($t34) { break 4; }
$t35 = __loadI328U($l12);
$t36 = ($t35 < $l1);
if ($t36) { break 5; }
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$l9 = __add64($l9, 1);
continue 1;
}
} while (false);
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
continue 5;
} while (false);
F48::run(1775914420, 147);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1775914420, 170);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$l10 = __add64($l9, -1);
$t37 = __ltu64($l9, $l10);
if ($t37) { break 1; }
$l12 = ($l9 & 0xFFFFFFFF);
$l11 = ($l19 + $l12) & 0xFFFFFFFF;
$l12 = ($l18 + (__mul32($l12, 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t38 = __ltu64($l14, $l10);
if ($t38) { break 1; }
$l14 = $l9;
continue 4;
} while (false);
$t39 = __loadI64($l3);
$l15 = $t39;
$t40 = __loadI64($l12 + 16);
$l21 = $t40;
$t41 = __loadI64($l12 + 8);
$l5 = $t41;
$t42 = __loadI64($l12);
__storeI64($l3, $t42);
$t43 = __loadI64($l3 + 8);
$l2 = $t43;
__storeI64($l3 + 8, $l5);
$t44 = __loadI64($l3 + 16);
$l5 = $t44;
__storeI64($l3 + 16, $l21);
__storeI64($l12, $l15);
__storeI64($l12 + 8, $l2);
__storeI64($l12 + 16, $l5);
$t45 = __loadI328U($l13);
$l16 = $t45;
$t46 = __loadI328U($l11);
__storeI328($l13, $t46);
__storeI328($l11, $l16);
__storeI64($l4 + 16, $l5);
__storeI64($l4 + 8, $l2);
__storeI64($l4, $l15);
$l3 = ($l3 + 24) & 0xFFFFFFFF;
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l12 = ($l12 + 4294967272) & 0xFFFFFFFF;
$l11 = ($l11 + 4294967295) & 0xFFFFFFFF;
$l10 = __add64($l10, -1);
$l14 = __add64($l14, 1);
continue 1;
}
} while (false);
break;
}
break;
}
F45::run(1775914420, 186);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t47 = __loadI328U($l3);
$l12 = $t47;
$l13 = $l6 & 255;
$l6 = (($l12 > $l13)) ? $l12 : $l13;
$l14 = __add64($l14, -1);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(1775914420, 74);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1775914420, 58);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t48 = __loadI64($l4 + 40);
$t49 = ($t48 === 0);
if ($t49) { break 1; }
F85::run($l8);
} while (false);
$t50 = __loadI64($l4 + 88);
__storeI64($l0 + 16, $t50);
$t51 = __loadI64($l4 + 80);
__storeI64($l0 + 8, $t51);
$t52 = __loadI64($l4 + 72);
__storeI64($l0, $t52);
break 3;
} while (false);
$t53 = F74::run(($l4 + 72) & 0xFFFFFFFF, 24, 3551828841);
$l12 = $t53;
__storeI328($l12 + 16, $l3 & 1);
__storeI64($l12 + 8, $l10);
__storeI64($l12, $l5);
$t54 = F74::run(($l4 + 24) & 0xFFFFFFFF, 1, 3551828841);
__storeI328($t54, $l3);
$l5 = $l10;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l4 + 96) & 0xFFFFFFFF;
}
}
