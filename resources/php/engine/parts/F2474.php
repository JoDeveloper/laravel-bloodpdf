<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2474 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
$t0 = (($l4 & 65535) > 63);
if ($t0) { break 1; }
if (($addr = $l0 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2 = !__ltu64(($l5 & 65535), $t1);
if ($t2) { break 1; }
if (($addr = $l0 + 520) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t4 = __loadI64((($t3 + ((($l5 & 65535) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$s0 = (((__shru64($t4, ($l4 & 65535))) & 0xFFFFFFFF)) & 1;
return $s0;
} while (false);
$l6 = 0;
do {
$t5 = __loadI6432U($l0 + 748);
$l7 = $t5;
$t6 = ($l7 === 0);
if ($t6) { break 1; }
$t7 = (($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t7) { break 1; }
$l8 = (\is_int($v64 = $l7 + 4) ? $v64 : __add64($l7, 4));
$t8 = (($l3 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t8) { break 1; }
$t9 = F256::run($l1, $l2, (\is_int($v64 = $l7 + 2) ? $v64 : __add64($l7, 2)));
$t10 = (($l4 & 65535) >= ($t9 & 65535));
if ($t10) { break 1; }
$l8 = __add64($l8, (($l4 & 65535) << (2 & 63)));
$t11 = __ltu64($l3, ((\is_int($v64 = $l8 + 4) ? $v64 : __add64($l8, 4))));
if ($t11) { break 1; }
$t12 = F255::run($l1, $l2, $l8);
$t13 = F277::run($l1, $l2, (\is_int($v64 = $t12 + $l7) ? $v64 : __add64($t12, $l7)), $l3, $l5);
$l6 = (int)((($t13 & 255) !== 0));
} while (false);
return $l6;
}
}
