<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F432 {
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
$l4 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F531::run($l0, $l3);
$t0 = __loadI64($l1 + 56);
$l5 = $t0;
$l6 = $l5;
$t1 = __loadI32($l1 + 48);
$l7 = $t1;
$l3 = $l7;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l6 === 0);
if ($t2) { break 2; }
$t3 = __loadI3216U((($l3 + 2) & 0xFFFFFFFF));
$l8 = $t3;
$t4 = __loadI32($l0 + 24);
$l9 = $t4;
$t5 = __loadI3216U($l3);
$l10 = $t5;
do {
$t6 = __loadI64($l0 + 32);
$l11 = $t6;
$t7 = __loadI64($l0 + 40);
$l12 = $t7;
$t8 = __ltu64($l11, $l12);
if ($t8) { break 1; }
F68::run(($l4 + 208) & 0xFFFFFFFF, $l9, $l11, $l12, 6, 2153415755);
$t9 = __loadI32($l4 + 208);
$l9 = $t9;
$t10 = __loadI64($l4 + 216);
$l12 = $t10;
__storeI64($l0 + 24, 0);
__storeI64($l0 + 40, $l12);
__storeI32($l0 + 24, $l9);
} while (false);
$l9 = ($l9 + (__mul32((($l11 & 0xFFFFFFFF)), 6))) & 0xFFFFFFFF;
__storeI328($l9 + 4, 0);
__storeI3216($l9 + 2, $l8);
__storeI3216($l9, $l10);
__storeI64($l0 + 32, __add64($l11, 1));
$l6 = __add64($l6, -1);
$l3 = ($l3 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
do {
do {
$t11 = __loadI64($l2 + 8);
$t12 = ($t11 !== 0);
if ($t12) { break 1; }
$t13 = __loadI328U($l1 + 157);
$t14 = ($t13 === 0);
if ($t14) { break 3; }
break 2;
} while (false);
$t15 = __loadF64($l1 + 120);
$t16 = __loadF64($l1 + 128);
$t17 = __loadI328U($l1 + 157);
$l13 = $t17;
F532::run($l0, $t15, $t16, $l2, $l13, 1);
$t18 = __loadI64($l0 + 32);
$l6 = $t18;
$l6 = (__ltu64($l6, $l5)) ? $l5 : $l6;
$l9 = ($l5 & 0xFFFFFFFF);
$l3 = __mul32($l9, 6);
$l9 = ($l9 << (2 & 31)) & 0xFFFFFFFF;
$t19 = __loadI64($l1 + 64);
$l11 = $t19;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t20 = ($l6 === $l5);
if ($t20) { break 2; }
$t21 = __loadI32($l0 + 24);
$l8 = ($t21 + $l3) & 0xFFFFFFFF;
$t22 = __loadI3216U($l8);
$l10 = $t22;
$t23 = __loadI3216U((($l8 + 2) & 0xFFFFFFFF));
$l8 = $t23;
do {
$t24 = __ltu64($l5, $l11);
if ($t24) { break 1; }
F68::run(($l4 + 192) & 0xFFFFFFFF, $l7, $l5, $l11, 4, 2153415755);
$t25 = __loadI32($l4 + 192);
$l7 = $t25;
$t26 = __loadI64($l4 + 200);
$l11 = $t26;
__storeI64($l1 + 48, 0);
__storeI64($l1 + 64, $l11);
__storeI32($l1 + 48, $l7);
} while (false);
$l2 = ($l7 + $l9) & 0xFFFFFFFF;
__storeI3216($l2, $l10);
__storeI3216((($l2 + 2) & 0xFFFFFFFF), $l8);
$l5 = __add64($l5, 1);
__storeI64($l1 + 56, $l5);
$l3 = ($l3 + 6) & 0xFFFFFFFF;
$l9 = ($l9 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t27 = (($l13 & 1) === 0);
if ($t27) { break 2; }
} while (false);
$t28 = __loadI328U($l1 + 152);
$t29 = ($t28 !== 1);
if ($t29) { break 1; }
F120::run(($l4 + 144) & 0xFFFFFFFF, ($l0 + 392) & 0xFFFFFFFF);
$t30 = __loadI32($l4 + 144);
$l7 = $t30;
$t31 = __loadI64($l4 + 152);
$l14 = $t31;
$t32 = __loadI32($l1 + 140);
__storeI32($l4 + 232, $t32);
$t33 = __loadI6432U($l1 + 136);
__storeI64($l4 + 224, $t33);
$l10 = ($l1 + 24) & 0xFFFFFFFF;
do {
do {
$t34 = ($l14 === 0);
if ($t34) { break 1; }
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t35 = !__ltu64($l12, $l14);
if ($t35) { break 3; }
$l6 = __sub64($l14, $l12);
$l11 = (__ltu64($l6, 65535)) ? $l6 : 65535;
$l15 = __add64($l11, $l12);
F1151::run(($l4 + 224) & 0xFFFFFFFF, $l10, (int)(!__ltu64($l15, $l14)), 3);
F1152::run(($l4 + 224) & 0xFFFFFFFF, $l10);
$l0 = ($l11 & 0xFFFFFFFF);
$t36 = __loadI32($l1 + 24);
$l8 = $t36;
do {
$t37 = __loadI64($l1 + 32);
$l6 = $t37;
$t38 = __loadI64($l1 + 40);
$l5 = $t38;
$t39 = __ltu64($l6, $l5);
if ($t39) { break 1; }
F68::run(($l4 + 128) & 0xFFFFFFFF, $l8, $l6, $l5, 1, 1437812315);
$t40 = __loadI32($l4 + 128);
$l8 = $t40;
$t41 = __loadI64($l4 + 136);
$l5 = $t41;
__storeI64($l1 + 24, 0);
__storeI64($l1 + 40, $l5);
__storeI32($l1 + 24, $l8);
} while (false);
$l16 = __add64($l6, 1);
__storeI64($l1 + 32, $l16);
$l2 = ($l6 & 0xFFFFFFFF);
__storeI328((($l8 + $l2) & 0xFFFFFFFF), $l0);
$l3 = ((__shru64($l11, 8)) & 0xFFFFFFFF);
do {
$t42 = __ltu64($l16, $l5);
if ($t42) { break 1; }
F68::run(($l4 + 112) & 0xFFFFFFFF, $l8, $l16, $l5, 1, 1437812315);
$t43 = __loadI32($l4 + 112);
$l8 = $t43;
$t44 = __loadI64($l4 + 120);
$l5 = $t44;
__storeI64($l1 + 24, 0);
__storeI64($l1 + 40, $l5);
__storeI32($l1 + 24, $l8);
} while (false);
$l0 = $l0 ^ 65535;
__storeI328((($l8 + (($l16 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l3);
do {
$l16 = __add64($l6, 2);
$t45 = __ltu64($l16, $l5);
if ($t45) { break 1; }
F68::run(($l4 + 96) & 0xFFFFFFFF, $l8, $l16, $l5, 1, 1437812315);
$t46 = __loadI32($l4 + 96);
$l8 = $t46;
$t47 = __loadI64($l4 + 104);
$l5 = $t47;
__storeI64($l1 + 24, 0);
__storeI64($l1 + 40, $l5);
__storeI32($l1 + 24, $l8);
} while (false);
__storeI328((($l8 + (($l16 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l0);
$l9 = $l0 >> (8 & 31);
do {
$l16 = __add64($l6, 3);
$t48 = __ltu64($l16, $l5);
if ($t48) { break 1; }
F68::run(($l4 + 80) & 0xFFFFFFFF, $l8, $l16, $l5, 1, 1437812315);
$t49 = __loadI32($l4 + 80);
$l8 = $t49;
$t50 = __loadI64($l4 + 88);
$l5 = $t50;
__storeI64($l1 + 24, 0);
__storeI64($l1 + 40, $l5);
__storeI32($l1 + 24, $l8);
} while (false);
$l6 = __add64($l6, 4);
$l3 = ($l7 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l0 = ($l2 + 3) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
__storeI64($l1 + 32, $l6);
__storeI328((($l8 + $l0) & 0xFFFFFFFF), $l9);
do {
$t51 = (((int)(($l11 === 0))) === 0);
if ($t51) { break 1; }
$l12 = $l15;
continue 3;
} while (false);
$t52 = __loadI328U($l3);
$l9 = $t52;
do {
$t53 = __ltu64($l6, $l5);
if ($t53) { break 1; }
F68::run(($l4 + 64) & 0xFFFFFFFF, $l8, $l6, $l5, 1, 1437812315);
$t54 = __loadI32($l4 + 64);
$l8 = $t54;
$t55 = __loadI64($l4 + 72);
$l5 = $t55;
__storeI64($l1 + 24, 0);
__storeI64($l1 + 40, $l5);
__storeI32($l1 + 24, $l8);
} while (false);
$l11 = __add64($l11, -1);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l6 = __add64($l6, 1);
continue 1;
}
break;
}
} while (false);
F1151::run(($l4 + 224) & 0xFFFFFFFF, $l10, 3, 10);
F1152::run(($l4 + 224) & 0xFFFFFFFF, $l10);
$l14 = 0;
} while (false);
$t56 = __loadI32($l1 + 144);
$t57 = __loadI32($l1 + 148);
$t58 = F1153::run($t56, $t57, $l7, $l14);
$l5 = $t58;
$l12 = (__shru64($l5, 16)) | $l5;
$l3 = ((__shru64($l12, 24)) & 0xFFFFFFFF);
$t59 = __loadI32($l1 + 24);
$l0 = $t59;
do {
$t60 = __loadI64($l1 + 32);
$l6 = $t60;
$t61 = __loadI64($l1 + 40);
$l11 = $t61;
$t62 = __ltu64($l6, $l11);
if ($t62) { break 1; }
F68::run(($l4 + 48) & 0xFFFFFFFF, $l0, $l6, $l11, 1, 1437812315);
$t63 = __loadI32($l4 + 48);
$l0 = $t63;
$t64 = __loadI64($l4 + 56);
$l11 = $t64;
__storeI64($l1 + 24, 0);
__storeI64($l1 + 40, $l11);
__storeI32($l1 + 24, $l0);
} while (false);
__storeI328((($l0 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l3);
$l3 = ((__shru64($l12, 16)) & 0xFFFFFFFF);
do {
$l12 = __add64($l6, 1);
$t65 = __ltu64($l12, $l11);
if ($t65) { break 1; }
F68::run(($l4 + 32) & 0xFFFFFFFF, $l0, $l12, $l11, 1, 1437812315);
$t66 = __loadI32($l4 + 32);
$l0 = $t66;
$t67 = __loadI64($l4 + 40);
$l11 = $t67;
__storeI64($l1 + 24, 0);
__storeI64($l1 + 40, $l11);
__storeI32($l1 + 24, $l0);
} while (false);
__storeI328((($l0 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l3);
$l3 = ((__shru64($l5, 8)) & 0xFFFFFFFF);
do {
$l12 = __add64($l6, 2);
$t68 = __ltu64($l12, $l11);
if ($t68) { break 1; }
F68::run(($l4 + 16) & 0xFFFFFFFF, $l0, $l12, $l11, 1, 1437812315);
$t69 = __loadI32($l4 + 16);
$l0 = $t69;
$t70 = __loadI64($l4 + 24);
$l11 = $t70;
__storeI64($l1 + 24, 0);
__storeI64($l1 + 40, $l11);
__storeI32($l1 + 24, $l0);
} while (false);
__storeI328((($l0 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l3);
do {
$l12 = __add64($l6, 3);
$t71 = __ltu64($l12, $l11);
if ($t71) { break 1; }
F68::run($l4, $l0, $l12, $l11, 1, 1437812315);
$t72 = __loadI32($l4);
$l0 = $t72;
$t73 = __loadI64($l4 + 8);
$l11 = $t73;
__storeI64($l1 + 24, 0);
__storeI64($l1 + 40, $l11);
__storeI32($l1 + 24, $l0);
} while (false);
__storeI64($l1 + 32, __add64($l6, 4));
__storeI648((($l0 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l5);
__storeI64($l1 + 144, 1);
__storeI64($l1 + 136, 0);
__storeI328($l1 + 152, 0);
break 2;
} while (false);
$t74 = __loadI64($l0 + 416);
$t75 = ($t74 === 0);
if ($t75) { break 1; }
F120::run(($l4 + 176) & 0xFFFFFFFF, ($l0 + 392) & 0xFFFFFFFF);
$t76 = __loadI32($l4 + 176);
$l0 = $t76;
$l10 = ($l1 + 24) & 0xFFFFFFFF;
$t77 = __loadI64($l4 + 184);
$l6 = $t77;
F1154::run($l10, $l6);
$t78 = __loadI64($l1 + 40);
$l5 = $t78;
$t79 = __loadI64($l1 + 32);
$l11 = $t79;
$l3 = ($l11 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t80 = ($l6 === 0);
if ($t80) { break 2; }
$t81 = __loadI32($l10);
$l9 = $t81;
$t82 = __loadI328U($l0);
$l8 = $t82;
do {
$t83 = __ltu64($l11, $l5);
if ($t83) { break 1; }
F68::run(($l4 + 160) & 0xFFFFFFFF, $l9, $l11, $l5, 1, 2153415755);
$t84 = __loadI32($l4 + 160);
$l9 = $t84;
$t85 = __loadI64($l4 + 168);
$l5 = $t85;
__storeI64($l1 + 24, 0);
__storeI64($l1 + 40, $l5);
__storeI32($l1 + 24, $l9);
} while (false);
__storeI328((($l9 + $l3) & 0xFFFFFFFF), $l8);
$l11 = __add64($l11, 1);
__storeI64($l1 + 32, $l11);
$l6 = __add64($l6, -1);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l4 + 240) & 0xFFFFFFFF;
}
}
