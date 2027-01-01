<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1358 {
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
$l3 = ($__bloodpdfEngineG0 - 336) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__fill($__bloodpdfEngineM, ($l3 + 112) & 0xFFFFFFFF, 0, 40);
__fill($__bloodpdfEngineM, ($l3 + 208) & 0xFFFFFFFF, 0, 128);
$l4 = ($l3 + 312) & 0xFFFFFFFF;
$l5 = ($l3 + 288) & 0xFFFFFFFF;
$l6 = ($l3 + 256) & 0xFFFFFFFF;
$l7 = ((($l3 + 72) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l8 = ((($l3 + 112) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l9 = ((($l3 + 152) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$t0 = __loadI64($l2 + 16);
$l10 = $t0;
$t1 = __loadI64($l2 + 8);
$l11 = $t1;
$l12 = $l11;
$t2 = __loadI32($l2);
$l13 = $t2;
$l2 = $l13;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l12 === 0);
if ($t3) { break 2; }
$t4 = __loadI64($l2 + 24);
__storeI64($l3 + 176, $t4);
$t5 = __loadI64($l2 + 16);
__storeI64($l3 + 168, $t5);
$t6 = __loadI64($l2 + 8);
__storeI64($l3 + 160, $t6);
$t7 = __loadI64($l2);
__storeI64($l3 + 152, $t7);
do {
$t8 = ($l10 !== 0);
if ($t8) { break 1; }
F73::run($l9);
} while (false);
$t9 = __loadI64($l9);
$l14 = $t9;
__storeI64($l9, 0);
$t10 = __loadI64($l9 + 8);
$l15 = $t10;
__storeI64($l9 + 8, 0);
$t11 = __loadI64($l9 + 16);
$l16 = $t11;
__storeI64($l9 + 16, 0);
__storeI64($l3 + 184, $l14);
__storeI64($l3 + 192, $l15);
__storeI64($l3 + 200, $l16);
$t12 = __loadI32($l3 + 152);
$l17 = $t12;
F1912::run(($l3 + 72) & 0xFFFFFFFF, $l1, ($l3 + 184) & 0xFFFFFFFF);
do {
$t13 = __loadI64($l3 + 200);
$t14 = ($t13 < 1);
if ($t14) { break 1; }
F64::run(($l3 + 184) & 0xFFFFFFFF);
} while (false);
do {
$t15 = __loadI328U($l3 + 112);
$t16 = ($t15 !== 1);
if ($t16) { break 1; }
F2153::run(($l3 + 112) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l3 + 112) & 0xFFFFFFFF, ($l3 + 72) & 0xFFFFFFFF, 40);
__copy($__bloodpdfEngineM, ($l3 + 32) & 0xFFFFFFFF, ($l3 + 112) & 0xFFFFFFFF, 40);
F2154::run(($l3 + 32) & 0xFFFFFFFF, ($l3 + 112) & 0xFFFFFFFF);
do {
$t17 = __loadI328U($l3 + 32);
$t18 = ($t17 === 0);
if ($t18) { break 1; }
$t19 = __loadI64($l8);
$l14 = $t19;
__storeI64($l8, 0);
$t20 = __loadI64($l8 + 8);
$l15 = $t20;
__storeI64($l8 + 8, 0);
$t21 = __loadI64($l8 + 16);
$l16 = $t21;
__storeI64($l8 + 16, 0);
$t22 = __loadI64($l8 + 24);
$l18 = $t22;
__storeI64($l8 + 24, 0);
__storeI64($l3 + 96, $l18);
__storeI64($l3 + 88, $l16);
__storeI64($l3 + 80, $l15);
__storeI64($l3 + 72, $l14);
do {
$t23 = (($l14 & 0xFFFFFFFF)) & 255;
if ($t23) { break 1; }
$t24 = __loadI64($l7 + 16);
__storeI64($l3 + 24, $t24);
$t25 = __loadI64($l7 + 8);
__storeI64($l3 + 16, $t25);
$t26 = __loadI64($l7);
__storeI64($l3 + 8, $t26);
$l14 = __rotl64((__mul64($l17, -3372029247567499371)), 32);
do {
$t27 = __loadI64($l3 + 216);
$l15 = $t27;
$t28 = __ltu64($l15, 2);
if ($t28) { break 1; }
$t29 = __loadI64($l3 + 280);
$l18 = $t29;
$t30 = ($l18 < 1);
if ($t30) { break 1; }
do {
$l19 = (__shru64($l14, 25)) & 127;
$l20 = ($l19 & 0xFFFFFFFF);
$t31 = __loadI32($l3 + 208);
$l21 = $t31;
$l22 = (__add64($l15, -2)) & $l14;
$l23 = ($l21 + ((((((__add64($l15, 4294967294)) & $l22) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t32 = __loadI64($l23);
$l16 = $t32;
$l24 = ($l16 & 0xFFFFFFFF);
$l25 = $l24 & 255;
$l26 = ($l24 & 65280) >> (8 & 31);
$l27 = $l24 >> (24 & 31);
$l28 = ($l24 >> (16 & 31)) & 255;
$l24 = ((__shru64($l16, 32)) & 0xFFFFFFFF);
$l29 = $l24 & 255;
$l30 = ($l24 & 65280) >> (8 & 31);
$l31 = ((__shru64($l16, 56)) & 0xFFFFFFFF);
$l32 = (((__shru64($l16, 48)) & 0xFFFFFFFF)) & 255;
$t33 = __loadI64((($l23 + 8) & 0xFFFFFFFF));
$l16 = $t33;
$l24 = ((__shru64($l16, 32)) & 0xFFFFFFFF);
$l23 = $l24 & 255;
$l33 = ($l24 & 65280) >> (8 & 31);
$l34 = ((__shru64($l16, 56)) & 0xFFFFFFFF);
$l35 = (((__shru64($l16, 48)) & 0xFFFFFFFF)) & 255;
$l24 = ($l16 & 0xFFFFFFFF);
$l36 = $l24 & 255;
$l37 = ($l24 & 65280) >> (8 & 31);
$l38 = $l24 >> (24 & 31);
$l24 = ($l24 >> (16 & 31)) & 255;
$l20 = ((((((int)(($l20 === $l25))) | ((((int)(($l20 === $l26))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l20 === $l27))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l20 === $l28))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($l20 === $l29))) | ((((int)(($l20 === $l30))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l20 === $l31))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l20 === $l32))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($l20 === $l23))) | ((((int)(($l20 === $l33))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l20 === $l34))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l20 === $l35))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($l20 === $l36))) | ((((int)(($l20 === $l37))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l20 === $l38))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l20 === $l24))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) & 65535;
$t34 = ($l20 === 0);
if ($t34) { break 1; }
$t35 = $l20 & (($l20 + 4294967295) & 0xFFFFFFFF);
if ($t35) { break 2; }
$l16 = ($l22 << (3 & 63)) | ((__ctz32($l20)));
$t36 = __loadI64($l3 + 240);
$t37 = !__ltu64($l16, $t36);
if ($t37) { break 8; }
$t38 = __loadI64($l3 + 264);
$t39 = __loadI32($l3 + 232);
$t40 = __loadI32((($t39 + (((($l16 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l20 = $t40;
$l16 = $l20;
$t41 = !__ltu64($l16, $t38);
if ($t41) { break 7; }
$t42 = __loadI32($l3 + 256);
$t43 = __loadI32((($t42 + (($l20 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t44 = ($t43 !== (($l14 & 0xFFFFFFFF)));
if ($t44) { break 1; }
F2155::run(($l3 + 208) & 0xFFFFFFFF, $l17, ($l3 + 8) & 0xFFFFFFFF, $l14, $l16);
break 4;
} while (false);
$l20 = (((((int)(($l25 === 128))) | ((((int)(($l26 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l27 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l28 === 128))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($l29 === 128))) | ((((int)(($l30 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l31 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l32 === 128))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($l23 === 128))) | ((((int)(($l33 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l34 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l35 === 128))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($l36 === 128))) | ((((int)(($l37 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l38 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l24 === 128))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF));
$t45 = (($l20 & 65535) === 0);
if ($t45) { break 1; }
__storeI64($l3 + 280, __add64($l18, -1));
$l16 = ($l22 << (3 & 63)) | ((__ctz32($l20)));
$l18 = __shru64($l16, 3);
$t46 = !__ltu64($l18, $l15);
if ($t46) { break 8; }
$t47 = __loadI64($l3 + 296);
$l15 = $t47;
$l20 = ($l21 + (((($l18 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t48 = __loadI64($l20);
__storeI64($l20, $t48 ^ (($l19 | 128) << (($l16 << (3 & 63)) & 63)));
$t49 = __loadI64($l3 + 240);
$t50 = !__ltu64($l16, $t49);
if ($t50) { break 9; }
$t51 = __loadI32($l3 + 232);
__storeI6432((($t51 + (((($l16 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l15);
$t52 = F74::run($l6, 4, 543884325);
__storeI6432($t52, $l14);
$t53 = F74::run($l5, 4, 543884325);
__storeI32($t53, $l17);
$t54 = F74::run($l4, 24, 543884325);
$l20 = $t54;
$t55 = __loadI64($l3 + 24);
__storeI64($l20 + 16, $t55);
$t56 = __loadI64($l3 + 16);
__storeI64($l20 + 8, $t56);
$t57 = __loadI64($l3 + 8);
__storeI64($l20, $t57);
break 3;
} while (false);
F2155::run(($l3 + 208) & 0xFFFFFFFF, $l17, ($l3 + 8) & 0xFFFFFFFF, $l14, -1);
break 2;
} while (false);
F2156::run(($l3 + 72) & 0xFFFFFFFF);
} while (false);
$l12 = __add64($l12, -1);
$l2 = ($l2 + 32) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t58 = __loadI64(0 + 1298392);
$l12 = $t58;
$l14 = $l12 & 4294967295;
__storeI64(0 + 1298392, ((($l14 === 4294967295)) ? 4294967295 : (__add64($l14, 1))) | ($l12 & -4294967296));
F1360::run($l13, ($l13) ? ((($l10 === 0)) ? $l11 : 0) : $l11, $l10);
__storeI6432(0 + 1298392, $l12);
__copy($__bloodpdfEngineM, $l0, ($l3 + 208) & 0xFFFFFFFF, 128);
do {
$t59 = __loadI328U($l3 + 112);
$t60 = ($t59 !== 1);
if ($t60) { break 1; }
F2153::run(($l3 + 112) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 336) & 0xFFFFFFFF;
return;
} while (false);
F48::run(685772678, 74);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(685772678, 66);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(271942162, 31);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(271942162, 42);
throw new \RuntimeException('wasm trap: unreachable');
}
}
