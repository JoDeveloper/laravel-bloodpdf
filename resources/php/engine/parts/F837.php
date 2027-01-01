<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F837 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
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
do {
$t0 = __loadI64((($l1 + 8) & 0xFFFFFFFF));
$l6 = $t0;
$t1 = ((1 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
__storeI328($l0 + 24, 1);
__storeI64($l0 + 16, 0);
__storeI6432($l0 + 12, $l5);
__storeI32($l0 + 8, 0);
__storeI328($l0, 1);
return;
} while (false);
$l7 = (\is_int($v64 = $l6 + 4294967294) ? $v64 : __add64($l6, 4294967294));
$l8 = (\is_int($v64 = $l6 + -2) ? $v64 : __add64($l6, -2));
$l9 = ($l5 & 0xFFFFFFFF);
$l10 = $l9 >> (25 & 31);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t2;
$l12 = 0;
$l13 = -1;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = $l5 & $l8;
$l15 = ($l11 + ((((($l7 & $l14) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t3;
$l16 = ($l5 & 0xFFFFFFFF);
$l17 = $l16 & 255;
$l18 = ($l16 & 65280) >> (8 & 31);
$l19 = $l16 >> (24 & 31);
$l20 = ($l16 >> (16 & 31)) & 255;
$l16 = (((($l5 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l21 = $l16 & 255;
$l22 = ($l16 & 65280) >> (8 & 31);
$l23 = (((($l5 >> 56) & 255)) & 0xFFFFFFFF);
$l24 = ((((($l5 >> 48) & 65535)) & 0xFFFFFFFF)) & 255;
$t4 = __loadI64((($l15 + 8) & 0xFFFFFFFF));
$l5 = $t4;
$l16 = (((($l5 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l25 = $l16 & 255;
$l26 = ($l16 & 65280) >> (8 & 31);
$l27 = (((($l5 >> 56) & 255)) & 0xFFFFFFFF);
$l28 = ((((($l5 >> 48) & 65535)) & 0xFFFFFFFF)) & 255;
$l16 = ($l5 & 0xFFFFFFFF);
$l29 = $l16 & 255;
$l30 = ($l16 & 65280) >> (8 & 31);
$l31 = $l16 >> (24 & 31);
$l32 = ($l16 >> (16 & 31)) & 255;
$l16 = ((((((int)(($l10 === $l17))) | ((((int)(($l10 === $l18))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l10 === $l19))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l10 === $l20))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($l10 === $l21))) | ((((int)(($l10 === $l22))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l10 === $l23))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l10 === $l24))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($l10 === $l25))) | ((((int)(($l10 === $l26))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l10 === $l27))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l10 === $l28))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($l10 === $l29))) | ((((int)(($l10 === $l30))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l10 === $l31))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l10 === $l32))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) & 65535;
$l33 = $l14 << (3 & 63);
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l16 === 0);
if ($t5) { break 2; }
$l5 = __add64($l33, ((__ctz32($l16))));
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t7 = !(($l5 ^ \PHP_INT_MIN) < ($t6 ^ \PHP_INT_MIN));
if ($t7) { break 3; }
if (($addr = $l1 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l34 = ($l5 & 0xFFFFFFFF);
$t10 = __loadI32((($t9 + (($l34 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $t10;
$l5 = $l15;
$t11 = !(($l5 ^ \PHP_INT_MIN) < ($t8 ^ \PHP_INT_MIN));
if ($t11) { break 5; }
do {
if (($addr = $l1 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t13 = __loadI32((($t12 + (($l15 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t14 = ($t13 !== $l9);
if ($t14) { break 1; }
$t15 = !(($l5 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t15) { break 7; }
$t16 = F835::run(($l2 + ((($l15 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l4);
$t17 = (($t16 & 1) === 0);
if ($t17) { break 1; }
__storeI32($l0 + 12, $l15);
__storeI32($l0 + 8, $l34);
__storeI328($l0, 0);
return;
} while (false);
$l16 = (($l16 + 4294967295) & 0xFFFFFFFF) & $l16;
continue 1;
}
} while (false);
do {
$l16 = (((((int)(($l17 === 128))) | ((((int)(($l18 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l19 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l20 === 128))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($l21 === 128))) | ((((int)(($l22 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l23 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l24 === 128))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($l25 === 128))) | ((((int)(($l26 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l27 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l28 === 128))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($l29 === 128))) | ((((int)(($l30 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l31 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l32 === 128))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF));
$t18 = (($l16 & 65535) === 0);
if ($t18) { break 1; }
$t19 = __add64($l33, ((__ctz32($l16))));
$l16 = (int)(($l13 !== -1));
$l5 = ($l16) ? $l13 : $t19;
$l33 = (($l5 >> 3) & 2305843009213693951);
$t20 = !(($l33 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t20) { break 6; }
if (($addr = $l1 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t21;
__storeI32($l0 + 12, $l9);
__storeI6432($l0 + 8, $l5);
__storeI328($l0, 1);
$t22 = F869::run($l6, $l14, $l3, $l16, $l12);
__storeI328($l0 + 24, $t22 & 1);
$t23 = __loadI64((($l11 + (((($l33 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
__storeI64($l0 + 16, $t23);
return;
} while (false);
do {
$t24 = ($l13 !== -1);
if ($t24) { break 1; }
$l16 = (((((int)(($l17 === 254))) | ((((int)(($l18 === 254))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l19 === 254))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l20 === 254))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($l21 === 254))) | ((((int)(($l22 === 254))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l23 === 254))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l24 === 254))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($l25 === 254))) | ((((int)(($l26 === 254))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l27 === 254))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l28 === 254))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($l29 === 254))) | ((((int)(($l30 === 254))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l31 === 254))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l32 === 254))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF));
$l13 = ($l16 & 65535) ? (__add64($l33, ((__ctz32($l16))))) : -1;
} while (false);
$l12 = (\is_int($v64 = $l12 + 2) ? $v64 : __add64($l12, 2));
$l5 = (\is_int($v64 = $l14 + $l12) ? $v64 : __add64($l14, $l12));
continue 2;
} while (false);
break;
}
F48::run(335030644, 76);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(335030644, 89);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(335030644, 99);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(335030644, 150);
throw new \RuntimeException('wasm trap: unreachable');
}
}
