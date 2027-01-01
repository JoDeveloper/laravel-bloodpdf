<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F381 {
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
$l6 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
__storeI64($l6 + 16, $l4);
__storeI64($l6 + 8, $l3);
__storeI32($l6 + 4, $l2);
__storeI32($l6, $l1);
$t0 = F833::run($l6);
$l7 = __rotl64((__mul64($t0, -3372029247567499371)), 32);
do {
do {
do {
do {
do {
do {
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1;
$t2 = (($l8 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
if (($addr = $l0 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t3;
$t4 = ($l9 < 1);
if ($t4) { break 1; }
do {
$l10 = ((($l7 >> 25) & 549755813887)) & 127;
$l11 = ($l10 & 0xFFFFFFFF);
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t5;
$l13 = ((\is_int($v64 = $l8 + -2) ? $v64 : __add64($l8, -2))) & $l7;
$l14 = ($l12 + (((((((\is_int($v64 = $l8 + 4294967294) ? $v64 : __add64($l8, 4294967294))) & $l13) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l14) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t6;
$l16 = ($l15 & 0xFFFFFFFF);
$l17 = $l16 & 255;
$l18 = ($l16 & 65280) >> (8 & 31);
$l19 = $l16 >> (24 & 31);
$l20 = ($l16 >> (16 & 31)) & 255;
$l16 = (((($l15 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l21 = $l16 & 255;
$l22 = ($l16 & 65280) >> (8 & 31);
$l23 = (((($l15 >> 56) & 255)) & 0xFFFFFFFF);
$l24 = ((((($l15 >> 48) & 65535)) & 0xFFFFFFFF)) & 255;
$t7 = __loadI64((($l14 + 8) & 0xFFFFFFFF));
$l15 = $t7;
$l16 = (((($l15 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l14 = $l16 & 255;
$l25 = ($l16 & 65280) >> (8 & 31);
$l26 = (((($l15 >> 56) & 255)) & 0xFFFFFFFF);
$l27 = ((((($l15 >> 48) & 65535)) & 0xFFFFFFFF)) & 255;
$l16 = ($l15 & 0xFFFFFFFF);
$l28 = $l16 & 255;
$l29 = ($l16 & 65280) >> (8 & 31);
$l30 = $l16 >> (24 & 31);
$l16 = ($l16 >> (16 & 31)) & 255;
$l11 = ((((((int)(($l11 === $l17))) | ((((int)(($l11 === $l18))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l11 === $l19))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l11 === $l20))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($l11 === $l21))) | ((((int)(($l11 === $l22))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l11 === $l23))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l11 === $l24))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($l11 === $l14))) | ((((int)(($l11 === $l25))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l11 === $l26))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l11 === $l27))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($l11 === $l28))) | ((((int)(($l11 === $l29))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l11 === $l30))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l11 === $l16))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) & 65535;
$t8 = ($l11 === 0);
if ($t8) { break 1; }
$t9 = $l11 & (($l11 + 4294967295) & 0xFFFFFFFF);
if ($t9) { break 2; }
$l15 = ($l13 << (3 & 63)) | ((__ctz32($l11)));
if (($addr = $l0 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t11 = !(($l15 ^ \PHP_INT_MIN) < ($t10 ^ \PHP_INT_MIN));
if ($t11) { break 5; }
if (($addr = $l0 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t14 = __loadI32((($t13 + (((($l15 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l11 = $t14;
$l15 = $l11;
$t15 = !(($l15 ^ \PHP_INT_MIN) < ($t12 ^ \PHP_INT_MIN));
if ($t15) { break 4; }
if (($addr = $l0 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t17 = __loadI32((($t16 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t18 = ($t17 !== (($l7 & 0xFFFFFFFF)));
if ($t18) { break 1; }
$t19 = F834::run($l0, $l1, $l2, $l3, $l4, $l5, $l7, $l15);
break 3;
} while (false);
$l11 = (((((int)(($l17 === 128))) | ((((int)(($l18 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l19 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l20 === 128))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($l21 === 128))) | ((((int)(($l22 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l23 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l24 === 128))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($l14 === 128))) | ((((int)(($l25 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l26 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l27 === 128))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($l28 === 128))) | ((((int)(($l29 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l30 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l16 === 128))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF));
$t20 = (($l11 & 65535) === 0);
if ($t20) { break 1; }
__storeI64($l0 + 72, (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1)));
$l15 = ($l13 << (3 & 63)) | ((__ctz32($l11)));
$l9 = (($l15 >> 3) & 2305843009213693951);
$t21 = !(($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t21) { break 5; }
if (($addr = $l0 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t22;
$l11 = ((($l9 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t23 = __loadI64((($l12 + $l11) & 0xFFFFFFFF));
$l9 = $t23 ^ (($l10 | 128) << (($l15 << (3 & 63)) & 63));
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t25 = ($t24 !== 0);
if ($t25) { break 1; }
__storeI64($l6 + 40, 0);
__storeI64($l6 + 32, $l8);
__storeI32($l6 + 28, 0);
__storeI32($l6 + 24, $l12);
F534::run(($l6 + 24) & 0xFFFFFFFF, $l8, $l8, 543884325);
if (($addr = $l6 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t26;
if (($addr = $l6 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t27;
if (($addr = $l6 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t28);
__storeI64($l0 + 8, $l8);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l12);
} while (false);
__storeI64((($l12 + $l11) & 0xFFFFFFFF), $l9);
if (($addr = $l0 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t29;
$t30 = !(($l15 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t30) { break 6; }
if (($addr = $l0 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t31;
do {
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t33 = ($t32 !== 0);
if ($t33) { break 1; }
__storeI64($l6 + 40, 0);
__storeI64($l6 + 32, $l8);
__storeI32($l6 + 28, 0);
__storeI32($l6 + 24, $l11);
F527::run(($l6 + 24) & 0xFFFFFFFF, $l8, $l8, 543884325);
if (($addr = $l6 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t34;
if (($addr = $l6 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t35;
if (($addr = $l6 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 40, $t36);
__storeI64($l0 + 32, $l8);
__storeI32($l0 + 28, 0);
__storeI32($l0 + 24, $l11);
} while (false);
__storeI6432((($l11 + (((($l15 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l13);
$t37 = F74::run(($l0 + 48) & 0xFFFFFFFF, 4, 543884325);
__storeI6432($t37, $l7);
$t38 = F74::run(($l0 + 80) & 0xFFFFFFFF, 24, 543884325);
$l11 = $t38;
__storeI64($l11 + 16, $l4);
__storeI64($l11 + 8, $l3);
__storeI32($l11 + 4, $l2);
__storeI32($l11, $l1);
$t39 = F74::run(($l0 + 104) & 0xFFFFFFFF, 4, 543884325);
__storeI32($t39, $l5);
break 2;
} while (false);
$t40 = F834::run($l0, $l1, $l2, $l3, $l4, $l5, $l7, -1);
} while (false);
$__bloodpdfEngineG0 = ($l6 + 48) & 0xFFFFFFFF;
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
