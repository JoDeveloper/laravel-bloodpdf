<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F293 {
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
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
if (($addr = $l1 + 64) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1;
$l5 = (($l4 === 0)) ? 1298688 : $t0;
F262::run(($l3 + 28) & 0xFFFFFFFF, $l5, $l4, 1129270354);
$l6 = 0;
do {
if (($addr = $l3 + 28) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = ($t2 !== 1);
if ($t3) { break 1; }
if (($addr = $l3 + 44) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t4;
$t5 = __loadI6432U($l3 + 40);
$l8 = $t5;
F262::run(($l3 + 8) & 0xFFFFFFFF, $l5, $l4, 1129333068);
if (($addr = $l3 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$t7 = ($t6 !== 1);
if ($t7) { break 1; }
$l9 = (\is_int($v64 = $l7 + $l8) ? $v64 : __add64($l7, $l8));
if (($addr = $l1 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t8;
$t9 = (($l4 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t9) { break 1; }
$t10 = __loadI6432U($l3 + 20);
$l10 = $t10;
if (($addr = $l3 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t11;
$l11 = (\is_int($v64 = $l10 + $l5) ? $v64 : __add64($l10, $l5));
$t12 = (($l4 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t12) { break 1; }
$t13 = ($l7 < 14);
if ($t13) { break 1; }
$t14 = ($l5 < 14);
if ($t14) { break 1; }
if (($addr = $l1 + 768) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t16 = ($t15 === 0);
if ($t16) { break 1; }
if (($addr = $l1 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = (($l4 === 0)) ? 1298688 : $t17;
$t18 = F256::run($l1, $l4, $l8);
$t19 = $t18 & 65535;
if ($t19) { break 1; }
$t20 = F256::run($l1, $l4, $l10);
$t21 = (($t20 & 65535) > 1);
if ($t21) { break 1; }
$t22 = F256::run($l1, $l4, (\is_int($v64 = $l10 + 4) ? $v64 : __add64($l10, 4)));
$t23 = (($t22 & 65535) === 0);
if ($t23) { break 1; }
$t24 = F255::run($l1, $l4, (\is_int($v64 = $l8 + 4) ? $v64 : __add64($l8, 4)));
$l5 = $t24;
$t25 = F256::run($l1, $l4, (\is_int($v64 = $l8 + 2) ? $v64 : __add64($l8, 2)));
$l7 = $t25;
$t26 = F255::run($l1, $l4, (\is_int($v64 = $l8 + 8) ? $v64 : __add64($l8, 8)));
$l12 = $t26;
$t27 = F256::run($l1, $l4, (\is_int($v64 = $l8 + 12) ? $v64 : __add64($l8, 12)));
$l13 = $t27;
$t28 = F256::run($l1, $l4, (\is_int($v64 = $l10 + 12) ? $v64 : __add64($l10, 12)));
$l14 = $t28;
$t29 = F256::run($l1, $l4, (\is_int($v64 = $l10 + 2) ? $v64 : __add64($l10, 2)));
$l15 = $t29;
$t30 = F255::run($l1, $l4, (\is_int($v64 = $l10 + 8) ? $v64 : __add64($l10, 8)));
$l16 = $t30;
$l17 = $l7 & 65535;
$l18 = (\is_int($v64 = $l5 + $l8) ? $v64 : __add64($l5, $l8));
$t31 = __ltu64($l9, (__add64(((\is_int($v64 = $l17 * 6) ? $v64 : __mul64($l17, 6))), $l18)));
if ($t31) { break 1; }
$l19 = $l13 & 65535;
$l8 = (\is_int($v64 = $l12 + $l8) ? $v64 : __add64($l12, $l8));
$t32 = __ltu64($l9, (__add64(($l19 << (2 & 63)), $l8)));
if ($t32) { break 1; }
$l20 = $l15 & 65535;
$l21 = $l14 & 65535;
$l9 = (\is_int($v64 = $l20 + $l21) ? $v64 : __add64($l20, $l21));
$t33 = F256::run($l1, $l4, (\is_int($v64 = $l10 + 6) ? $v64 : __add64($l10, 6)));
$t34 = __ltu64(($t33 & 65535), $l9);
if ($t34) { break 1; }
$l4 = (\is_int($v64 = $l16 + $l10) ? $v64 : __add64($l16, $l10));
$t35 = __ltu64($l11, (__add64(($l9 << (2 & 63)), $l4)));
if ($t35) { break 1; }
__storeI64($l0 + 56, $l20);
__storeI64($l0 + 48, __add64($l4, ($l21 << (2 & 63))));
__storeI64($l0 + 40, $l19);
__storeI64($l0 + 32, $l8);
__storeI64($l0 + 24, $l17);
__storeI64($l0 + 16, $l18);
__storeI64($l0 + 8, $l2);
$l6 = 1;
} while (false);
__storeI328($l0, $l6);
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
}
}
