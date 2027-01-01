<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1990 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F65::run(($l4 + 80) & 0xFFFFFFFF, $l1);
if (($addr = $l4 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
__storeI64($l4 + 144, $l5);
if (($addr = $l4 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 136, $t1);
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 128, $t2);
F670::run(($l4 + 56) & 0xFFFFFFFF, ($l4 + 128) & 0xFFFFFFFF);
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t3;
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t4;
if (($addr = $l4 + 60) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t5;
if (($addr = $l4 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t6;
do {
$t7 = ($l5 < 1);
if ($t7) { break 1; }
F64::run(($l4 + 128) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 200, $l6);
__storeI64($l4 + 192, $l7);
__storeI32($l4 + 188, $l8);
__storeI32($l4 + 184, $l9);
do {
do {
do {
do {
do {
do {
do {
do {
$t8 = (($l2 & 1) === 0);
if ($t8) { break 1; }
$t9 = F887::run(($l4 + 184) & 0xFFFFFFFF, 1246584);
$t10 = (($t9 & 1) === 0);
if ($t10) { break 2; }
$l6 = (($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $l7;
$l7 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$t11 = (($l6 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t11) { break 8; }
F67::run(($l4 + 32) & 0xFFFFFFFF, ($l4 + 184) & 0xFFFFFFFF, 0, $l7);
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t12;
__storeI64($l4 + 120, $l6);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 112, $t13);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 104, $t14);
F889::run(($l4 + 16) & 0xFFFFFFFF, ($l4 + 104) & 0xFFFFFFFF);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t15;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t16;
do {
$t17 = ($l6 < 1);
if ($t17) { break 1; }
F64::run(($l4 + 104) & 0xFFFFFFFF);
} while (false);
$t18 = ($l7 !== 1);
if ($t18) { break 2; }
$l10 = \unpack('e', \pack('q', $l5))[1];
do {
if (($addr = $l4 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t20 = ($t19 < 1);
if ($t20) { break 1; }
F64::run(($l4 + 184) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 16, 0);
__storeF64($l0 + 8, __fdiv($l10, (100.0)));
break 6;
} while (false);
do {
$t21 = ($l6 < 1);
if ($t21) { break 1; }
F64::run(($l4 + 184) & 0xFFFFFFFF);
} while (false);
F891::run(($l4 + 152) & 0xFFFFFFFF, $l1, $l3);
if (($addr = $l4 + 152) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t22 = \ord($__bloodpdfEngineM[$addr]);
$t23 = ($t22 !== 1);
if ($t23) { break 2; }
$l1 = 0;
if (($addr = $l4 + 176) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t24 = \ord($__bloodpdfEngineM[$addr]);
$t25 = $t24;
if ($t25 === 0) { break 6; } elseif ($t25 === 1) { break 4; } elseif ($t25 === 2) { break 4; } elseif ($t25 === 3) { break 4; } elseif ($t25 === 4) { break 6; } else { break 4; }
} while (false);
F886::run($l4, ($l4 + 184) & 0xFFFFFFFF);
do {
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t27 = ($t26 !== 1);
if ($t27) { break 1; }
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t28;
do {
if (($addr = $l4 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t30 = ($t29 < 1);
if ($t30) { break 1; }
F64::run(($l4 + 184) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 16, 0);
__storeF64($l0 + 8, __fdiv($l10, (360.0)));
break 5;
} while (false);
$l1 = 0;
do {
if (($addr = $l4 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t31;
if (($addr = $l4 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = (int)(($l6 < -6917529027641081856));
$t33 = ((($l2) ? (((($l6 >> 56) & 255)) & 31) : $t32) !== 1);
if ($t33) { break 1; }
if (($addr = $l4 + 184) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t35 = __loadI328U((($l2) ? (($l4 + 184) & 0xFFFFFFFF) : $t34));
$l1 = (int)(($t35 === 48));
} while (false);
do {
$t36 = ($l6 < 1);
if ($t36) { break 1; }
F64::run(($l4 + 184) & 0xFFFFFFFF);
} while (false);
$t37 = $l1;
if ($t37) { break 2; }
} while (false);
$l1 = 0;
break 4;
} while (false);
$l1 = ($l0 + 8) & 0xFFFFFFFF;
__storeI64($l1 + 8, 0);
__storeI64($l1, 0);
break 2;
} while (false);
if (($addr = $l4 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t38;
if (($addr = $l4 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 16, $t39);
__storeF64($l0 + 8, __fdiv($l10, (100.0)));
} while (false);
$l1 = 1;
} while (false);
__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l4 + 208) & 0xFFFFFFFF;
return;
} while (false);
F45::run(1825100748, 18);
throw new \RuntimeException('wasm trap: unreachable');
}
}
