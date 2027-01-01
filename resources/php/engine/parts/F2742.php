<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2742 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l6 = 0;
$l7 = 0;
do {
$t0 = (($l2 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$l6 = (\is_int($v64 = $l4 + -8) ? $v64 : __add64($l4, -8));
$t1 = __ltu64(((\is_int($v64 = $l2 + -8) ? $v64 : __add64($l2, -8))), $l6);
if ($t1) { break 1; }
do {
do {
$t2 = __loadI64((($l1 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l6 = (\is_int($v64 = $l4 - $l3) ? $v64 : __sub64($l4, $l3));
$l2 = ($t2 ^ 3472328296227680304) & (-1 << (((\is_int($v64 = $l6 * 56) ? $v64 : __mul64($l6, 56))) & 63));
$l7 = (((\is_int($v64 = $l2 + 434041037028460038) ? $v64 : __add64($l2, 434041037028460038))) | $l2) & -1085102592571150096;
$t3 = (((int)(($l7 === 0))) === 0);
if ($t3) { break 1; }
$t4 = __loadI64(((((((($l6 & 0xFFFFFFFF)) & 7) << (3 & 31)) & 0xFFFFFFFF) + 1287912) & 0xFFFFFFFF));
$t5 = F2631::run($l2);
$l5 = __add64(((\is_int($v64 = $t4 * $l5) ? $v64 : __mul64($t4, $l5))), $t5);
$l1 = 0;
break 2;
} while (false);
do {
do {
$l7 = __ctz64($l7);
$l4 = (__add64(((($l7 >> 3) & 2305843009213693951)), $l6)) & 7;
$t6 = ($l4 !== 0);
if ($t6) { break 1; }
$l6 = $l7 & 56;
$l4 = $l3;
break 2;
} while (false);
$t7 = __loadI64((((((($l4 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + 1287912) & 0xFFFFFFFF));
$l6 = $l7 & 56;
$t8 = F2631::run($l2 << (((\is_int($v64 = 0 - $l6) ? $v64 : __sub64(0, $l6))) & 63));
$l5 = __add64(((\is_int($v64 = $t7 * $l5) ? $v64 : __mul64($t7, $l5))), $t8);
$l4 = (\is_int($v64 = $l4 + $l3) ? $v64 : __add64($l4, $l3));
} while (false);
$l1 = (int)((((__shru64($l2, $l6)) & 255) === 30));
} while (false);
__storeI328($l0 + 16, $l1);
__storeI64($l0 + 8, $l4);
__storeI64($l0, $l5);
return;
} while (false);
F48::run(1120601904, 14);
throw new \RuntimeException('wasm trap: unreachable');
}
}
