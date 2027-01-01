<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F228 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l2 = ($__bloodpdfEngineG0 - 384) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
do {
$t0 = __ltu64(9218868437227405311, ((\unpack('q', \pack('e', $l1))[1]) & 9223372036854775807));
if ($t0) { break 1; }
$l4 = 0;
__storeI64($l2 + 376, 0);
$l5 = 0;
__fill($__bloodpdfEngineM, ($l2 + 120) & 0xFFFFFFFF, 0, 256);
__storeI64($l2 + 112, 256);
__storeI32($l2 + 104, ($l2 + 120) & 0xFFFFFFFF);
F2614::run(($l2 + 104) & 0xFFFFFFFF, ($l2 + 376) & 0xFFFFFFFF, $l1);
$l3 = 1097352;
do {
do {
if (($addr = $l2 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1;
$t2 = ($l6 === 0);
if ($t2) { break 1; }
do {
$t3 = ((256 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
do {
$t4 = F2597::run(($l2 + 120) & 0xFFFFFFFF, $l6);
$t5 = (($t4 & 1) === 0);
if ($t5) { break 1; }
F642::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 120) & 0xFFFFFFFF, $l6, 4247633103);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t6;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t7;
if (($addr = $l2 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t8;
if (($addr = $l2 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t9;
break 4;
} while (false);
F639::run(($l2 + 32) & 0xFFFFFFFF, ($l2 + 120) & 0xFFFFFFFF, $l6);
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t10;
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t11;
if (($addr = $l2 + 36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t12;
if (($addr = $l2 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t13;
break 3;
} while (false);
$t14 = F267::run($l6, 1, 4285984495);
$l7 = $t14;
__storeI64($l2 + 88, $l6);
$l8 = ($l7 & 0xFFFFFFFF);
__storeI32($l2 + 80, $l8);
$l4 = 0;
__storeI64($l2 + 96, 0);
F2614::run(($l2 + 80) & 0xFFFFFFFF, ($l2 + 96) & 0xFFFFFFFF, $l1);
do {
if (($addr = $l2 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t15;
$t16 = ($l9 !== 0);
if ($t16) { break 1; }
F85::run($l7 & 4294967295);
break 2;
} while (false);
do {
$l4 = ((($l9 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l9 : $l6;
$t17 = F2597::run($l8, $l4);
$t18 = $t17 & 1;
if ($t18) { break 1; }
F639::run(($l2 + 56) & 0xFFFFFFFF, $l8, $l4);
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t19;
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t20;
if (($addr = $l2 + 60) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t21;
if (($addr = $l2 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t22;
F85::run($l7 & 4294967295);
break 3;
} while (false);
$l3 = $l8;
break 2;
} while (false);
$l6 = 0;
} while (false);
__storeI64($l0 + 24, $l6);
__storeI64($l0 + 16, $l4);
__storeI32($l0 + 12, $l5);
__storeI32($l0 + 8, $l3);
$l3 = 2;
} while (false);
__storeI328($l0, $l3);
$__bloodpdfEngineG0 = ($l2 + 384) & 0xFFFFFFFF;
}
}
