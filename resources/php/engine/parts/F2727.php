<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2727 {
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
$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
do {
do {
$t0 = ($l2 !== 0);
if ($t0) { break 1; }
$l2 = 1;
break 2;
} while (false);
do {
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t1;
$l6 = ($l5 + 4294967253) & 0xFFFFFFFF;
$l4 = ((int)((($l6 & 253) === 0)));
$t2 = !(($l4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
$l6 = $l6 & 4294967293;
do {
$l7 = (\is_int($v64 = $l2 - $l4) ? $v64 : __sub64($l2, $l4));
$t3 = ($l7 === 8);
if ($t3) { break 1; }
$t4 = ((($l7 & 0xFFFFFFFF)) !== 3);
if ($t4) { break 2; }
$l6 = ($l1 + ((int)((($l6 & 255) === 0)))) & 0xFFFFFFFF;
$t5 = __loadI328U((($l6 + 2) & 0xFFFFFFFF));
$l8 = $t5 | 32;
$t6 = __loadI328U((($l6 + 1) & 0xFFFFFFFF));
$l9 = $t6 | 32;
do {
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
$l6 = ($t7 | 32) & 255;
$t8 = ($l6 !== 105);
if ($t8) { break 1; }
$t9 = (($l9 & 255) !== 110);
if ($t9) { break 1; }
$t10 = (($l8 & 255) !== 102);
if ($t10) { break 1; }
$l4 = ((($l5 & 255) === 45)) ? -4503599627370496 : 9218868437227405312;
$l2 = 0;
break 4;
} while (false);
$t11 = ($l6 !== 110);
if ($t11) { break 2; }
$t12 = (($l9 & 255) !== 97);
if ($t12) { break 2; }
$t13 = (($l8 & 255) !== 110);
if ($t13) { break 2; }
$l4 = ((($l5 & 255) === 45)) ? -2251799813685248 : 9221120237041090560;
$l2 = 0;
break 3;
} while (false);
$t14 = __loadI64((($l1 + ((int)((($l6 & 255) === 0)))) & 0xFFFFFFFF));
$t15 = (($t14 & -2314885530818453537) !== 6436850368004902473);
if ($t15) { break 1; }
$l4 = ((($l5 & 255) === 45)) ? -4503599627370496 : 9218868437227405312;
$l2 = 0;
break 2;
} while (false);
F2728::run($l3, $l1, $l2, $l4, ((($l5 & 255) === 45)) ? (-1.0) : (1.0));
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t16;
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t17;
} while (false);
__storeI64($l0, $l2);
__storeI64($l0 + 8, $l4);
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
}
}
