<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1276 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l5 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F1297::run(($l5 + 142) & 0xFFFFFFFF, $l2);
do {
do {
do {
do {
$t0 = $l4 & 1;
if ($t0) { break 1; }
$t1 = (($l3 & 1) === 0);
if ($t1) { break 1; }
$t2 = __loadI328U($l1 + 785);
$t3 = $t2 & 1;
if ($t3) { break 1; }
$t4 = __loadI64($l2 + 16);
$l6 = $t4;
$t5 = __loadI64($l2 + 8);
$l7 = (($l6 < -6917529027641081856)) ? ((__shru64($l6, 56)) & 31) : $t5;
$t6 = ($l7 === 0);
if ($t6) { break 1; }
$t7 = __loadI328U($l5 + 142);
$t8 = $t7 & 1;
if ($t8) { break 2; }
} while (false);
F1500::run(($l5 + 112) & 0xFFFFFFFF, $l1, $l2, $l3, 1, $l4);
$l6 = -1;
$t9 = __loadI64($l5 + 120);
$l7 = $t9;
$t10 = __loadI32($l5 + 112);
$l8 = $t10;
$l4 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = __add64($l6, 1);
$t11 = ($l7 === $l6);
if ($t11) { break 3; }
$t12 = __loadI32($l4);
$l3 = $t12;
$l4 = ($l4 + 28) & 0xFFFFFFFF;
$t13 = ($l3 !== 3221225471);
if ($t13) { continue 1; }
break;
}
$l6 = 0;
$l4 = 0;
$l9 = 0;
do {
$t14 = __loadI64($l2 + 16);
$l10 = $t14;
$t15 = __loadI64($l2 + 8);
$l10 = (($l10 < -6917529027641081856)) ? ((__shru64($l10, 56)) & 31) : $t15;
$t16 = ($l10 === 0);
if ($t16) { break 1; }
F78::run(($l5 + 24) & 0xFFFFFFFF, 0, 0, 0, 4, $l10, 0, 1088746255);
$t17 = __loadI32($l5 + 24);
$l4 = $t17;
$t18 = __loadI64($l5 + 40);
$l9 = $t18;
} while (false);
__storeI64($l5 + 200, $l9);
__storeI64($l5 + 192, 0);
__storeI32($l5 + 188, 0);
__storeI32($l5 + 184, $l4);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t19 = __ltu64($l6, $l10);
if ($t19) { break 1; }
$l6 = 0;
$t20 = __loadI32($l5 + 184);
$l11 = $t20;
$t21 = __loadI64($l5 + 192);
$l9 = $t21;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t22 = ($l6 !== $l7);
if ($t22) { break 1; }
$t23 = __loadI64($l5 + 200);
$t24 = ($t23 === 0);
if ($t24) { break 6; }
F85::run($l11);
break 6;
} while (false);
$l4 = ($l6 & 0xFFFFFFFF);
$l12 = __add64($l6, 1);
$l6 = $l12;
$l13 = ($l8 + (__mul32($l4, 28))) & 0xFFFFFFFF;
$t25 = __loadI32($l13);
$t26 = ($t25 !== 3221225471);
if ($t26) { continue 1; }
$l6 = 0;
__storeI64($l5 + 160, 0);
__storeI64($l5 + 152, 0);
__storeI64($l5 + 144, 0);
$t27 = __loadI32($l13 + 16);
$l4 = $t27;
$l3 = ($l11 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t28 = __loadI32($l13 + 12);
$l2 = $t28;
$l10 = $l4;
$l4 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t29 = ($l6 === 32);
if ($t29) { break 2; }
do {
$t30 = ((($l2 >> ($l4 & 31)) & 1) === 0);
if ($t30) { break 1; }
$t31 = !__ltu64((__add64($l10, $l6)), $l9);
if ($t31) { break 1; }
$t32 = __loadI32($l3);
$l14 = $t32;
$t33 = F74::run(($l5 + 144) & 0xFFFFFFFF, 4, 1088746255);
__storeI32($t33, $l14);
} while (false);
$l6 = __add64($l6, 1);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l3 = ($l3 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t34 = __loadI32($l5 + 144);
$l2 = $t34;
$t35 = __loadI64($l5 + 152);
F978::run($l5, $l2, $t35);
$t36 = __loadI64($l5 + 16);
$l6 = $t36;
$t37 = __loadI64($l5 + 8);
$l10 = $t37;
$t38 = __loadI32($l5 + 4);
$l4 = $t38;
$t39 = __loadI32($l5);
$l3 = $t39;
do {
$t40 = __loadI64($l5 + 160);
$t41 = ($t40 === 0);
if ($t41) { break 1; }
F85::run($l2);
} while (false);
$t42 = F122::run($l1, $l3, $l4, $l10, $l6);
__storeI32($l13, $t42 | 1073741824);
$l6 = $l12;
continue 1;
}
} while (false);
F120::run(($l5 + 168) & 0xFFFFFFFF, $l2, $l6);
$t43 = __loadI64($l5 + 176);
$l6 = $t43;
$t44 = __loadI32($l5 + 168);
$l4 = $t44;
$t45 = ($l4 === 173);
if ($t45) { continue 1; }
$t46 = F74::run(($l5 + 184) & 0xFFFFFFFF, 4, 1088746255);
__storeI32($t46, $l4);
continue 1;
}
} while (false);
$t47 = __loadI328U($l5 + 143);
$l4 = $t47;
F78::run(($l5 + 48) & 0xFFFFFFFF, 0, 0, 0, 28, $l7, 0, 2130320997);
__storeI64($l5 + 96, 0);
__storeI32($l5 + 92, 0);
$t48 = __loadI64($l5 + 64);
__storeI64($l5 + 104, $t48);
$t49 = __loadI64($l5 + 48);
__storeI6432($l5 + 88, $t49);
do {
$t50 = $l4 & 1;
if ($t50) { break 1; }
F1888::run($l1, $l2, 0, $l7, ($l5 + 88) & 0xFFFFFFFF);
$l4 = ($l5 + 88) & 0xFFFFFFFF;
break 3;
} while (false);
$t51 = F79::run($l1, 32);
$l13 = $t51;
$t52 = __loadI32($l2);
$l14 = (($l6 < -6917529027641081856)) ? $l2 : $t52;
$l8 = ($l14 + 4294967295) & 0xFFFFFFFF;
$l9 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t53 = (((int)(($l9 === 0))) === 0);
if ($t53) { break 1; }
$l4 = ($l5 + 88) & 0xFFFFFFFF;
break 4;
} while (false);
do {
do {
$l6 = __add64($l9, -1);
$t54 = !__ltu64($l6, $l7);
if ($t54) { break 1; }
$t55 = __loadI328U((($l14 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t56 = ($t55 === 32);
if ($t56) { break 2; }
$l4 = ($l8 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l6 = $l9;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l10 = $l6;
$t57 = (((int)(($l10 === 0))) === 0);
if ($t57) { break 1; }
$l6 = 0;
break 3;
} while (false);
$l6 = __add64($l10, -1);
$t58 = __loadI328U($l4);
$l3 = $t58;
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
$t59 = ($l3 !== 32);
if ($t59) { continue 1; }
break;
}
F120::run(($l5 + 72) & 0xFFFFFFFF, $l2, $l10);
$t60 = __loadI32($l5 + 72);
$t61 = F965::run($t60);
$l6 = ((($t61 & 255) === 9)) ? $l6 : $l10;
} while (false);
F1888::run($l1, $l2, $l6, $l9, ($l5 + 88) & 0xFFFFFFFF);
$l9 = $l6;
continue 3;
} while (false);
F48::run(1065160498, 82);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t62 = F74::run(($l5 + 88) & 0xFFFFFFFF, 28, 2130320997);
$l4 = $t62;
__storeI64($l4 + 4, 0);
__storeI32($l4, 32);
__storeI64($l4 + 12, 0);
__storeI3216($l4 + 26, 32768);
__storeI32($l4 + 22, 256);
__storeI3216($l4 + 20, $l13);
$l9 = $l6;
continue 1;
}
} while (false);
$l4 = ($l5 + 112) & 0xFFFFFFFF;
} while (false);
$t63 = __loadI64($l4 + 16);
__storeI64($l0 + 16, $t63);
$t64 = __loadI64($l4 + 8);
__storeI64($l0 + 8, $t64);
$t65 = __loadI64($l4);
__storeI64($l0, $t65);
$__bloodpdfEngineG0 = ($l5 + 208) & 0xFFFFFFFF;
}
}
