<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1390 {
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
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t0;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t1;
$l12 = $l11;
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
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
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 176, $t4);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 168, $t5);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 160, $t6);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 152, $t7);
do {
$t8 = ($l10 !== 0);
if ($t8) { break 1; }
F73::run($l9);
} while (false);
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t9;
__storeI64($l9, 0);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t10;
__storeI64($l9 + 8, 0);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t11;
__storeI64($l9 + 16, 0);
__storeI64($l3 + 184, $l14);
__storeI64($l3 + 192, $l15);
__storeI64($l3 + 200, $l16);
if (($addr = $l3 + 152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t12;
F1944::run(($l3 + 72) & 0xFFFFFFFF, $l1, ($l3 + 184) & 0xFFFFFFFF);
do {
if (($addr = $l3 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t14 = ($t13 < 1);
if ($t14) { break 1; }
F64::run(($l3 + 184) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l3 + 112) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t15 = \ord($__bloodpdfEngineM[$addr]);
$t16 = ($t15 !== 1);
if ($t16) { break 1; }
F2187::run(($l3 + 112) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l3 + 112) & 0xFFFFFFFF, ($l3 + 72) & 0xFFFFFFFF, 40);
__copy($__bloodpdfEngineM, ($l3 + 32) & 0xFFFFFFFF, ($l3 + 112) & 0xFFFFFFFF, 40);
F2188::run(($l3 + 32) & 0xFFFFFFFF, ($l3 + 112) & 0xFFFFFFFF);
do {
if (($addr = $l3 + 32) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t17 = \ord($__bloodpdfEngineM[$addr]);
$t18 = ($t17 === 0);
if ($t18) { break 1; }
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t19;
__storeI64($l8, 0);
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t20;
__storeI64($l8 + 8, 0);
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t21;
__storeI64($l8 + 16, 0);
if (($addr = $l8 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t22;
__storeI64($l8 + 24, 0);
__storeI64($l3 + 96, $l18);
__storeI64($l3 + 88, $l16);
__storeI64($l3 + 80, $l15);
__storeI64($l3 + 72, $l14);
do {
$t23 = (($l14 & 0xFFFFFFFF)) & 255;
if ($t23) { break 1; }
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 24, $t24);
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 16, $t25);
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 8, $t26);
$l14 = __rotl64((__mul64($l17, -3372029247567499371)), 32);
do {
if (($addr = $l3 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t27;
$t28 = (($l15 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t28) { break 1; }
if (($addr = $l3 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t29;
$t30 = ($l18 < 1);
if ($t30) { break 1; }
do {
$l19 = ((($l14 >> 25) & 549755813887)) & 127;
$l20 = ($l19 & 0xFFFFFFFF);
if (($addr = $l3 + 208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t31;
$l22 = ((\is_int($v64 = $l15 + -2) ? $v64 : __add64($l15, -2))) & $l14;
$l23 = ($l21 + (((((((\is_int($v64 = $l15 + 4294967294) ? $v64 : __add64($l15, 4294967294))) & $l22) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l23) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t32;
$l24 = ($l16 & 0xFFFFFFFF);
$l25 = $l24 & 255;
$l26 = ($l24 & 65280) >> (8 & 31);
$l27 = $l24 >> (24 & 31);
$l28 = ($l24 >> (16 & 31)) & 255;
$l24 = (((($l16 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l29 = $l24 & 255;
$l30 = ($l24 & 65280) >> (8 & 31);
$l31 = (((($l16 >> 56) & 255)) & 0xFFFFFFFF);
$l32 = ((((($l16 >> 48) & 65535)) & 0xFFFFFFFF)) & 255;
$t33 = __loadI64((($l23 + 8) & 0xFFFFFFFF));
$l16 = $t33;
$l24 = (((($l16 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l23 = $l24 & 255;
$l33 = ($l24 & 65280) >> (8 & 31);
$l34 = (((($l16 >> 56) & 255)) & 0xFFFFFFFF);
$l35 = ((((($l16 >> 48) & 65535)) & 0xFFFFFFFF)) & 255;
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
if (($addr = $l3 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t37 = !(($l16 ^ \PHP_INT_MIN) < ($t36 ^ \PHP_INT_MIN));
if ($t37) { break 8; }
if (($addr = $l3 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 232) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t40 = __loadI32((($t39 + (((($l16 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l20 = $t40;
$l16 = $l20;
$t41 = !(($l16 ^ \PHP_INT_MIN) < ($t38 ^ \PHP_INT_MIN));
if ($t41) { break 7; }
if (($addr = $l3 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t43 = __loadI32((($t42 + (($l20 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t44 = ($t43 !== (($l14 & 0xFFFFFFFF)));
if ($t44) { break 1; }
F2189::run(($l3 + 208) & 0xFFFFFFFF, $l17, ($l3 + 8) & 0xFFFFFFFF, $l14, $l16);
break 4;
} while (false);
$l20 = (((((int)(($l25 === 128))) | ((((int)(($l26 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l27 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l28 === 128))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($l29 === 128))) | ((((int)(($l30 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l31 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l32 === 128))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($l23 === 128))) | ((((int)(($l33 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l34 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l35 === 128))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($l36 === 128))) | ((((int)(($l37 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l38 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l24 === 128))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF));
$t45 = (($l20 & 65535) === 0);
if ($t45) { break 1; }
__storeI64($l3 + 280, (\is_int($v64 = $l18 + -1) ? $v64 : __add64($l18, -1)));
$l16 = ($l22 << (3 & 63)) | ((__ctz32($l20)));
$l18 = (($l16 >> 3) & 2305843009213693951);
$t46 = !(($l18 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t46) { break 8; }
if (($addr = $l3 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t47;
$l20 = ($l21 + (((($l18 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l20) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l20, $t48 ^ (($l19 | 128) << (($l16 << (3 & 63)) & 63)));
if (($addr = $l3 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t50 = !(($l16 ^ \PHP_INT_MIN) < ($t49 ^ \PHP_INT_MIN));
if ($t50) { break 9; }
if (($addr = $l3 + 232) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI6432((($t51 + (((($l16 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l15);
$t52 = F74::run($l6, 4, 543884325);
__storeI6432($t52, $l14);
$t53 = F74::run($l5, 4, 543884325);
__storeI32($t53, $l17);
$t54 = F74::run($l4, 24, 543884325);
$l20 = $t54;
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l20 + 16, $t55);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l20 + 8, $t56);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l20, $t57);
break 3;
} while (false);
F2189::run(($l3 + 208) & 0xFFFFFFFF, $l17, ($l3 + 8) & 0xFFFFFFFF, $l14, -1);
break 2;
} while (false);
F2190::run(($l3 + 72) & 0xFFFFFFFF);
} while (false);
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : __add64($l12, -1));
$l2 = ($l2 + 32) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t58 = __loadI64(0 + 1298456);
$l12 = $t58;
$l14 = $l12 & 4294967295;
__storeI64(0 + 1298456, ((($l14 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1)))) | ($l12 & -4294967296));
F1392::run($l13, ($l13) ? ((($l10 === 0)) ? $l11 : 0) : $l11, $l10);
__storeI6432(0 + 1298456, $l12);
__copy($__bloodpdfEngineM, $l0, ($l3 + 208) & 0xFFFFFFFF, 128);
do {
if (($addr = $l3 + 112) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t59 = \ord($__bloodpdfEngineM[$addr]);
$t60 = ($t59 !== 1);
if ($t60) { break 1; }
F2187::run(($l3 + 112) & 0xFFFFFFFF);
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
