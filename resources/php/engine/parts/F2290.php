<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2290 {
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
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l4 = ($__bloodpdfEngineG0 - 400) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
$t0 = ($l1 === 0);
if ($t0) { break 1; }
$l5 = ((($l4 + 72) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF;
F75::run(($l4 + 56) & 0xFFFFFFFF, 0, 0, 0, 72, 1145882689);
$t1 = __loadI64($l4 + 64);
$l6 = $t1;
$t2 = __loadI32($l4 + 56);
$l7 = $t2;
__storeI64($l7 + 4, 0);
__storeI32($l7, 1097374);
__storeI64($l7 + 12, 0);
__storeI32($l7 + 20, 0);
__storeI32($l7 + 24, 1097374);
__fill($__bloodpdfEngineM, ($l7 + 28) & 0xFFFFFFFF, 0, 44);
__storeI64($l4 + 392, $l6);
__storeI64($l4 + 384, 1);
__storeI32($l4 + 380, 0);
__storeI32($l4 + 376, $l7);
$l8 = ((($l4 + 72) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l9 = 1;
$l10 = 1;
$l11 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l11 === $l1);
if ($t3) { break 2; }
F970::run(($l4 + 144) & 0xFFFFFFFF, ($l0 + (__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF, 46);
$l12 = 0;
__storeI64($l4 + 352, 0);
__storeI64($l4 + 360, 0);
__storeI64($l4 + 368, 0);
$l11 = __add64($l11, 1);
$l13 = 0;
$t4 = __loadI64($l4 + 160);
$l14 = $t4;
$t5 = __loadI64($l4 + 152);
$l15 = $t5;
$t6 = __loadI32($l4 + 144);
$l16 = $t6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l17 = ($l9 & 0xFFFFFFFF);
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l18 = ($l16 + (__mul32((($l12 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t7 = ($l15 === $l12);
if ($t7) { break 2; }
F65::run(($l4 + 32) & 0xFFFFFFFF, $l18);
$t8 = __loadI64($l4 + 48);
$l6 = $t8;
__storeI64($l4 + 344, $l6);
$t9 = __loadI64($l4 + 40);
$l19 = $t9;
__storeI64($l4 + 336, $l19);
$t10 = __loadI32($l4 + 36);
__storeI32($l4 + 332, $t10);
$t11 = __loadI32($l4 + 32);
$l20 = $t11;
__storeI32($l4 + 328, $l20);
$l21 = (__shru64($l6, 56)) & 31;
$t12 = (((int)((((($l6 < -6917529027641081856)) ? $l21 : $l19) === 0))) === 0);
if ($t12) { break 3; }
do {
$t13 = ($l6 < 1);
if ($t13) { break 1; }
F64::run(($l4 + 328) & 0xFFFFFFFF);
} while (false);
$l12 = __add64($l12, 1);
$l18 = ($l18 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t14 = __loadI64($l4 + 368);
$t15 = ($t14 === 0);
if ($t15) { break 1; }
$t16 = __loadI6432U($l4 + 352);
F85::run($t16);
} while (false);
F347::run($l16, $l15, $l14);
continue 8;
} while (false);
do {
$t17 = __loadI64($l4 + 360);
$t18 = ($t17 === 0);
if ($t18) { break 1; }
F99::run(($l4 + 352) & 0xFFFFFFFF, 46);
$t19 = __loadI64($l4 + 344);
$l6 = $t19;
$l21 = (__shru64($l6, 56)) & 31;
$t20 = __loadI32($l4 + 328);
$l20 = $t20;
$t21 = __loadI64($l4 + 336);
$l19 = $t21;
} while (false);
$l18 = (int)(($l6 < -6917529027641081856));
F98::run(($l4 + 352) & 0xFFFFFFFF, ($l18) ? (($l4 + 328) & 0xFFFFFFFF) : $l20, ($l18) ? $l21 : $l19);
$t22 = __loadI32($l4 + 352);
$t23 = __loadI64($l4 + 360);
$l6 = $t23;
F641::run(($l4 + 8) & 0xFFFFFFFF, (($l6 === 0)) ? 1298368 : $t22, $l6);
$t24 = __loadI64($l4 + 24);
$l22 = $t24;
__storeI64($l4 + 320, $l22);
$t25 = __loadI64($l4 + 16);
__storeI64($l4 + 312, $t25);
$t26 = __loadI64($l4 + 8);
__storeI64($l4 + 304, $t26);
$l23 = $l13;
$t27 = !__ltu64($l23, $l10);
if ($t27) { break 2; }
$l12 = __add64($l12, 1);
$l24 = __mul32($l13, 72);
$l18 = ($l7 + $l24) & 0xFFFFFFFF;
$t28 = __loadI32((($l18 + 48) & 0xFFFFFFFF));
$t29 = __loadI64((($l18 + 56) & 0xFFFFFFFF));
$l6 = $t29;
$l18 = (($l6 === 0)) ? 1298368 : $t28;
$t30 = __loadI64($l4 + 344);
$l25 = $t30;
$t31 = __loadI64($l4 + 336);
$l20 = (int)(($l25 < -6917529027641081856));
$l21 = ($l20) ? ((__shru64($l25, 56)) & 31) : $t31;
$l26 = ($l21 & 0xFFFFFFFF);
$t32 = __loadI32($l4 + 328);
$l27 = ($l20) ? (($l4 + 328) & 0xFFFFFFFF) : $t32;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t33 = ($l6 === 0);
if ($t33) { break 2; }
$t34 = __loadI32($l18);
$l13 = $t34;
$t35 = ($l13 >= $l17);
if ($t35) { break 5; }
do {
do {
$l20 = ($l7 + (__mul32($l13, 72))) & 0xFFFFFFFF;
$t36 = __loadI64($l20 + 16);
$l19 = $t36;
$t37 = __loadI64($l20 + 8);
$l28 = (int)(($l19 < -6917529027641081856));
$t38 = ((($l28) ? ((__shru64($l19, 56)) & 31) : $t37) !== $l21);
if ($t38) { break 1; }
$t39 = ($l21 === 0);
if ($t39) { break 2; }
$t40 = __loadI32($l20);
$t41 = F21::run(($l28) ? $l20 : $t40, $l27, $l26);
$t42 = ($t41 === 0);
if ($t42) { break 2; }
} while (false);
$l6 = __add64($l6, -1);
$l18 = ($l18 + 4) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
$t43 = ($l22 < 1);
if ($t43) { break 1; }
F64::run(($l4 + 304) & 0xFFFFFFFF);
$t44 = __loadI64($l4 + 344);
$l25 = $t44;
} while (false);
$l10 = $l9;
$t45 = ($l25 < 1);
if ($t45) { continue 2; }
F64::run(($l4 + 328) & 0xFFFFFFFF);
$l10 = $l9;
continue 2;
} while (false);
break;
}
__storeI64($l5 + 16, 0);
__storeI64($l5 + 8, 0);
__storeI64($l5, 0);
$t46 = __loadI64($l4 + 328);
__storeI64($l4 + 72, $t46);
$t47 = __loadI64($l4 + 336);
__storeI64($l4 + 80, $t47);
$t48 = __loadI64($l4 + 344);
$l6 = $t48;
__storeI64($l4 + 88, $l6);
$t49 = ($l6 > 0);
if ($t49) { break 3; }
$t50 = ($l6 === -5764607523034234880);
if ($t50) { break 3; }
break 4;
} while (false);
F48::run(572941344, 64);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(572941344, 77);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F73::run(($l4 + 72) & 0xFFFFFFFF);
$t51 = __loadI64($l4 + 344);
$l25 = $t51;
} while (false);
do {
$t52 = ($l25 < 1);
if ($t52) { break 1; }
F64::run(($l4 + 328) & 0xFFFFFFFF);
} while (false);
$t53 = __loadI64($l4 + 320);
__storeI64($l8 + 16, $t53);
$t54 = __loadI64($l4 + 312);
__storeI64($l8 + 8, $t54);
$t55 = __loadI64($l4 + 304);
__storeI64($l8, $t55);
$t56 = F74::run(($l4 + 376) & 0xFFFFFFFF, 72, 1145882689);
__copy($__bloodpdfEngineM, $t56, ($l4 + 72) & 0xFFFFFFFF, 72);
do {
$t57 = __loadI64($l4 + 384);
$l9 = $t57;
$t58 = !__ltu64($l23, $l9);
if ($t58) { break 1; }
$t59 = __loadI32($l4 + 376);
$l7 = $t59;
F870::run(((($l7 + $l24) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF, $l17);
$l10 = $l9;
$l13 = $l17;
continue 2;
} while (false);
break;
}
break;
}
F48::run(572941344, 113);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__fill($__bloodpdfEngineM, ($l4 + 176) & 0xFFFFFFFF, 0, 128);
__storeI32($l4 + 172, 1);
F1927::run($l7, $l9, 0, ($l4 + 172) & 0xFFFFFFFF, ($l4 + 176) & 0xFFFFFFFF);
$t60 = __loadI64($l4 + 392);
F2292::run($l7, $l9, $t60);
$l18 = ($l2 + 100) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t61 = ($l3 === 0);
if ($t61) { break 2; }
do {
$t62 = __loadI32($l18);
$t63 = ($t62 === 0);
if ($t63) { break 1; }
$t64 = __loadI64((($l18 + 4294967260) & 0xFFFFFFFF));
$l6 = $t64;
$t65 = __loadI64((($l18 + 4294967252) & 0xFFFFFFFF));
$t66 = (((($l6 < -6917529027641081856)) ? ((__shru64($l6, 56)) & 31) : $t65) === 0);
if ($t66) { break 1; }
$t67 = F381::run(($l4 + 176) & 0xFFFFFFFF, ($l18 + 4294967244) & 0xFFFFFFFF);
$l6 = $t67;
$t68 = (($l6 & 255) !== 1);
if ($t68) { break 1; }
__storeI6432($l18, __shru64($l6, 32));
} while (false);
$l3 = __add64($l3, -1);
$l18 = ($l18 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F319::run(($l4 + 176) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 400) & 0xFFFFFFFF;
}
}
