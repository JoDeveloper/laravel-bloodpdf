<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F708 {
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
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = __rotl64((__mul64($l1, -3372029247567499371)), 32);
do {
do {
do {
do {
do {
$t0 = __loadI64($l0 + 8);
$l5 = $t0;
$t1 = __ltu64($l5, 2);
if ($t1) { break 1; }
$t2 = __loadI64($l0 + 72);
$l6 = $t2;
$t3 = ($l6 < 1);
if ($t3) { break 1; }
do {
$l7 = (__shru64($l4, 25)) & 127;
$l8 = ($l7 & 0xFFFFFFFF);
$t4 = __loadI32($l0);
$l9 = $t4;
$l10 = (__add64($l5, -2)) & $l4;
$l11 = ($l9 + ((((((__add64($l5, 4294967294)) & $l10) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t5 = __loadI64($l11);
$l12 = $t5;
$l13 = ($l12 & 0xFFFFFFFF);
$l14 = $l13 & 255;
$l15 = ($l13 & 65280) >> (8 & 31);
$l16 = $l13 >> (24 & 31);
$l17 = ($l13 >> (16 & 31)) & 255;
$l13 = ((__shru64($l12, 32)) & 0xFFFFFFFF);
$l18 = $l13 & 255;
$l19 = ($l13 & 65280) >> (8 & 31);
$l20 = ((__shru64($l12, 56)) & 0xFFFFFFFF);
$l21 = (((__shru64($l12, 48)) & 0xFFFFFFFF)) & 255;
$t6 = __loadI64((($l11 + 8) & 0xFFFFFFFF));
$l12 = $t6;
$l13 = ((__shru64($l12, 32)) & 0xFFFFFFFF);
$l11 = $l13 & 255;
$l22 = ($l13 & 65280) >> (8 & 31);
$l23 = ((__shru64($l12, 56)) & 0xFFFFFFFF);
$l24 = (((__shru64($l12, 48)) & 0xFFFFFFFF)) & 255;
$l13 = ($l12 & 0xFFFFFFFF);
$l25 = $l13 & 255;
$l26 = ($l13 & 65280) >> (8 & 31);
$l27 = $l13 >> (24 & 31);
$l13 = ($l13 >> (16 & 31)) & 255;
$l8 = ((((((int)(($l8 === $l14))) | ((((int)(($l8 === $l15))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l8 === $l16))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l8 === $l17))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($l8 === $l18))) | ((((int)(($l8 === $l19))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l8 === $l20))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l8 === $l21))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($l8 === $l11))) | ((((int)(($l8 === $l22))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l8 === $l23))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l8 === $l24))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($l8 === $l25))) | ((((int)(($l8 === $l26))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l8 === $l27))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l8 === $l13))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) & 65535;
$t7 = ($l8 === 0);
if ($t7) { break 1; }
$t8 = $l8 & (($l8 + 4294967295) & 0xFFFFFFFF);
if ($t8) { break 2; }
do {
$l12 = ($l10 << (3 & 63)) | ((__ctz32($l8)));
$t9 = __loadI64($l0 + 32);
$t10 = !__ltu64($l12, $t9);
if ($t10) { break 1; }
$t11 = __loadI64($l0 + 56);
$t12 = __loadI32($l0 + 24);
$t13 = __loadI32((($t12 + (((($l12 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l8 = $t13;
$l12 = $l8;
$t14 = !__ltu64($l12, $t11);
if ($t14) { break 4; }
$t15 = __loadI32($l0 + 48);
$t16 = __loadI32((($t15 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t17 = ($t16 !== (($l4 & 0xFFFFFFFF)));
if ($t17) { break 2; }
$t18 = F709::run($l0, $l1, $l2, $l4, $l12);
break 7;
} while (false);
F48::run(685772678, 66);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = (((((int)(($l14 === 128))) | ((((int)(($l15 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l16 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l17 === 128))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($l18 === 128))) | ((((int)(($l19 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l20 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l21 === 128))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($l11 === 128))) | ((((int)(($l22 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l23 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l24 === 128))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($l25 === 128))) | ((((int)(($l26 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l27 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l13 === 128))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF));
$t19 = (($l8 & 65535) === 0);
if ($t19) { break 1; }
__storeI64($l0 + 72, __add64($l6, -1));
$l12 = ($l10 << (3 & 63)) | ((__ctz32($l8)));
$l6 = __shru64($l12, 3);
$t20 = !__ltu64($l6, $l5);
if ($t20) { break 3; }
$t21 = __loadI64($l0 + 88);
$l10 = $t21;
$l8 = ((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t22 = __loadI64((($l9 + $l8) & 0xFFFFFFFF));
$l6 = $t22 ^ (($l7 | 128) << (($l12 << (3 & 63)) & 63));
do {
$t23 = __loadI64($l0 + 16);
$t24 = ($t23 !== 0);
if ($t24) { break 1; }
__storeI64($l3 + 24, 0);
__storeI64($l3 + 16, $l5);
__storeI32($l3 + 12, 0);
__storeI32($l3 + 8, $l9);
F537::run(($l3 + 8) & 0xFFFFFFFF, $l5, $l5, 543884325);
$t25 = __loadI32($l3 + 8);
$l9 = $t25;
$t26 = __loadI64($l3 + 16);
$l5 = $t26;
$t27 = __loadI64($l3 + 24);
__storeI64($l0 + 16, $t27);
__storeI64($l0 + 8, $l5);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l9);
} while (false);
__storeI64((($l9 + $l8) & 0xFFFFFFFF), $l6);
$t28 = __loadI64($l0 + 32);
$l5 = $t28;
$t29 = !__ltu64($l12, $l5);
if ($t29) { break 4; }
$t30 = __loadI32($l0 + 24);
$l8 = $t30;
do {
$t31 = __loadI64($l0 + 40);
$t32 = ($t31 !== 0);
if ($t32) { break 1; }
__storeI64($l3 + 24, 0);
__storeI64($l3 + 16, $l5);
__storeI32($l3 + 12, 0);
__storeI32($l3 + 8, $l8);
F530::run(($l3 + 8) & 0xFFFFFFFF, $l5, $l5, 543884325);
$t33 = __loadI32($l3 + 8);
$l8 = $t33;
$t34 = __loadI64($l3 + 16);
$l5 = $t34;
$t35 = __loadI64($l3 + 24);
__storeI64($l0 + 40, $t35);
__storeI64($l0 + 32, $l5);
__storeI32($l0 + 28, 0);
__storeI32($l0 + 24, $l8);
} while (false);
__storeI6432((($l8 + (((($l12 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l10);
$t36 = F74::run(($l0 + 48) & 0xFFFFFFFF, 4, 543884325);
__storeI6432($t36, $l4);
$t37 = F74::run(($l0 + 80) & 0xFFFFFFFF, 4, 543884325);
__storeI32($t37, $l1);
$t38 = F74::run(($l0 + 104) & 0xFFFFFFFF, 24, 543884325);
$l8 = $t38;
$t39 = __loadI64($l2 + 16);
__storeI64($l8 + 16, $t39);
$t40 = __loadI64($l2 + 8);
__storeI64($l8 + 8, $t40);
$t41 = __loadI64($l2);
__storeI64($l8, $t41);
break 5;
} while (false);
$t42 = F709::run($l0, $l1, $l2, $l4, -1);
break 4;
} while (false);
F48::run(685772678, 74);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(271942162, 31);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(271942162, 42);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
