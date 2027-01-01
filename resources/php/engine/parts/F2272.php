<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2272 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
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
do {
do {
$t0 = __loadI64((($l0 + 8) & 0xFFFFFFFF));
$l5 = $t0;
$t1 = !__ltu64(1, $l5);
if ($t1) { break 1; }
$t2 = __loadI64($l0 + 32);
$l6 = $t2;
$t3 = ($l6 === 0);
if ($t3) { break 1; }
$l7 = __add64($l5, 4294967294);
$l8 = __add64($l5, -2);
$l9 = (($l4 & 0xFFFFFFFF)) >> (25 & 31);
$t4 = __loadI32($l0);
$l10 = $t4;
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = $l4 & $l8;
$l13 = ($l10 + ((((($l7 & $l12) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t5 = __loadI64($l13);
$l4 = $t5;
$l14 = ($l4 & 0xFFFFFFFF);
$l15 = $l14 & 255;
$l16 = ($l14 & 65280) >> (8 & 31);
$l17 = $l14 >> (24 & 31);
$l18 = ($l14 >> (16 & 31)) & 255;
$l14 = ((__shru64($l4, 32)) & 0xFFFFFFFF);
$l19 = $l14 & 255;
$l20 = ($l14 & 65280) >> (8 & 31);
$l21 = ((__shru64($l4, 56)) & 0xFFFFFFFF);
$l22 = (((__shru64($l4, 48)) & 0xFFFFFFFF)) & 255;
$t6 = __loadI64((($l13 + 8) & 0xFFFFFFFF));
$l4 = $t6;
$l14 = ((__shru64($l4, 32)) & 0xFFFFFFFF);
$l23 = $l14 & 255;
$l24 = ($l14 & 65280) >> (8 & 31);
$l25 = ((__shru64($l4, 56)) & 0xFFFFFFFF);
$l26 = (((__shru64($l4, 48)) & 0xFFFFFFFF)) & 255;
$l14 = ($l4 & 0xFFFFFFFF);
$l27 = $l14 & 255;
$l28 = ($l14 & 65280) >> (8 & 31);
$l29 = $l14 >> (24 & 31);
$l30 = ($l14 >> (16 & 31)) & 255;
$l14 = (((((int)(($l9 === $l15))) | ((((int)(($l9 === $l16))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l9 === $l17))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l9 === $l18))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($l9 === $l19))) | ((((int)(($l9 === $l20))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l9 === $l21))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l9 === $l22))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($l9 === $l23))) | ((((int)(($l9 === $l24))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l9 === $l25))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l9 === $l26))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($l9 === $l27))) | ((((int)(($l9 === $l28))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l9 === $l29))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l9 === $l30))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF));
$l14 = ($l14 & ((($l11 === 0)) ? (($l14 + 4294967295) & 0xFFFFFFFF) : 65535)) & 65535;
$l5 = $l12 << (3 & 63);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t7 = ($l14 === 0);
if ($t7) { break 2; }
$l4 = __add64($l5, ((__ctz32($l14))));
$t8 = !__ltu64($l4, $l6);
if ($t8) { break 4; }
do {
$t9 = __loadI32($l0 + 24);
$t10 = __loadI32((($t9 + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l13 = $t10;
$l4 = $l13;
$t11 = !__ltu64($l4, $l2);
if ($t11) { break 1; }
$t12 = __loadI32((($l1 + (($l13 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t13 = ($t12 === $l3);
if ($t13) { break 6; }
} while (false);
$l14 = (($l14 + 4294967295) & 0xFFFFFFFF) & $l14;
continue 1;
}
} while (false);
$t14 = ((((((int)(($l15 === 128))) | ((((int)(($l16 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l17 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l18 === 128))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($l19 === 128))) | ((((int)(($l20 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l21 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l22 === 128))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($l23 === 128))) | ((((int)(($l24 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l25 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l26 === 128))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($l27 === 128))) | ((((int)(($l28 === 128))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l29 === 128))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l30 === 128))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) & 65535;
if ($t14) { break 2; }
$l11 = __add64($l11, 2);
$l4 = __add64($l12, $l11);
continue 1;
}
} while (false);
$l4 = -1;
} while (false);
return $l4;
}
}
