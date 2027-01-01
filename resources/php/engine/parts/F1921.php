<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1921 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0;
$l3 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__storeI64($l3 + 104, 0);
__storeI64($l3 + 96, 0);
__storeI64($l3 + 88, 0);
__storeI64($l3 + 64, 0);
__storeI64($l3 + 72, 0);
__storeI64($l3 + 80, 0);
F704::run(($l3 + 40) & 0xFFFFFFFF, $l1);
if (($addr = $l3 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
if (($addr = $l3 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
$l6 = $l5;
if (($addr = $l3 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t2;
$l1 = $l7;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l6 === 0);
if ($t3) { break 2; }
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1079::run(($l3 + 8) & 0xFFFFFFFF, $l1, $t4, $t5, $t6, $t7);
do {
if (($addr = $l3 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$t9 = ($t8 !== 1);
if ($t9) { break 1; }
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t10;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t11;
do {
do {
do {
do {
do {
if (($addr = $l3 + 32) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
$t13 = ($t12 + 4294967295) & 0xFFFFFFFF;
if ($t13 === 0) { break 1; } elseif ($t13 === 1) { break 2; } elseif ($t13 === 2) { break 3; } else { break 6; }
} while (false);
$t14 = F74::run(($l3 + 88) & 0xFFFFFFFF, 8, 2052502799);
__storeF64($t14, (($l9 < (0.0))) ? (0.0) : $l9);
$l10 = 0;
break 4;
} while (false);
$t15 = F74::run(($l3 + 88) & 0xFFFFFFFF, 8, 2052502799);
__storeI64($t15, 0);
$l10 = 0;
$t16 = (((int)(($l8 < (0.0)))) === 0);
if ($t16) { break 2; }
break 3;
} while (false);
$t17 = F74::run(($l3 + 88) & 0xFFFFFFFF, 8, 2052502799);
__storeF64($t17, $l9);
} while (false);
$t18 = F1054::run($l8);
$l10 = $t18;
} while (false);
$t19 = F74::run(($l3 + 64) & 0xFFFFFFFF, 2, 2052502799);
__storeI3216($t19, $l10);
} while (false);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F344::run($l7, $l5, $l4);
if (($addr = $l3 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t20);
if (($addr = $l3 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t21);
if (($addr = $l3 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t22);
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 24, $t23);
if (($addr = $l3 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 32, $t24);
if (($addr = $l3 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 40, $t25);
$__bloodpdfEngineG0 = ($l3 + 112) & 0xFFFFFFFF;
}
}
