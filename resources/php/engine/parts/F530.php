<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F530 {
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
$l4 = -1;
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$t1 = __loadI64((($l0 + 8) & 0xFFFFFFFF));
$l5 = $t1;
$t2 = (($l5 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
do {
do {
$t3 = F833::run($l3);
$l6 = __rotl64((__mul64($t3, -3372029247567499371)), 32);
$l7 = (($l6 & 0xFFFFFFFF)) >> (25 & 31);
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $l6 & ((\is_int($v64 = $l5 + -2) ? $v64 : __add64($l5, -2)));
$l9 = ($t4 + (((((((\is_int($v64 = $l5 + 4294967294) ? $v64 : __add64($l5, 4294967294))) & $l8) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t5;
$l10 = ($l5 & 0xFFFFFFFF);
$l11 = $l10 & 255;
$l12 = ($l10 & 65280) >> (8 & 31);
$l13 = $l10 >> (24 & 31);
$l14 = ($l10 >> (16 & 31)) & 255;
$l10 = (((($l5 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l15 = $l10 & 255;
$l16 = ($l10 & 65280) >> (8 & 31);
$l17 = (((($l5 >> 56) & 255)) & 0xFFFFFFFF);
$l18 = ((((($l5 >> 48) & 65535)) & 0xFFFFFFFF)) & 255;
$t6 = __loadI64((($l9 + 8) & 0xFFFFFFFF));
$l5 = $t6;
$l10 = (((($l5 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l9 = $l10 & 255;
$l19 = ($l10 & 65280) >> (8 & 31);
$l20 = (((($l5 >> 56) & 255)) & 0xFFFFFFFF);
$l21 = ((((($l5 >> 48) & 65535)) & 0xFFFFFFFF)) & 255;
$l10 = ($l5 & 0xFFFFFFFF);
$l22 = $l10 & 255;
$l23 = ($l10 & 65280) >> (8 & 31);
$l24 = $l10 >> (24 & 31);
$l10 = ($l10 >> (16 & 31)) & 255;
$l7 = (((((int)(($l7 === $l11))) | ((((int)(($l7 === $l12))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l7 === $l13))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l7 === $l14))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($l7 === $l15))) | ((((int)(($l7 === $l16))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l7 === $l17))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l7 === $l18))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($l7 === $l9))) | ((((int)(($l7 === $l19))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l7 === $l20))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l7 === $l21))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($l7 === $l22))) | ((((int)(($l7 === $l23))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l7 === $l24))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l7 === $l10))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF));
$t7 = (($l7 & 65535) === 0);
if ($t7) { break 1; }
$l5 = __add64(($l8 << (3 & 63)), ((__ctz32($l7))));
if (($addr = $l0 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t9 = !(($l5 ^ \PHP_INT_MIN) < ($t8 ^ \PHP_INT_MIN));
if ($t9) { break 3; }
if (($addr = $l0 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t11 = __loadI32((($t10 + (((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l7 = $t11;
$l4 = $l7;
$t12 = !(($l4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t12) { break 2; }
$t13 = F835::run(($l1 + ((($l7 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l3);
$t14 = $t13 & 1;
if ($t14) { break 3; }
break 2;
} while (false);
$t15 = ((((((int)(($l11 === 128))) | ((((int)(($l12 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l13 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l14 === 128))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($l15 === 128))) | ((((int)(($l16 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l17 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l18 === 128))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($l9 === 128))) | ((((int)(($l19 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l20 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l21 === 128))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($l22 === 128))) | ((((int)(($l23 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l24 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l10 === 128))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) & 65535;
if ($t15) { break 2; }
} while (false);
$t16 = F870::run($l0, $l1, $l2, $l3, $l6);
$l4 = $t16;
} while (false);
return $l4;
}
}
