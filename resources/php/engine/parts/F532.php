<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F532 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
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
$l4 = -1;
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$t1 = __loadI64((($l0 + 8) & 0xFFFFFFFF));
$l5 = $t1;
$t2 = (($l5 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
if (($addr = $l0 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t3;
$t4 = ($l6 === 0);
if ($t4) { break 1; }
do {
do {
$l7 = __rotl64((__mul64($l3, -3372029247567499371)), 32);
$l8 = (($l7 & 0xFFFFFFFF)) >> (25 & 31);
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $l7 & ((\is_int($v64 = $l5 + -2) ? $v64 : __add64($l5, -2)));
$l10 = ($t5 + (((((((\is_int($v64 = $l5 + 4294967294) ? $v64 : __add64($l5, 4294967294))) & $l9) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t6;
$l11 = ($l5 & 0xFFFFFFFF);
$l12 = $l11 & 255;
$l13 = ($l11 & 65280) >> (8 & 31);
$l14 = $l11 >> (24 & 31);
$l15 = ($l11 >> (16 & 31)) & 255;
$l11 = (((($l5 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l16 = $l11 & 255;
$l17 = ($l11 & 65280) >> (8 & 31);
$l18 = (((($l5 >> 56) & 255)) & 0xFFFFFFFF);
$l19 = ((((($l5 >> 48) & 65535)) & 0xFFFFFFFF)) & 255;
$t7 = __loadI64((($l10 + 8) & 0xFFFFFFFF));
$l5 = $t7;
$l11 = (((($l5 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l10 = $l11 & 255;
$l20 = ($l11 & 65280) >> (8 & 31);
$l21 = (((($l5 >> 56) & 255)) & 0xFFFFFFFF);
$l22 = ((((($l5 >> 48) & 65535)) & 0xFFFFFFFF)) & 255;
$l11 = ($l5 & 0xFFFFFFFF);
$l23 = $l11 & 255;
$l24 = ($l11 & 65280) >> (8 & 31);
$l25 = $l11 >> (24 & 31);
$l11 = ($l11 >> (16 & 31)) & 255;
$l8 = (((((int)(($l8 === $l12))) | ((((int)(($l8 === $l13))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l8 === $l14))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l8 === $l15))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($l8 === $l16))) | ((((int)(($l8 === $l17))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l8 === $l18))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l8 === $l19))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($l8 === $l10))) | ((((int)(($l8 === $l20))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l8 === $l21))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l8 === $l22))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($l8 === $l23))) | ((((int)(($l8 === $l24))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l8 === $l25))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l8 === $l11))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF));
$t8 = (($l8 & 65535) === 0);
if ($t8) { break 1; }
$l5 = __add64(($l9 << (3 & 63)), ((__ctz32($l8))));
$t9 = !(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t9) { break 3; }
if (($addr = $l0 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t11 = __loadI32((($t10 + (((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l8 = $t11;
$l4 = $l8;
$t12 = !(($l4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t12) { break 2; }
$t13 = __loadI32((($l1 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t14 = ($t13 === $l3);
if ($t14) { break 3; }
break 2;
} while (false);
$t15 = ((((((int)(($l12 === 128))) | ((((int)(($l13 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l14 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l15 === 128))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($l16 === 128))) | ((((int)(($l17 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l18 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l19 === 128))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($l10 === 128))) | ((((int)(($l20 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l21 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l22 === 128))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($l23 === 128))) | ((((int)(($l24 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l25 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l11 === 128))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) & 65535;
if ($t15) { break 2; }
} while (false);
$t16 = F2301::run($l0, $l1, $l2, $l3, $l7);
$l4 = $t16;
} while (false);
return $l4;
}
}
