<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1880 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $l2 + $t1;
$t2 = ($l5 > $l6);
if ($t2) { break 1; }
$t3 = ($l6 != $l6);
if ($t3) { break 1; }
do {
$t4 = ($l5 == $l6);
if ($t4) { break 1; }
$l5 = $l6;
break 2;
} while (false);
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l6))[1]) & (\unpack('q', \pack('e', $l5))[1]))))[1];
} while (false);
__storeF64($l0 + 24, $l5);
do {
if (($addr = $l0 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t5;
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t6 - $l3;
$t7 = ($l5 > $l6);
if ($t7) { break 1; }
$t8 = ($l6 != $l6);
if ($t8) { break 1; }
do {
$t9 = ($l5 == $l6);
if ($t9) { break 1; }
$l5 = $l6;
break 2;
} while (false);
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l6))[1]) & (\unpack('q', \pack('e', $l5))[1]))))[1];
} while (false);
__storeF64($l0 + 32, $l5);
do {
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t10;
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $l3 + $t11;
$t12 = ($l5 > $l6);
if ($t12) { break 1; }
$t13 = ($l6 != $l6);
if ($t13) { break 1; }
do {
$t14 = ($l5 == $l6);
if ($t14) { break 1; }
$l5 = $l6;
break 2;
} while (false);
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l6))[1]) & (\unpack('q', \pack('e', $l5))[1]))))[1];
} while (false);
__storeF64($l0 + 40, $l5);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t15;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t16;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t17 = ($l8 === 0);
if ($t17) { break 2; }
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t18);
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t19);
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t20;
__storeI64($l4 + 24, $l9);
$t21 = __loadF64((($l7 + 32) & 0xFFFFFFFF));
$l6 = $l3 + $t21;
$t22 = __loadF64((($l7 + 24) & 0xFFFFFFFF));
$l5 = $l2 + $t22;
do {
do {
$t23 = ($l9 > 0);
if ($t23) { break 1; }
$t24 = ($l9 !== -5764607523034234880);
if ($t24) { break 2; }
} while (false);
F73::run(($l4 + 8) & 0xFFFFFFFF);
} while (false);
__storeF64($l4 + 40, $l6);
__storeF64($l4 + 32, $l5);
$t25 = __loadI328U((($l7 + 64) & 0xFFFFFFFF));
__storeI328($l4 + 72, $t25);
$t26 = __loadF64((($l7 + 56) & 0xFFFFFFFF));
__storeF64($l4 + 64, $t26);
$t27 = __loadF64((($l7 + 48) & 0xFFFFFFFF));
__storeF64($l4 + 56, $t27);
$t28 = __loadF64((($l7 + 40) & 0xFFFFFFFF));
__storeF64($l4 + 48, $t28);
$t29 = F74::run($l0, 72, 1505690587);
__copy($__bloodpdfEngineM, $t29, ($l4 + 8) & 0xFFFFFFFF, 72);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l7 = ($l7 + 72) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
}
}
