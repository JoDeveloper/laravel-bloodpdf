<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1784 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l6 = ($__bloodpdfEngineG0 - 448) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
do {
$t0 = __loadI64((($l4 + 168) & 0xFFFFFFFF));
$t1 = ($t0 !== 0);
if ($t1) { break 1; }
$t2 = __loadI64($l4 + 240);
$t3 = (((int)(($t2 === 0))) === 0);
if ($t3) { break 1; }
__storeI328($l0, 0);
break 2;
} while (false);
$l7 = ($l0 + 8) & 0xFFFFFFFF;
F1785::run(($l6 + 280) & 0xFFFFFFFF, $l4, $l5);
do {
do {
do {
do {
$t4 = __loadI328U($l6 + 280);
$t5 = $t4;
if ($t5) { break 1; }
break 2;
} while (false);
__copy($__bloodpdfEngineM, ($l6 + 368) & 0xFFFFFFFF, ($l6 + 288) & 0xFFFFFFFF, 80);
$t6 = __loadI328U($l6 + 440);
$t7 = ($t6 !== 1);
if ($t7) { break 3; }
$l8 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$l9 = $l8;
$t8 = ($l9 === 4294967295);
if ($t8) { break 1; }
F1786::run(($l6 + 168) & 0xFFFFFFFF, $l4, $l9, $l5);
do {
$t9 = __loadI328U($l6 + 168);
$t10 = ($t9 === 0);
if ($t10) { break 1; }
F918::run(($l6 + 368) & 0xFFFFFFFF);
$t11 = __loadI64($l6 + 192);
$l2 = $t11;
__storeI64($l6 + 216, $l2);
$t12 = __loadI64($l6 + 184);
$l10 = $t12;
__storeI64($l6 + 208, $l10);
$t13 = __loadI64($l6 + 176);
__storeI64($l6 + 200, $t13);
$l9 = ($l6 + 176) & 0xFFFFFFFF;
do {
do {
$l3 = (int)(($l2 < -6917529027641081856));
$t14 = ((($l3) ? ((__shru64($l2, 56)) & 31) : $l10) !== 19);
if ($t14) { break 1; }
$t15 = __loadI32($l6 + 200);
$t16 = F21::run(($l3) ? (($l6 + 200) & 0xFFFFFFFF) : $t15, 1060322, 19);
$t17 = ($t16 === 0);
if ($t17) { break 2; }
} while (false);
__storeI328($l0, 1);
$t18 = __loadI64($l9);
__storeI64($l7, $t18);
$t19 = __loadI64($l9 + 8);
__storeI64($l7 + 8, $t19);
$t20 = __loadI64($l9 + 16);
__storeI64($l7 + 16, $t20);
break 10;
} while (false);
do {
$t21 = ($l2 < 1);
if ($t21) { break 1; }
F64::run($l9);
} while (false);
__storeI328($l0, 0);
break 9;
} while (false);
$t22 = ($l9 === $l3);
if ($t22) { break 2; }
break 3;
} while (false);
do {
$t23 = __loadI328U($l6 + 441);
$t24 = ($t23 !== 1);
if ($t24) { break 1; }
F1787::run(($l6 + 8) & 0xFFFFFFFF, ($l6 + 368) & 0xFFFFFFFF);
$t25 = __loadI32($l6 + 8);
$l9 = $t25;
$t26 = __loadI32($l6 + 12);
$l3 = $t26;
$t27 = __loadI64($l6 + 16);
$l2 = $t27;
$t28 = __loadI64($l6 + 24);
__storeI64($l0 + 24, $t28);
__storeI64($l0 + 16, $l2);
__storeI32($l0 + 12, $l3);
__storeI32($l0 + 8, $l9);
F918::run(($l6 + 368) & 0xFFFFFFFF);
__storeI328($l0, 1);
break 8;
} while (false);
F918::run(($l6 + 368) & 0xFFFFFFFF);
__storeI328($l0, 0);
break 7;
} while (false);
$t29 = __loadI328U($l4 + 128);
$t30 = ($t29 === 0);
if ($t30) { break 1; }
$t31 = __loadI32($l4 + 136);
$t32 = __loadI64($l4 + 144);
$l10 = $t32;
F1783::run(($l6 + 112) & 0xFFFFFFFF, (($l10 === 0)) ? 1298624 : $t31, $l10, $l5);
$t33 = __loadI328U($l6 + 112);
$t34 = ($t33 === 0);
if ($t34) { break 1; }
F918::run(($l6 + 368) & 0xFFFFFFFF);
$t35 = __loadI64($l6 + 136);
$l2 = $t35;
__storeI64($l6 + 160, $l2);
$t36 = __loadI64($l6 + 128);
$l10 = $t36;
__storeI64($l6 + 152, $l10);
$t37 = __loadI64($l6 + 120);
__storeI64($l6 + 144, $t37);
$l9 = ($l6 + 120) & 0xFFFFFFFF;
$l3 = (int)(($l2 < -6917529027641081856));
$t38 = ((($l3) ? ((__shru64($l2, 56)) & 31) : $l10) !== 19);
if ($t38) { break 4; }
$t39 = __loadI32($l6 + 144);
$t40 = F21::run(($l3) ? (($l6 + 144) & 0xFFFFFFFF) : $t39, 1060322, 19);
$t41 = $t40;
if ($t41) { break 4; }
do {
$t42 = ($l2 < 1);
if ($t42) { break 1; }
F64::run($l9);
} while (false);
__storeI328($l0, 0);
break 6;
} while (false);
$l8 = 4294967295;
$t43 = !__ltu64($l9, $l2);
if ($t43) { continue 1; }
$t44 = __loadI32((($l1 + (__mul32($l9, 28))) & 0xFFFFFFFF));
$l8 = $t44;
continue 1;
}
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = $l3;
$t45 = ($l9 === 4294967295);
if ($t45) { break 2; }
F1786::run(($l6 + 56) & 0xFFFFFFFF, $l4, $l9, $l5);
do {
do {
$t46 = __loadI328U($l6 + 56);
$t47 = $t46;
if ($t47) { break 1; }
$l3 = 4294967295;
$t48 = __ltu64($l9, $l2);
if ($t48) { break 2; }
continue 3;
} while (false);
$t49 = __loadI64($l6 + 80);
$l2 = $t49;
__storeI64($l6 + 104, $l2);
$t50 = __loadI64($l6 + 72);
$l10 = $t50;
__storeI64($l6 + 96, $l10);
$t51 = __loadI64($l6 + 64);
__storeI64($l6 + 88, $t51);
$l9 = ($l6 + 64) & 0xFFFFFFFF;
do {
$l3 = (int)(($l2 < -6917529027641081856));
$t52 = ((($l3) ? ((__shru64($l2, 56)) & 31) : $l10) !== 19);
if ($t52) { break 1; }
$t53 = __loadI32($l6 + 88);
$t54 = F21::run(($l3) ? (($l6 + 88) & 0xFFFFFFFF) : $t53, 1060322, 19);
$t55 = $t54;
if ($t55) { break 1; }
do {
$t56 = ($l2 < 1);
if ($t56) { break 1; }
F64::run($l9);
} while (false);
__storeI328($l0, 0);
break 7;
} while (false);
__storeI328($l0, 1);
$t57 = __loadI64($l9);
__storeI64($l7, $t57);
$t58 = __loadI64($l9 + 8);
__storeI64($l7 + 8, $t58);
$t59 = __loadI64($l9 + 16);
__storeI64($l7 + 16, $t59);
break 6;
} while (false);
$t60 = __loadI32((($l1 + (__mul32($l9, 28))) & 0xFFFFFFFF));
$l3 = $t60;
continue 1;
}
} while (false);
__storeI328($l0, 0);
break 3;
} while (false);
__storeI328($l0, 1);
$t61 = __loadI64($l9);
__storeI64($l7, $t61);
$t62 = __loadI64($l9 + 8);
__storeI64($l7 + 8, $t62);
$t63 = __loadI64($l9 + 16);
__storeI64($l7 + 16, $t63);
break 2;
} while (false);
do {
do {
$t64 = __loadI328U($l4 + 256);
$t65 = $t64;
if ($t65) { break 1; }
F1786::run(($l6 + 224) & 0xFFFFFFFF, $l4, $l3, $l5);
$t66 = __loadI328U($l6 + 224);
$t67 = ($t66 === 0);
if ($t67) { break 1; }
$t68 = __loadI64($l6 + 248);
$l2 = $t68;
__storeI64($l6 + 272, $l2);
$t69 = __loadI64($l6 + 240);
$l10 = $t69;
__storeI64($l6 + 264, $l10);
$t70 = __loadI64($l6 + 232);
__storeI64($l6 + 256, $t70);
$l9 = ($l6 + 232) & 0xFFFFFFFF;
$l3 = (int)(($l2 < -6917529027641081856));
$t71 = ((($l3) ? ((__shru64($l2, 56)) & 31) : $l10) !== 19);
if ($t71) { break 2; }
$t72 = __loadI32($l6 + 256);
$t73 = F21::run(($l3) ? (($l6 + 256) & 0xFFFFFFFF) : $t72, 1060322, 19);
$t74 = $t73;
if ($t74) { break 2; }
$t75 = ($l2 < 1);
if ($t75) { break 1; }
F64::run($l9);
} while (false);
do {
$t76 = __loadI328U($l6 + 441);
$t77 = ($t76 !== 1);
if ($t77) { break 1; }
F1787::run(($l6 + 32) & 0xFFFFFFFF, ($l6 + 368) & 0xFFFFFFFF);
$t78 = __loadI32($l6 + 32);
$l9 = $t78;
$t79 = __loadI32($l6 + 36);
$l3 = $t79;
$t80 = __loadI64($l6 + 40);
$l2 = $t80;
$t81 = __loadI64($l6 + 48);
__storeI64($l0 + 24, $t81);
__storeI64($l0 + 16, $l2);
__storeI32($l0 + 12, $l3);
__storeI32($l0 + 8, $l9);
F918::run(($l6 + 368) & 0xFFFFFFFF);
__storeI328($l0, 1);
break 3;
} while (false);
F918::run(($l6 + 368) & 0xFFFFFFFF);
__storeI328($l0, 0);
break 2;
} while (false);
F918::run(($l6 + 368) & 0xFFFFFFFF);
__storeI328($l0, 1);
$t82 = __loadI64($l9);
__storeI64($l7, $t82);
$t83 = __loadI64($l9 + 8);
__storeI64($l7 + 8, $t83);
$t84 = __loadI64($l9 + 16);
__storeI64($l7 + 16, $t84);
} while (false);
$__bloodpdfEngineG0 = ($l6 + 448) & 0xFFFFFFFF;
}
}
