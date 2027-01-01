<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1791 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l7 = ($__bloodpdfEngineG0 - 304) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
__storeI64($l7 + 56, 0);
__storeI64($l7 + 48, 0);
__storeI64($l7 + 40, 0);
__storeI64($l7 + 32, 0);
F65::run(($l7 + 8) & 0xFFFFFFFF, $l6);
$t0 = __loadI64($l7 + 24);
$l8 = $t0;
__storeI64($l7 + 296, $l8);
$t1 = __loadI64($l7 + 16);
$l9 = $t1;
__storeI64($l7 + 288, $l9);
$t2 = __loadI64($l7 + 8);
__storeI64($l7 + 280, $t2);
do {
do {
do {
do {
$t3 = __ltu64((__add64(((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $l9), -8)), -3);
if ($t3) { break 1; }
$l10 = 1;
$t4 = F302::run(($l7 + 280) & 0xFFFFFFFF, 1240192);
$l11 = $t4;
$t5 = F302::run(($l7 + 280) & 0xFFFFFFFF, 1235512);
$l12 = $t5;
$t6 = F302::run(($l7 + 280) & 0xFFFFFFFF, 1235584);
$t7 = (($t6 & 1) === 0);
if ($t7) { break 2; }
$t8 = ($l8 < 1);
if ($t8) { break 3; }
F64::run(($l7 + 280) & 0xFFFFFFFF);
break 3;
} while (false);
do {
$t9 = ($l8 < 1);
if ($t9) { break 1; }
F64::run(($l7 + 280) & 0xFFFFFFFF);
} while (false);
$t10 = __loadI64($l6 + 16);
$l8 = $t10;
__storeI64($l7 + 152, $l8);
$t11 = __loadI64($l6 + 8);
__storeI64($l7 + 144, $t11);
$t12 = __loadI64($l6);
__storeI64($l7 + 136, $t12);
do {
do {
$t13 = ($l8 > 0);
if ($t13) { break 1; }
$t14 = ($l8 !== -5764607523034234880);
if ($t14) { break 2; }
} while (false);
F73::run(($l7 + 136) & 0xFFFFFFFF);
$t15 = __loadI64($l7 + 152);
$l8 = $t15;
} while (false);
$t16 = __loadI64($l7 + 144);
$l9 = $t16;
$t17 = __loadI32($l7 + 140);
$l6 = $t17;
$t18 = __loadI32($l7 + 136);
$l4 = $t18;
break 3;
} while (false);
$t19 = F302::run(($l7 + 280) & 0xFFFFFFFF, 1235608);
$l10 = $t19;
do {
$t20 = ($l8 < 1);
if ($t20) { break 1; }
F64::run(($l7 + 280) & 0xFFFFFFFF);
} while (false);
$t21 = (($l11 | $l12) | $l10) & 1;
if ($t21) { break 1; }
$t22 = __loadI64($l6 + 16);
$l8 = $t22;
__storeI64($l7 + 128, $l8);
$t23 = __loadI64($l6 + 8);
__storeI64($l7 + 120, $t23);
$t24 = __loadI64($l6);
__storeI64($l7 + 112, $t24);
do {
do {
$t25 = ($l8 > 0);
if ($t25) { break 1; }
$t26 = ($l8 !== -5764607523034234880);
if ($t26) { break 2; }
} while (false);
F73::run(($l7 + 112) & 0xFFFFFFFF);
$t27 = __loadI64($l7 + 128);
$l8 = $t27;
} while (false);
$t28 = __loadI64($l7 + 120);
$l9 = $t28;
$t29 = __loadI32($l7 + 116);
$l6 = $t29;
$t30 = __loadI32($l7 + 112);
$l4 = $t30;
break 2;
} while (false);
F1785::run(($l7 + 192) & 0xFFFFFFFF, $l4, $l5);
$l6 = 0;
do {
do {
$t31 = __loadI328U($l7 + 192);
$l12 = $t31;
$t32 = __loadI328U($l7 + 272);
$l13 = ((int)(($l12 !== 0))) & ($t32 ^ 1);
$t33 = ($l11 | ($l10 & $l13)) & 1;
if ($t33) { break 1; }
$t34 = __loadI328U($l4 + 128);
$l6 = $t34;
$t35 = ($l6 === 0);
if ($t35) { break 2; }
$t36 = __loadI32($l4 + 136);
$t37 = __loadI64($l4 + 144);
$l8 = $t37;
F1783::run(($l7 + 160) & 0xFFFFFFFF, (($l8 === 0)) ? 1298624 : $t36, $l8, $l5);
$t38 = __loadI328U($l7 + 160);
$t39 = ($t38 === 0);
if ($t39) { break 2; }
$t40 = __loadI64($l7 + 184);
$l8 = $t40;
$t41 = __loadI64($l7 + 176);
$l9 = $t41;
$t42 = __loadI32($l7 + 172);
$l6 = $t42;
$t43 = __loadI32($l7 + 168);
$l4 = $t43;
$t44 = (($l12 & 255) === 0);
if ($t44) { break 3; }
F2389::run(($l7 + 192) & 0xFFFFFFFF);
break 3;
} while (false);
$l8 = 0;
$l9 = 19;
$l4 = 1060322;
$t45 = (($l12 & 255) === 0);
if ($t45) { break 2; }
$l5 = ($l7 + 200) & 0xFFFFFFFF;
do {
$t46 = __loadI328U($l7 + 273);
$t47 = (($t46 & 1) === 0);
if ($t47) { break 1; }
$t48 = __loadI64($l7 + 264);
$l8 = $t48;
__storeI64($l7 + 104, $l8);
$t49 = __loadI64($l7 + 256);
__storeI64($l7 + 96, $t49);
$t50 = __loadI64($l7 + 248);
__storeI64($l7 + 88, $t50);
do {
do {
$t51 = ($l8 > 0);
if ($t51) { break 1; }
$t52 = ($l8 !== -5764607523034234880);
if ($t52) { break 2; }
} while (false);
F73::run(($l7 + 88) & 0xFFFFFFFF);
$t53 = __loadI64($l7 + 104);
$l8 = $t53;
} while (false);
F918::run($l5);
$t54 = __loadI64($l7 + 96);
$l9 = $t54;
$t55 = __loadI32($l7 + 92);
$l6 = $t55;
$t56 = __loadI32($l7 + 88);
$l4 = $t56;
break 3;
} while (false);
F918::run($l5);
break 2;
} while (false);
do {
do {
do {
do {
$t57 = $l6 & $l13;
if ($t57) { break 1; }
$t58 = !__ltu64($l3, $l2);
if ($t58) { break 1; }
$t59 = __loadI32((($l1 + (__mul32($l3, 28))) & 0xFFFFFFFF));
$l6 = $t59;
$t60 = ($l6 !== 4294967295);
if ($t60) { break 2; }
} while (false);
$l8 = 0;
$l9 = 19;
$l6 = 0;
$l4 = 1060322;
$t61 = (($l12 & 255) === 0);
if ($t61) { break 4; }
$l5 = ($l7 + 200) & 0xFFFFFFFF;
$t62 = __loadI328U($l7 + 273);
$t63 = (($t62 & 1) === 0);
if ($t63) { break 2; }
$t64 = __loadI64($l7 + 264);
$l8 = $t64;
__storeI64($l7 + 80, $l8);
$t65 = __loadI64($l7 + 256);
__storeI64($l7 + 72, $t65);
$t66 = __loadI64($l7 + 248);
__storeI64($l7 + 64, $t66);
do {
do {
$t67 = ($l8 > 0);
if ($t67) { break 1; }
$t68 = ($l8 !== -5764607523034234880);
if ($t68) { break 2; }
} while (false);
F73::run(($l7 + 64) & 0xFFFFFFFF);
$t69 = __loadI64($l7 + 80);
$l8 = $t69;
} while (false);
F918::run($l5);
$t70 = __loadI64($l7 + 72);
$l9 = $t70;
$t71 = __loadI32($l7 + 68);
$l6 = $t71;
$t72 = __loadI32($l7 + 64);
$l4 = $t72;
break 4;
} while (false);
do {
$t73 = (($l12 & 255) === 0);
if ($t73) { break 1; }
F2389::run(($l7 + 192) & 0xFFFFFFFF);
} while (false);
F1784::run(($l7 + 32) & 0xFFFFFFFF, $l1, $l2, $l6, $l4, $l5);
$t74 = __loadI328U($l7 + 32);
$t75 = $t74;
if ($t75) { break 2; }
$l8 = 0;
$l9 = 19;
$l6 = 0;
$l4 = 1060322;
break 3;
} while (false);
F918::run($l5);
break 2;
} while (false);
$t76 = __loadI64($l7 + 56);
$l8 = $t76;
$t77 = __loadI64($l7 + 48);
$l9 = $t77;
$t78 = __loadI32($l7 + 44);
$l6 = $t78;
$t79 = __loadI32($l7 + 40);
$l4 = $t79;
} while (false);
__storeI32($l0, $l4);
__storeI32($l0 + 4, $l6);
__storeI64($l0 + 8, $l9);
__storeI64($l0 + 16, $l8);
$__bloodpdfEngineG0 = ($l7 + 304) & 0xFFFFFFFF;
}
}
