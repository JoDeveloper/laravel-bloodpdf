<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F562 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
if (($addr = $l0 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1;
$t2 = !(($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t3;
$t4 = __loadI328U((((($l5 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3082) & 0xFFFFFFFF));
$l6 = $t4;
do {
do {
$t5 = ($l2 > 31);
if ($t5) { break 1; }
$t6 = __loadI64((($l0 + 40) & 0xFFFFFFFF));
$l7 = $t6;
$t7 = ($l7 === 0);
if ($t7) { break 1; }
if (($addr = $l0 + 100) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t9 = $t8;
if ($t9) { break 1; }
if (($addr = $l0 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t10;
$t11 = F580::run($l4);
$t12 = $t11 & 1;
if ($t12) { break 1; }
$t13 = (((($l4 + 4294967292) & 0xFFFFFFFF) & 255) <= 2);
if ($t13) { break 1; }
$l8 = ($l2 + 1) & 0xFFFFFFFF;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = __mul32((($l9 & 0xFFFFFFFF)), 104);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t14 = ($l7 === $l9);
if ($t14) { break 3; }
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = ($t15 + $l2) & 0xFFFFFFFF;
$t16 = __loadI32((($l10 + 84) & 0xFFFFFFFF));
$l4 = $t16;
$t17 = !(($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t17) { break 4; }
do {
do {
$l4 = ($l5 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l4 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t18 = \ord($__bloodpdfEngineM[$addr]);
$t19 = (($t18 & 6) === 2);
if ($t19) { break 1; }
if (($addr = $l4 + 3087) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t20 = \ord($__bloodpdfEngineM[$addr]);
$t21 = ($t20 === 0);
if ($t21) { break 2; }
} while (false);
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
$l2 = ($l2 + 104) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
if (($addr = $l10 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t22 = \ord($__bloodpdfEngineM[$addr]);
$t23 = ($t22 + 4294967295) & 0xFFFFFFFF;
if ($t23 === 0) { break 3; } elseif ($t23 === 1) { break 1; } elseif ($t23 === 2) { break 3; } else { break 1; }
} while (false);
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
$t24 = F562::run($l10, $l1, $l8);
$t25 = F814::run($l6, $t24 & 255);
$l6 = $t25 & 255;
$t26 = F1931::run($l10, $l1, 0);
$t27 = $t26 & 1;
if ($t27) { continue 1; }
break;
}
} while (false);
$s0 = $l6;
return $s0;
} while (false);
F48::run(1873930842, 57);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1873930842, 1);
throw new \RuntimeException('wasm trap: unreachable');
}
}
