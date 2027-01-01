<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1931 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
do {
do {
$t0 = ($l2 > 15);
if ($t0) { break 1; }
if (($addr = $l0 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$t2 = $t1;
if ($t2) { break 1; }
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t4 = ($t3 > (0.001));
if ($t4) { break 1; }
if (($addr = $l0 + 100) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t6 = $t5;
if ($t6) { break 1; }
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t8;
$t9 = !(($l3 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN));
if ($t9) { break 2; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = ($t10 + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l3 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
$t12 = (($t11 & 6) === 2);
if ($t12) { break 1; }
if (($addr = $l3 + 3087) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t13 = \ord($__bloodpdfEngineM[$addr]);
$t14 = $t13;
if ($t14) { break 1; }
$l3 = ($l2 + 1) & 0xFFFFFFFF;
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (\is_int($v64 = $t15 + 1) ? $v64 : __add64($t15, 1));
$l2 = 4294967192;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$t16 = (((int)(($l4 === 0))) === 0);
if ($t16) { break 1; }
$s0 = 1;
return $s0;
} while (false);
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = ($l2 + 104) & 0xFFFFFFFF;
$t18 = F1931::run(($t17 + $l2) & 0xFFFFFFFF, $l1, $l3);
$t19 = $t18 & 1;
if ($t19) { continue 1; }
break;
}
} while (false);
$s0 = 0;
return $s0;
} while (false);
F48::run(1701328913, 25);
throw new \RuntimeException('wasm trap: unreachable');
}
}
