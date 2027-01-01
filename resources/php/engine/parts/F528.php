<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F528 {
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
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = ($l3 < 32);
if ($t0) { break 1; }
$l5 = -1.0E+18;
$l6 = 1.0E+18;
break 2;
} while (false);
do {
if (($addr = $l1 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t1;
$t2 = ($l7 !== 3);
if ($t2) { break 1; }
if (($addr = $l2 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t4;
F410::run(($l4 + 16) & 0xFFFFFFFF, $l1, ($l2 + 2000) & 0xFFFFFFFF, (($l8 === 0)) ? 1298688 : $t3, $l8);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t5;
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $l6 + $t6;
break 2;
} while (false);
do {
do {
if (($addr = $l2 + 2136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t8;
$t9 = !(($l9 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN));
if ($t9) { break 1; }
$l6 = 1.0E+18;
$l5 = -1.0E+18;
do {
$t10 = ($l3 === 0);
if ($t10) { break 1; }
if (($addr = $l2 + 2128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t11;
do {
do {
$t12 = ($l7 > 13);
if ($t12) { break 1; }
$t13 = ((1 << ($l7 & 31)) & 0xFFFFFFFF) & 12352;
if ($t13) { break 2; }
} while (false);
$l7 = ($l10 + ((($l9 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t14 = __loadF64((($l7 + 64) & 0xFFFFFFFF));
$t15 = __loadF64((($l7 + 72) & 0xFFFFFFFF));
$t16 = __loadF64((($l7 + 80) & 0xFFFFFFFF));
$t17 = __loadF64((($l7 + 88) & 0xFFFFFFFF));
$t18 = (((($t14 + $t15) + $t16) + $t17) > (0.0));
if ($t18) { break 1; }
if (($addr = $l2 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t20;
$t21 = !(($l7 ^ \PHP_INT_MIN) < ($t19 ^ \PHP_INT_MIN));
if ($t21) { break 4; }
if (($addr = $l2 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t23 = F493::run(($t22 + ((($l7 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF);
$t24 = (($t23 & 1) === 0);
if ($t24) { break 2; }
} while (false);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t25;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $l6 + $t26;
} while (false);
$l8 = 0;
do {
$t27 = __loadI64((($l1 + 40) & 0xFFFFFFFF));
$l11 = $t27;
$t28 = ($l11 !== 0);
if ($t28) { break 1; }
$l7 = ($l2 + 1752) & 0xFFFFFFFF;
$t29 = __loadI6416U($l1 + 100);
$t30 = __loadI6432U($l1 + 96);
$l12 = $t30;
$l13 = (\is_int($v64 = $t29 + $l12) ? $v64 : __add64($t29, $l12));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t31 = ($l13 === $l12);
if ($t31) { break 2; }
do {
$t32 = F516::run($l7, $l12);
$l14 = $t32;
$t33 = ($l6 < $l14);
if ($t33) { break 1; }
$t34 = ($l14 != $l14);
if ($t34) { break 1; }
do {
$t35 = ($l6 == $l14);
if ($t35) { break 1; }
$l6 = $l14;
break 2;
} while (false);
$l6 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) | (\unpack('q', \pack('e', $l6))[1]))))[1];
} while (false);
$t36 = F516::run($l7, $l12);
$l14 = $t36;
$t37 = F131::run($l7, $l12);
$l15 = $t37;
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1));
$l14 = $l14 + $l15;
$t38 = ($l5 > $l14);
if ($t38) { continue 1; }
$t39 = ($l14 != $l14);
if ($t39) { continue 1; }
$l5 = (($l5 == $l14)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) & (\unpack('q', \pack('e', $l5))[1]))))[1]) : $l14;
continue 1;
}
} while (false);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = __mul32((($l8 & 0xFFFFFFFF)), 104);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t40 = ($l11 === $l8);
if ($t40) { break 5; }
if (($addr = $l1 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F528::run($l4, ($t41 + $l7) & 0xFFFFFFFF, $l2, $l3);
do {
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t42;
$t43 = ($l6 < $l14);
if ($t43) { break 1; }
$t44 = ($l14 != $l14);
if ($t44) { break 1; }
do {
$t45 = ($l6 == $l14);
if ($t45) { break 1; }
$l6 = $l14;
break 2;
} while (false);
$l6 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) | (\unpack('q', \pack('e', $l6))[1]))))[1];
} while (false);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$l7 = ($l7 + 104) & 0xFFFFFFFF;
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t46;
$t47 = ($l5 > $l14);
if ($t47) { continue 1; }
$t48 = ($l14 != $l14);
if ($t48) { continue 1; }
break;
}
$l5 = (($l5 == $l14)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) & (\unpack('q', \pack('e', $l5))[1]))))[1]) : $l14;
continue 1;
}
} while (false);
F48::run(780492486, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(780492486, 81);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeF64($l0, $l6);
__storeF64($l0 + 8, $l5);
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
}
}
