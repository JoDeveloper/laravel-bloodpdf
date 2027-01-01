<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2735 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l29 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$t0 = __loadI328U($l1);
$l8 = (int)(($t0 === 45));
do {
$t1 = ($l4 !== 0);
if ($t1) { break 1; }
$t2 = __ltu64($l2, 8);
if ($t2) { break 1; }
$l9 = __add64($l2, -8);
$l10 = ($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l11 = $l6 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = __ltu64($l9, $l3);
if ($t3) { break 2; }
$t4 = __loadI64($l10);
$t5 = ($t4 !== 3472328296227680304);
if ($t5) { break 2; }
$l5 = ($l11) ? (__add64($l5, -8)) : $l5;
$l10 = ($l10 + 8) & 0xFFFFFFFF;
$l3 = __add64($l3, 8);
continue 1;
}
} while (false);
$l12 = ($l8) ? (PHP_INT_MIN) : 0;
do {
do {
do {
$t6 = __ltu64(999999999999999999, $l4);
if ($t6) { break 1; }
$l9 = __sub64(0, ($l6 & 1));
$l10 = ($l3 & 0xFFFFFFFF);
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l11 = (int)(!__ltu64($l3, $l2));
$t7 = $l11;
if ($t7) { break 2; }
$t8 = __ltu64(999999999999999999, $l4);
if ($t8) { break 2; }
$t9 = __loadI328U((($l1 + $l10) & 0xFFFFFFFF));
$l11 = ($t9 + 4294967248) & 0xFFFFFFFF;
$t10 = (($l11 & 255) > 9);
if ($t10) { break 3; }
$l4 = __add64((__mul64($l4, 10)), ($l11 & 255));
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l3 = __add64($l3, 1);
$l5 = __add64($l5, $l9);
continue 1;
}
} while (false);
$t11 = $l11;
if ($t11) { break 2; }
} while (false);
$t12 = __loadI328U((($l1 + $l10) & 0xFFFFFFFF));
$t13 = (((($t12 + 4294967238) & 0xFFFFFFFF) & 255) > 245);
if ($t13) { break 2; }
F2737::run(($l7 + 16) & 0xFFFFFFFF, $l1, $l2, $l3, $l5);
$t14 = __loadI64($l7 + 24);
$l5 = $t14;
$t15 = __loadI64($l7 + 16);
$t16 = (((int)(($t15 === 0))) === 0);
if ($t16) { break 3; }
} while (false);
F2603::run($l7, $l1, $l2, $l4, $l5, $l12);
$t17 = __loadI64($l7 + 8);
$l5 = $t17;
$t18 = __loadI64($l7);
$l9 = $t18;
break 3;
} while (false);
$l11 = 0;
$l9 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t19 = !__ltu64($l9, $l2);
if ($t19) { break 1; }
do {
do {
do {
$l13 = __sub64($l2, $l9);
$t20 = __ltu64($l13, 16);
if ($t20) { break 1; }
do {
$l10 = ($l1 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t21 = __loadI328U($l10);
$l8 = $t21;
$t22 = __loadI328U($l10 + 1);
$l14 = $t22;
$t23 = __loadI328U($l10 + 3);
$l15 = $t23;
$t24 = __loadI328U($l10 + 2);
$l16 = $t24;
$t25 = __loadI328U($l10 + 4);
$l17 = $t25;
$t26 = __loadI328U($l10 + 5);
$l18 = $t26;
$t27 = __loadI328U($l10 + 7);
$l19 = $t27;
$t28 = __loadI328U($l10 + 6);
$l20 = $t28;
$t29 = __loadI328U($l10 + 12);
$l21 = $t29;
$t30 = __loadI328U($l10 + 13);
$l22 = $t30;
$t31 = __loadI328U($l10 + 15);
$l23 = $t31;
$t32 = __loadI328U($l10 + 14);
$l24 = $t32;
$t33 = __loadI328U($l10 + 8);
$l25 = $t33;
$t34 = __loadI328U($l10 + 9);
$l26 = $t34;
$t35 = __loadI328U($l10 + 11);
$l27 = $t35;
$t36 = __loadI328U($l10 + 10);
$l10 = $t36;
$t37 = ((((((((int)((($l8 ^ 48) > 9))) | ((((int)(((($l14 ^ 48) & 255) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(((($l15 ^ 48) & 255) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l16 ^ 48) > 9))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)((($l17 ^ 48) > 9))) | ((((int)(((($l18 ^ 48) & 255) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(((($l19 ^ 48) & 255) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l20 ^ 48) > 9))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(((($l21 ^ 48) & 255) > 9))) | ((((int)(((($l22 ^ 48) & 255) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(((($l23 ^ 48) & 255) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(((($l24 ^ 48) & 255) > 9))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(((($l25 ^ 48) & 255) > 9))) | ((((int)(((($l26 ^ 48) & 255) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(((($l27 ^ 48) & 255) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(((($l10 ^ 48) & 255) > 9))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) & 65535) === 0);
if ($t37) { break 1; }
$l10 = (($l8 | (($l14 << (8 & 31)) & 0xFFFFFFFF)) & 65535) | ((($l15 << (24 & 31)) & 0xFFFFFFFF) | (($l16 << (16 & 31)) & 0xFFFFFFFF));
$l13 = $l10 | ((((($l17 | (($l18 << (8 & 31)) & 0xFFFFFFFF)) & 65535) | ((($l19 << (24 & 31)) & 0xFFFFFFFF) | (($l20 << (16 & 31)) & 0xFFFFFFFF)))) << (32 & 63));
break 3;
} while (false);
$l13 = 16;
do {
$t38 = (($l11 & 1) === 0);
if ($t38) { break 1; }
$l11 = 1;
break 6;
} while (false);
$l11 = (int)(((((((((int)(($l8 !== 48))) | ((((int)((($l14 & 255) !== 48))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l15 & 255) !== 48))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l16 !== 48))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($l17 !== 48))) | ((((int)((($l18 & 255) !== 48))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l19 & 255) !== 48))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l20 !== 48))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)((($l21 & 255) !== 48))) | ((((int)((($l22 & 255) !== 48))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l23 & 255) !== 48))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l24 & 255) !== 48))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)((($l25 & 255) !== 48))) | ((((int)((($l26 & 255) !== 48))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l27 & 255) !== 48))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l10 & 255) !== 48))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) & 65535) !== 0));
break 5;
} while (false);
$l10 = ($l1 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
$t39 = __ltu64(7, $l13);
if ($t39) { break 1; }
$t40 = __loadI328U($l10);
$l10 = $t40;
break 3;
} while (false);
$t41 = __loadI64($l10);
$l13 = $t41;
$l10 = ($l13 & 0xFFFFFFFF);
} while (false);
$l28 = $l13 ^ 3472328296227680304;
$t42 = ((((__add64($l28, 434041037028460038)) | $l28) & -1085102592571150096) !== 0);
if ($t42) { break 1; }
$l11 = ((int)(($l13 !== 3472328296227680304))) | $l11;
$l13 = 8;
break 3;
} while (false);
do {
do {
do {
$l8 = (($l10 + 4294967248) & 0xFFFFFFFF) & 255;
$t43 = ($l8 > 9);
if ($t43) { break 1; }
$l11 = ((int)(($l8 !== 0))) | $l11;
$l5 = __add64($l5, ((($l6 ^ 4294967295)) & 1));
break 2;
} while (false);
$l10 = ((int)((($l10 & 255) !== 46))) | $l6;
$l6 = 1;
$t44 = $l10 & 1;
if ($t44) { break 2; }
} while (false);
$l9 = __add64($l9, 1);
continue 4;
} while (false);
F2737::run(($l7 + 48) & 0xFFFFFFFF, $l1, $l2, $l9, $l5);
$t45 = __loadI64($l7 + 56);
$l5 = $t45;
$t46 = __loadI64($l7 + 48);
$t47 = (((int)(($t46 === 0))) === 0);
if ($t47) { break 4; }
} while (false);
do {
do {
do {
do {
do {
$t48 = F2739::run($l4, $l5);
$l13 = $t48;
$t49 = ($l13 === -1);
if ($t49) { break 1; }
$t50 = $l11 & 1;
if ($t50) { break 2; }
break 4;
} while (false);
$t51 = $l11 & 1;
if ($t51) { break 2; }
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l9 = __divu64($l4, 10000);
$t52 = ((__mul64($l9, -10000)) === (__sub64(0, $l4)));
if ($t52) { break 1; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = __divu64($l4, 10);
$t53 = ((__mul64($l9, -10)) !== (__sub64(0, $l4)));
if ($t53) { break 4; }
$l5 = __add64($l5, 1);
$l4 = $l9;
continue 1;
}
} while (false);
$l5 = __add64($l5, 4);
$l4 = $l9;
continue 1;
}
} while (false);
$t54 = __ltu64(9007199254740992, $l4);
if ($t54) { break 2; }
$t55 = __ltu64(44, (__add64($l5, 22)));
if ($t55) { break 2; }
$l10 = ($l5 & 0xFFFFFFFF);
$l29 = __u64tof($l4);
do {
do {
$t56 = ($l5 < 0);
if ($t56) { break 1; }
$t57 = __loadF64((((($l10 << (3 & 31)) & 0xFFFFFFFF) + 1287808) & 0xFFFFFFFF));
$l29 = $t57 * $l29;
break 2;
} while (false);
$t58 = __loadF64(((1287808 - (($l10 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l29 = __fdiv($l29, $t58);
} while (false);
$l5 = $l12 | (\unpack('q', \pack('e', $l29))[1]);
break 4;
} while (false);
$t59 = F2739::run(__add64($l4, 1), $l5);
$l28 = $t59;
$t60 = ($l13 === $l28);
if ($t60) { break 2; }
$t61 = ($l28 !== (__add64($l13, 1)));
if ($t61) { break 1; }
$t62 = F2740::run($l1, $l2, $l3, $l9, $l4, $l5, $l13);
$l5 = $t62 | $l12;
break 3;
} while (false);
F2721::run(($l7 + 32) & 0xFFFFFFFF, $l1, $l2);
$t63 = __loadI64($l7 + 40);
$l5 = $t63;
$t64 = __loadI64($l7 + 32);
$l9 = $t64;
break 6;
} while (false);
$l5 = $l13 | $l12;
} while (false);
$l9 = 0;
break 4;
} while (false);
$l9 = __add64($l9, $l13);
$l5 = __add64($l5, (($l6 & 1) ? 0 : $l13));
continue 1;
}
} while (false);
$l9 = 1;
} while (false);
__storeI64($l0, $l9);
__storeI64($l0 + 8, $l5);
$__bloodpdfEngineG0 = ($l7 + 64) & 0xFFFFFFFF;
}
}
