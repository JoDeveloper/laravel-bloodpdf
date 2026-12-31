<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F403 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l6 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
__storeI64($l6 + 72, $l4);
__storeI64($l6 + 64, $l3);
__storeI32($l6 + 60, $l2);
__storeI32($l6 + 56, $l1);
$t0 = F892::run(($l6 + 56) & 0xFFFFFFFF);
$l7 = __rotl64((__mul64($t0, -3372029247567499371)), 32);
do {
do {
do {
do {
do {
do {
$t1 = __loadI64($l0 + 56);
$l8 = $t1;
$t2 = __ltu64($l8, 2);
if ($t2) { break 1; }
$t3 = __loadI64($l0 + 120);
$l9 = $t3;
$t4 = ($l9 < 1);
if ($t4) { break 1; }
do {
$t5 = __loadI32($l0 + 48);
$l10 = $t5;
$l11 = (__add64($l8, -2)) & $l7;
$l12 = ($l10 + ((((((__add64($l8, 4294967294)) & $l11) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t6 = __loadI328U($l12);
$l13 = $t6;
$l14 = __shru64($l7, 25);
$l15 = (($l14 & 0xFFFFFFFF)) & 127;
$t7 = __loadI328U($l12 + 1);
$l16 = $t7;
$t8 = __loadI328U($l12 + 2);
$l17 = $t8;
$t9 = __loadI328U($l12 + 3);
$l18 = $t9;
$t10 = __loadI328U($l12 + 4);
$l19 = $t10;
$t11 = __loadI328U($l12 + 5);
$l20 = $t11;
$t12 = __loadI328U($l12 + 6);
$l21 = $t12;
$t13 = __loadI328U($l12 + 7);
$l22 = $t13;
$t14 = __loadI328U($l12 + 8);
$l23 = $t14;
$t15 = __loadI328U($l12 + 9);
$l24 = $t15;
$t16 = __loadI328U($l12 + 10);
$l25 = $t16;
$t17 = __loadI328U($l12 + 11);
$l26 = $t17;
$t18 = __loadI328U($l12 + 12);
$l27 = $t18;
$t19 = __loadI328U($l12 + 13);
$l28 = $t19;
$t20 = __loadI328U($l12 + 14);
$l29 = $t20;
$t21 = __loadI328U($l12 + 15);
$l30 = $t21;
$t22 = F748::run((0 - ((int)(($l13 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l16 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l17 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l18 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l19 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l20 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l21 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l22 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l23 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l24 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l25 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l26 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l27 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l28 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l29 === $l15)))) & 0xFFFFFFFF, (0 - ((int)(($l30 === $l15)))) & 0xFFFFFFFF);
$l12 = $t22;
$t23 = ($l12 === 0);
if ($t23) { break 1; }
do {
$t24 = (($l12 & (($l12 + 4294967295) & 0xFFFFFFFF)) === 0);
if ($t24) { break 1; }
$t25 = F893::run($l0, $l1, $l2, $l3, $l4, $l5, $l7);
break 8;
} while (false);
$l31 = ($l11 << (3 & 63)) | (((__ctz32($l12)) & 15));
$t26 = __loadI64($l0 + 80);
$t27 = !__ltu64($l31, $t26);
if ($t27) { break 3; }
$t28 = __loadI64($l0 + 104);
$t29 = __loadI32($l0 + 72);
$t30 = __loadI32((($t29 + (((($l31 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l12 = $t30;
$t31 = !__ltu64($l12, $t28);
if ($t31) { break 4; }
$t32 = __loadI32($l0 + 96);
$t33 = __loadI32((($t32 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t34 = ($t33 !== (($l7 & 0xFFFFFFFF)));
if ($t34) { break 1; }
$t35 = F893::run($l0, $l1, $l2, $l3, $l4, $l5, $l7);
break 7;
} while (false);
$t36 = F748::run((0 - ((int)(($l13 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l16 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l17 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l18 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l19 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l20 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l21 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l22 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l23 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l24 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l25 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l26 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l27 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l28 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l29 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l30 === 128)))) & 0xFFFFFFFF);
$l12 = $t36;
$t37 = ($l12 === 0);
if ($t37) { break 1; }
__storeI64($l0 + 120, __add64($l9, -1));
$l9 = ($l11 << (3 & 63)) | (((__ctz32($l12)) & 15));
$l31 = __shru64($l9, 3);
$t38 = !__ltu64($l31, $l8);
if ($t38) { break 4; }
$t39 = __loadI64($l0 + 8);
$l11 = $t39;
$l12 = ((($l31 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t40 = __loadI64((($l10 + $l12) & 0xFFFFFFFF));
$l14 = ((($l14 & 127) | 128) << (($l9 << (3 & 63)) & 63)) ^ $t40;
do {
$t41 = __loadI64($l0 + 64);
$t42 = ($t41 !== 0);
if ($t42) { break 1; }
__storeI64($l6 + 104, 0);
__storeI64($l6 + 120, 0);
__storeI64($l6 + 112, $l8);
__storeI32($l6 + 104, $l10);
F529::run(($l6 + 104) & 0xFFFFFFFF, $l8, $l8, 2830008781);
$t43 = __loadI32($l6 + 104);
$l10 = $t43;
__storeI32($l0 + 48, $l10);
$t44 = __loadI64($l6 + 112);
__storeI64($l0 + 56, $t44);
$t45 = __loadI64($l6 + 120);
__storeI64($l0 + 64, $t45);
} while (false);
__storeI64((($l10 + $l12) & 0xFFFFFFFF), $l14);
$t46 = __loadI64($l0 + 80);
$l8 = $t46;
$t47 = !__ltu64($l9, $l8);
if ($t47) { break 5; }
$t48 = __loadI32($l0 + 72);
$l15 = $t48;
$l12 = ($l11 & 0xFFFFFFFF);
do {
$t49 = __loadI64($l0 + 88);
$t50 = ($t49 !== 0);
if ($t50) { break 1; }
__storeI64($l6 + 80, 0);
__storeI64($l6 + 96, 0);
__storeI64($l6 + 88, $l8);
__storeI32($l6 + 80, $l15);
F169::run(($l6 + 80) & 0xFFFFFFFF, $l8, $l8, 2830008781);
$t51 = __loadI32($l6 + 80);
$l15 = $t51;
__storeI32($l0 + 72, $l15);
$t52 = __loadI64($l6 + 88);
__storeI64($l0 + 80, $t52);
$t53 = __loadI64($l6 + 96);
__storeI64($l0 + 88, $t53);
} while (false);
__storeI32((($l15 + (((($l9 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l12);
$t54 = __loadI32($l0 + 96);
$l15 = $t54;
$l10 = ($l7 & 0xFFFFFFFF);
do {
$t55 = __loadI64($l0 + 104);
$l7 = $t55;
$t56 = __loadI64($l0 + 112);
$l8 = $t56;
$t57 = __ltu64($l7, $l8);
if ($t57) { break 1; }
F68::run(($l6 + 40) & 0xFFFFFFFF, $l15, $l7, $l8, 4, 2830008781);
$t58 = __loadI32($l6 + 40);
$l15 = $t58;
$t59 = __loadI64($l6 + 48);
$l8 = $t59;
__storeI64($l0 + 96, 0);
__storeI64($l0 + 112, $l8);
__storeI32($l0 + 96, $l15);
} while (false);
__storeI64($l0 + 104, __add64($l7, 1));
__storeI32((($l15 + (((($l7 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l10);
$t60 = __loadI32($l0);
$l15 = $t60;
do {
$t61 = __loadI64($l0 + 16);
$l7 = $t61;
$t62 = __ltu64($l11, $l7);
if ($t62) { break 1; }
F68::run(($l6 + 24) & 0xFFFFFFFF, $l15, $l11, $l7, 24, 2830008781);
$t63 = __loadI32($l6 + 24);
$l15 = $t63;
$t64 = __loadI64($l6 + 32);
$l7 = $t64;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l7);
__storeI32($l0, $l15);
} while (false);
__storeI64($l0 + 8, __add64($l11, 1));
$l12 = ($l15 + (__mul32($l12, 24))) & 0xFFFFFFFF;
__storeI64($l12 + 16, $l4);
__storeI64($l12 + 8, $l3);
__storeI32($l12 + 4, $l2);
__storeI32($l12, $l1);
$t65 = __loadI32($l0 + 24);
$l12 = $t65;
do {
$t66 = __loadI64($l0 + 32);
$l4 = $t66;
$t67 = __loadI64($l0 + 40);
$l3 = $t67;
$t68 = __ltu64($l4, $l3);
if ($t68) { break 1; }
F68::run(($l6 + 8) & 0xFFFFFFFF, $l12, $l4, $l3, 4, 2830008781);
$t69 = __loadI32($l6 + 8);
$l12 = $t69;
$t70 = __loadI64($l6 + 16);
$l3 = $t70;
__storeI64($l0 + 24, 0);
__storeI64($l0 + 40, $l3);
__storeI32($l0 + 24, $l12);
} while (false);
__storeI64($l0 + 32, __add64($l4, 1));
__storeI32((($l12 + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l5);
break 6;
} while (false);
$t71 = F893::run($l0, $l1, $l2, $l3, $l4, $l5, $l7);
break 5;
} while (false);
F41::run(620824184, 60);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(620824184, 74);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1415004390, 28);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1415004390, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l6 + 128) & 0xFFFFFFFF;
}
}
