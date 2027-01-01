<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F609 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l3 = 0.0;
do {
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
$t1 = (((int)(($l4 >= (0.0)))) === 0);
if ($t1) { break 1; }
$l3 = $l4;
$t2 = ($l4 != (0.0));
if ($t2) { break 1; }
$l3 = 0.0;
} while (false);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $l3 + $t3;
do {
do {
$t4 = ($l2 > 15);
if ($t4) { break 1; }
do {
if (($addr = $l0 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t5;
$t6 = ($l5 > 6);
if ($t6) { break 1; }
$t7 = ((1 << ($l5 & 31)) & 0xFFFFFFFF) & 74;
if ($t7) { break 2; }
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t8;
if (($addr = $l0 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t9;
$t10 = !(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t10) { break 1; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t11;
$t12 = __loadI328U((((($l7 + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3038) & 0xFFFFFFFF));
$t13 = $t12;
if ($t13) { break 1; }
$l8 = ($l2 + 1) & 0xFFFFFFFF;
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t14;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = ((__mul32((($l10 & 0xFFFFFFFF)), 104)) + 84) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t15 = ($l9 === $l10);
if ($t15) { break 3; }
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t16;
$t17 = __loadI32((($l11 + $l2) & 0xFFFFFFFF));
$l5 = $t17;
$t18 = !(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t18) { break 4; }
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
$l2 = ($l2 + 104) & 0xFFFFFFFF;
$t19 = __loadI328U((((($l7 + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF));
$t20 = (($t19 & 6) === 2);
if ($t20) { continue 1; }
break;
}
$t21 = F609::run(((($l11 + $l2) & 0xFFFFFFFF) + 4294967108) & 0xFFFFFFFF, $l1, $l8);
$l4 = $t21;
$t22 = ($l3 > $l4);
if ($t22) { continue 1; }
$t23 = ($l4 != $l4);
if ($t23) { continue 1; }
$l3 = (($l3 == $l4)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l3))[1]))))[1]) : $l4;
continue 1;
}
} while (false);
$s0 = $l3;
return $s0;
} while (false);
F48::run(1596254089, 60);
throw new \RuntimeException('wasm trap: unreachable');
}
}
