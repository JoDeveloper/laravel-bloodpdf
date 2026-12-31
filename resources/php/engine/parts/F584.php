<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F584 {
public static function run($l0, $l1, $l2) {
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
$l3 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = __rotl64((__mul64($l1, -3372029247567499371)), 32);
do {
do {
do {
do {
do {
do {
$t0 = __loadI64($l0 + 56);
$l5 = $t0;
$t1 = __ltu64($l5, 2);
if ($t1) { break 1; }
$t2 = __loadI64($l0 + 120);
$l6 = $t2;
$t3 = ($l6 < 1);
if ($t3) { break 1; }
do {
$t4 = __loadI32($l0 + 48);
$l7 = $t4;
$l8 = (__add64($l5, -2)) & $l4;
$l9 = ($l7 + ((((((__add64($l5, 4294967294)) & $l8) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t5 = __loadI328U($l9);
$l10 = $t5;
$l11 = __shru64($l4, 25);
$l12 = (($l11 & 0xFFFFFFFF)) & 127;
$t6 = __loadI328U($l9 + 1);
$l13 = $t6;
$t7 = __loadI328U($l9 + 2);
$l14 = $t7;
$t8 = __loadI328U($l9 + 3);
$l15 = $t8;
$t9 = __loadI328U($l9 + 4);
$l16 = $t9;
$t10 = __loadI328U($l9 + 5);
$l17 = $t10;
$t11 = __loadI328U($l9 + 6);
$l18 = $t11;
$t12 = __loadI328U($l9 + 7);
$l19 = $t12;
$t13 = __loadI328U($l9 + 8);
$l20 = $t13;
$t14 = __loadI328U($l9 + 9);
$l21 = $t14;
$t15 = __loadI328U($l9 + 10);
$l22 = $t15;
$t16 = __loadI328U($l9 + 11);
$l23 = $t16;
$t17 = __loadI328U($l9 + 12);
$l24 = $t17;
$t18 = __loadI328U($l9 + 13);
$l25 = $t18;
$t19 = __loadI328U($l9 + 14);
$l26 = $t19;
$t20 = __loadI328U($l9 + 15);
$l27 = $t20;
$t21 = F748::run((0 - ((int)(($l10 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l13 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l14 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l15 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l16 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l17 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l18 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l19 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l20 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l21 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l22 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l23 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l24 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l25 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l26 === $l12)))) & 0xFFFFFFFF, (0 - ((int)(($l27 === $l12)))) & 0xFFFFFFFF);
$l9 = $t21;
$t22 = ($l9 === 0);
if ($t22) { break 1; }
do {
$t23 = (($l9 & (($l9 + 4294967295) & 0xFFFFFFFF)) === 0);
if ($t23) { break 1; }
$t24 = F750::run($l0, $l1, $l2, $l4);
break 8;
} while (false);
$l28 = ($l8 << (3 & 63)) | (((__ctz32($l9)) & 15));
$t25 = __loadI64($l0 + 80);
$t26 = !__ltu64($l28, $t25);
if ($t26) { break 3; }
$t27 = __loadI64($l0 + 104);
$t28 = __loadI32($l0 + 72);
$t29 = __loadI32((($t28 + (((($l28 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t29;
$t30 = !__ltu64($l9, $t27);
if ($t30) { break 4; }
$t31 = __loadI32($l0 + 96);
$t32 = __loadI32((($t31 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t33 = ($t32 !== (($l4 & 0xFFFFFFFF)));
if ($t33) { break 1; }
$t34 = F750::run($l0, $l1, $l2, $l4);
break 7;
} while (false);
$t35 = F748::run((0 - ((int)(($l10 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l13 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l14 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l15 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l16 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l17 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l18 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l19 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l20 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l21 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l22 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l23 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l24 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l25 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l26 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l27 === 128)))) & 0xFFFFFFFF);
$l9 = $t35;
$t36 = ($l9 === 0);
if ($t36) { break 1; }
__storeI64($l0 + 120, __add64($l6, -1));
$l6 = ($l8 << (3 & 63)) | (((__ctz32($l9)) & 15));
$l28 = __shru64($l6, 3);
$t37 = !__ltu64($l28, $l5);
if ($t37) { break 4; }
$t38 = __loadI64($l0 + 8);
$l8 = $t38;
$l9 = ((($l28 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t39 = __loadI64((($l7 + $l9) & 0xFFFFFFFF));
$l11 = ((($l11 & 127) | 128) << (($l6 << (3 & 63)) & 63)) ^ $t39;
do {
$t40 = __loadI64($l0 + 64);
$t41 = ($t40 !== 0);
if ($t41) { break 1; }
__storeI64($l3 + 72, 0);
__storeI64($l3 + 88, 0);
__storeI64($l3 + 80, $l5);
__storeI32($l3 + 72, $l7);
F529::run(($l3 + 72) & 0xFFFFFFFF, $l5, $l5, 364946139);
$t42 = __loadI32($l3 + 72);
$l7 = $t42;
__storeI32($l0 + 48, $l7);
$t43 = __loadI64($l3 + 80);
__storeI64($l0 + 56, $t43);
$t44 = __loadI64($l3 + 88);
__storeI64($l0 + 64, $t44);
} while (false);
__storeI64((($l7 + $l9) & 0xFFFFFFFF), $l11);
$t45 = __loadI64($l0 + 80);
$l5 = $t45;
$t46 = !__ltu64($l6, $l5);
if ($t46) { break 5; }
$t47 = __loadI32($l0 + 72);
$l12 = $t47;
$l9 = ($l8 & 0xFFFFFFFF);
do {
$t48 = __loadI64($l0 + 88);
$t49 = ($t48 !== 0);
if ($t49) { break 1; }
__storeI64($l3 + 48, 0);
__storeI64($l3 + 64, 0);
__storeI64($l3 + 56, $l5);
__storeI32($l3 + 48, $l12);
F169::run(($l3 + 48) & 0xFFFFFFFF, $l5, $l5, 364946139);
$t50 = __loadI32($l3 + 48);
$l12 = $t50;
__storeI32($l0 + 72, $l12);
$t51 = __loadI64($l3 + 56);
__storeI64($l0 + 80, $t51);
$t52 = __loadI64($l3 + 64);
__storeI64($l0 + 88, $t52);
} while (false);
__storeI32((($l12 + (((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l9);
$t53 = __loadI32($l0 + 96);
$l12 = $t53;
$l7 = ($l4 & 0xFFFFFFFF);
do {
$t54 = __loadI64($l0 + 104);
$l4 = $t54;
$t55 = __loadI64($l0 + 112);
$l5 = $t55;
$t56 = __ltu64($l4, $l5);
if ($t56) { break 1; }
F68::run(($l3 + 32) & 0xFFFFFFFF, $l12, $l4, $l5, 4, 364946139);
$t57 = __loadI32($l3 + 32);
$l12 = $t57;
$t58 = __loadI64($l3 + 40);
$l5 = $t58;
__storeI64($l0 + 96, 0);
__storeI64($l0 + 112, $l5);
__storeI32($l0 + 96, $l12);
} while (false);
__storeI64($l0 + 104, __add64($l4, 1));
__storeI32((($l12 + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l7);
$t59 = __loadI32($l0);
$l12 = $t59;
do {
$t60 = __loadI64($l0 + 16);
$l4 = $t60;
$t61 = __ltu64($l8, $l4);
if ($t61) { break 1; }
F68::run(($l3 + 16) & 0xFFFFFFFF, $l12, $l8, $l4, 4, 364946139);
$t62 = __loadI32($l3 + 16);
$l12 = $t62;
$t63 = __loadI64($l3 + 24);
$l4 = $t63;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l4);
__storeI32($l0, $l12);
} while (false);
__storeI64($l0 + 8, __add64($l8, 1));
__storeI32((($l12 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l1);
$t64 = __loadI32($l0 + 24);
$l9 = $t64;
do {
$t65 = __loadI64($l0 + 32);
$l4 = $t65;
$t66 = __loadI64($l0 + 40);
$l5 = $t66;
$t67 = __ltu64($l4, $l5);
if ($t67) { break 1; }
F68::run($l3, $l9, $l4, $l5, 4, 364946139);
$t68 = __loadI32($l3);
$l9 = $t68;
$t69 = __loadI64($l3 + 8);
$l5 = $t69;
__storeI64($l0 + 24, 0);
__storeI64($l0 + 40, $l5);
__storeI32($l0 + 24, $l9);
} while (false);
__storeI64($l0 + 32, __add64($l4, 1));
__storeI32((($l9 + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l2);
break 6;
} while (false);
$t70 = F750::run($l0, $l1, $l2, $l4);
break 5;
} while (false);
F41::run(1663698189, 60);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1663698189, 74);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(182473069, 28);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(182473069, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l3 + 96) & 0xFFFFFFFF;
}
}
