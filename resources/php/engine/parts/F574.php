<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F574 {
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
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l3 = ($__bloodpdfEngineG0 - 1648) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__fill($__bloodpdfEngineM, ($l3 + 1520) & 0xFFFFFFFF, 0, 128);
__storeI64($l3 + 1512, 0);
__storeI64($l3 + 1504, 0);
__storeI64($l3 + 1496, 0);
__storeI32($l3 + 1492, 1);
$l4 = ((($l3 + 1376) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l5 = ((($l3 + 1432) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l6 = (($l3 + 1328) & 0xFFFFFFFF) | 4;
$l7 = (($l3 + 1352) & 0xFFFFFFFF) | 4;
$l8 = ((($l3 + 1224) & 0xFFFFFFFF) + 72) & 0xFFFFFFFF;
$l9 = ((($l3 + 1224) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF;
$l10 = ((($l3 + 1224) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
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
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l20 === $l2);
if ($t0) { break 2; }
$l28 = ($l1 + (__mul32((($l20 & 0xFFFFFFFF)), 120))) & 0xFFFFFFFF;
$t1 = __loadI64($l28 + 80);
$l29 = $t1;
$l30 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l29 === 0);
if ($t2) { break 2; }
$t3 = __loadI32($l28 + 72);
F680::run(($l3 + 88) & 0xFFFFFFFF, ($t3 + $l30) & 0xFFFFFFFF, $l20);
$t4 = __loadI64($l3 + 88);
$l31 = $t4;
$t5 = __loadI64($l3 + 96);
$l32 = $t5;
$t6 = __loadI64($l3 + 104);
$l33 = $t6;
__storeI64($l7, 0);
__storeI64($l7 + 8, 0);
__storeI32($l7 + 16, 0);
__storeI32($l3 + 1352, 309776);
__storeI64($l3 + 1480, $l33);
__storeI64($l3 + 1472, $l32);
__storeI64($l3 + 1464, $l31);
F681::run(($l3 + 1432) & 0xFFFFFFFF, ($l3 + 1520) & 0xFFFFFFFF, ($l3 + 1496) & 0xFFFFFFFF, ($l3 + 1492) & 0xFFFFFFFF, ($l3 + 1464) & 0xFFFFFFFF, ($l3 + 1352) & 0xFFFFFFFF);
do {
$t7 = __loadI64($l3 + 1368);
$t8 = ($t7 < 1);
if ($t8) { break 1; }
F61::run(($l3 + 1352) & 0xFFFFFFFF);
} while (false);
do {
$t9 = ($l33 < 1);
if ($t9) { break 1; }
F61::run(($l3 + 1464) & 0xFFFFFFFF);
} while (false);
F61::run($l5);
$l29 = __add64($l29, -1);
$l30 = ($l30 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l34 = __add64($l20, 1);
$l35 = __mul32((($l19 & 0xFFFFFFFF)), 104);
$l31 = ($l21 ^ 4294967295);
$t10 = __loadI64($l28 + 8);
$l33 = $t10;
$l36 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t11 = ($l33 === 0);
if ($t11) { break 2; }
$l15 = 0;
do {
do {
$t12 = __loadI32($l28);
$l30 = ($t12 + $l36) & 0xFFFFFFFF;
$t13 = __loadI64((($l30 + 64) & 0xFFFFFFFF));
$l29 = $t13;
$t14 = __loadI64((($l30 + 56) & 0xFFFFFFFF));
$t15 = (((int)((((($l29 < -6917529027641081856)) ? ((__shru64($l29, 56)) & 31) : $t14) === 0))) === 0);
if ($t15) { break 1; }
$l32 = 0;
$l37 = 309776;
$l38 = 0;
$l29 = 0;
break 2;
} while (false);
F680::run(($l3 + 64) & 0xFFFFFFFF, ($l30 + 48) & 0xFFFFFFFF, $l20);
$t16 = __loadI64($l3 + 80);
$l29 = $t16;
$t17 = __loadI64($l3 + 72);
$l32 = $t17;
$t18 = __loadI32($l3 + 68);
$l38 = $t18;
$t19 = __loadI32($l3 + 64);
$l37 = $t19;
} while (false);
__storeI64($l3 + 1424, $l29);
__storeI64($l3 + 1416, $l32);
__storeI32($l3 + 1412, $l38);
__storeI32($l3 + 1408, $l37);
do {
$t20 = __loadI32((($l30 + 100) & 0xFFFFFFFF));
$l37 = $t20;
$t21 = ($l37 === 0);
if ($t21) { break 1; }
$l15 = $l37;
$t22 = (((($l29 < -6917529027641081856)) ? ((__shru64($l29, 56)) & 31) : $l32) === 0);
if ($t22) { break 1; }
__storeI64($l6, 0);
__storeI64($l6 + 8, 0);
__storeI32($l6 + 16, 0);
__storeI32($l3 + 1328, 309776);
F681::run(($l3 + 1376) & 0xFFFFFFFF, ($l3 + 1520) & 0xFFFFFFFF, ($l3 + 1496) & 0xFFFFFFFF, ($l3 + 1492) & 0xFFFFFFFF, ($l3 + 1408) & 0xFFFFFFFF, ($l3 + 1328) & 0xFFFFFFFF);
do {
$t23 = __loadI64($l3 + 1344);
$t24 = ($t23 < 1);
if ($t24) { break 1; }
F61::run(($l3 + 1328) & 0xFFFFFFFF);
} while (false);
$t25 = __loadI32($l3 + 1376);
$l15 = $t25;
F61::run($l4);
} while (false);
$t26 = __loadI64($l30 + 16);
$l29 = $t26;
__storeI64($l3 + 1240, $l29);
$t27 = __loadI64($l30 + 8);
__storeI64($l3 + 1232, $t27);
$t28 = __loadI64($l30);
__storeI64($l3 + 1224, $t28);
do {
do {
$t29 = ($l29 > 0);
if ($t29) { break 1; }
$t30 = ($l29 !== -5764607523034234880);
if ($t30) { break 2; }
} while (false);
F179::run(($l3 + 1224) & 0xFFFFFFFF);
} while (false);
$t31 = __loadI64((($l30 + 40) & 0xFFFFFFFF));
__storeI64($l10 + 16, $t31);
$t32 = __loadI64((($l30 + 32) & 0xFFFFFFFF));
__storeI64($l10 + 8, $t32);
$t33 = __loadI64((($l30 + 24) & 0xFFFFFFFF));
__storeI64($l10, $t33);
F682::run($l10);
$t34 = __loadI64($l3 + 1424);
__storeI64($l9 + 16, $t34);
$t35 = __loadI64($l3 + 1416);
__storeI64($l9 + 8, $t35);
$t36 = __loadI64($l3 + 1408);
__storeI64($l9, $t36);
$t37 = __loadI64((($l30 + 72) & 0xFFFFFFFF));
__storeI64($l8, $t37);
$t38 = __loadI64((($l30 + 80) & 0xFFFFFFFF));
__storeI64($l8 + 8, $t38);
$t39 = __loadI64((($l30 + 88) & 0xFFFFFFFF));
__storeI64($l8 + 16, $t39);
F683::run($l8);
__storeI32($l3 + 1324, $l15);
__storeI32($l3 + 1320, $l21);
do {
$t40 = __ltu64($l19, $l18);
if ($t40) { break 1; }
F68::run(($l3 + 48) & 0xFFFFFFFF, $l13, $l19, $l18, 104, 1029738173);
$t41 = __loadI64($l3 + 56);
$l18 = $t41;
$t42 = __loadI32($l3 + 48);
$l12 = $t42;
$l13 = $l12;
} while (false);
__copy($__bloodpdfEngineM, ((($l13 + $l35) & 0xFFFFFFFF) + $l36) & 0xFFFFFFFF, ($l3 + 1224) & 0xFFFFFFFF, 104);
$t43 = ($l31 === 0);
if ($t43) { break 5; }
$l33 = __add64($l33, -1);
$l31 = __add64($l31, -1);
$l36 = ($l36 + 104) & 0xFFFFFFFF;
$l21 = ($l21 + 1) & 0xFFFFFFFF;
$l19 = __add64($l19, 1);
$l15 = $l13;
continue 1;
}
} while (false);
$l36 = __mul32((($l17 & 0xFFFFFFFF)), 920);
$t44 = __loadI64($l28 + 32);
$l29 = $t44;
$l30 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t45 = ($l29 === 0);
if ($t45) { break 2; }
$t46 = __loadI32($l28 + 24);
__copy($__bloodpdfEngineM, ($l3 + 304) & 0xFFFFFFFF, ($t46 + $l30) & 0xFFFFFFFF, 920);
F684::run(($l3 + 304) & 0xFFFFFFFF);
do {
$t47 = __ltu64($l17, $l16);
if ($t47) { break 1; }
F68::run(($l3 + 32) & 0xFFFFFFFF, $l14, $l17, $l16, 920, 1029738173);
$t48 = __loadI64($l3 + 40);
$l16 = $t48;
$t49 = __loadI32($l3 + 32);
$l11 = $t49;
$l14 = $l11;
} while (false);
__copy($__bloodpdfEngineM, ((($l14 + $l36) & 0xFFFFFFFF) + $l30) & 0xFFFFFFFF, ($l3 + 304) & 0xFFFFFFFF, 920);
$l29 = __add64($l29, -1);
$l30 = ($l30 + 920) & 0xFFFFFFFF;
$l17 = __add64($l17, 1);
continue 1;
}
} while (false);
$l36 = __mul32((($l25 & 0xFFFFFFFF)), 112);
$t50 = __loadI64($l28 + 56);
$l29 = $t50;
$l30 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t51 = ($l29 === 0);
if ($t51) { break 2; }
$t52 = __loadI32($l28 + 48);
__copy($__bloodpdfEngineM, ($l3 + 192) & 0xFFFFFFFF, ($t52 + $l30) & 0xFFFFFFFF, 112);
F685::run(($l3 + 192) & 0xFFFFFFFF);
do {
$t53 = __ltu64($l25, $l26);
if ($t53) { break 1; }
$t54 = ($l25 === -1);
if ($t54) { break 7; }
F68::run(($l3 + 16) & 0xFFFFFFFF, $l27, $l25, $l26, 112, 1029738173);
$t55 = __loadI32($l3 + 16);
$l27 = $t55;
$t56 = __loadI64($l3 + 24);
$l26 = $t56;
} while (false);
__copy($__bloodpdfEngineM, ((($l27 + $l36) & 0xFFFFFFFF) + $l30) & 0xFFFFFFFF, ($l3 + 192) & 0xFFFFFFFF, 112);
$l29 = __add64($l29, -1);
$l30 = ($l30 + 112) & 0xFFFFFFFF;
$l25 = __add64($l25, 1);
continue 1;
}
} while (false);
$l36 = __mul32((($l22 & 0xFFFFFFFF)), 80);
$t57 = __loadI64($l28 + 104);
$l29 = $t57;
$l30 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t58 = (((int)(($l29 === 0))) === 0);
if ($t58) { break 1; }
$l20 = $l34;
continue 3;
} while (false);
$t59 = __loadI32($l28 + 96);
__copy($__bloodpdfEngineM, ($l3 + 112) & 0xFFFFFFFF, ($t59 + $l30) & 0xFFFFFFFF, 80);
F686::run(($l3 + 112) & 0xFFFFFFFF);
do {
$t60 = __ltu64($l22, $l23);
if ($t60) { break 1; }
$t61 = ($l22 === -1);
if ($t61) { break 7; }
F68::run($l3, $l24, $l22, $l23, 80, 1029738173);
$t62 = __loadI32($l3);
$l24 = $t62;
$t63 = __loadI64($l3 + 8);
$l23 = $t63;
} while (false);
__copy($__bloodpdfEngineM, ((($l24 + $l36) & 0xFFFFFFFF) + $l30) & 0xFFFFFFFF, ($l3 + 112) & 0xFFFFFFFF, 80);
$l29 = __add64($l29, -1);
$l30 = ($l30 + 80) & 0xFFFFFFFF;
$l22 = __add64($l22, 1);
continue 1;
}
break;
}
} while (false);
F440::run(($l3 + 1520) & 0xFFFFFFFF);
$t64 = __loadI32($l3 + 1496);
$t65 = __loadI64($l3 + 1504);
$l29 = $t65;
F678::run((($l29 === 0)) ? 437376 : $t64, $l29, $l12, $l19);
F679::run((($l19 === 0)) ? 437376 : $l15, $l19, $l11, $l17, 595.28, 841.89);
__storeI64($l0 + 40, $l16);
__storeI64($l0 + 32, $l17);
__storeI32($l0 + 28, 0);
__storeI32($l0 + 24, $l11);
__storeI64($l0 + 16, $l18);
__storeI64($l0 + 8, $l19);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l12);
__storeI64($l0 + 112, $l23);
__storeI64($l0 + 104, $l22);
__storeI32($l0 + 100, 0);
__storeI32($l0 + 96, $l24);
__storeI64($l0 + 64, $l26);
__storeI64($l0 + 56, $l25);
__storeI32($l0 + 52, 0);
__storeI32($l0 + 48, $l27);
$t66 = __loadI64($l3 + 1496);
__storeI64($l0 + 72, $t66);
$t67 = __loadI64($l3 + 1504);
__storeI64($l0 + 80, $t67);
$t68 = __loadI64($l3 + 1512);
__storeI64($l0 + 88, $t68);
$__bloodpdfEngineG0 = ($l3 + 1648) & 0xFFFFFFFF;
return;
} while (false);
F38::run(514869086, 94);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(514869086, 107);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(514869086, 114);
throw new \RuntimeException('wasm trap: unreachable');
}
}
