<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F563 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
do {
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
$t4 = __loadI328U((((($l5 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3083) & 0xFFFFFFFF));
$l6 = $t4;
do {
$t5 = ($l2 > 31);
if ($t5) { break 1; }
$t6 = __loadI64((($l0 + 40) & 0xFFFFFFFF));
$l7 = $t6;
$t7 = ($l7 === 0);
if ($t7) { break 1; }
if (($addr = $l0 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t8;
$t9 = F580::run($l4);
$t10 = $t9 & 1;
if ($t10) { break 1; }
$t11 = (((($l4 + 4294967292) & 0xFFFFFFFF) & 255) < 3);
if ($t11) { break 1; }
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = ((((__mul32((($l7 & 0xFFFFFFFF)), 104)) + $t12) & 0xFFFFFFFF) + 4294967192) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t13 = ($l7 === 0);
if ($t13) { break 2; }
$t14 = __loadI32((($l0 + 84) & 0xFFFFFFFF));
$l4 = $t14;
$t15 = !(($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t15) { break 4; }
do {
do {
$l4 = ($l5 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l4 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t16 = \ord($__bloodpdfEngineM[$addr]);
$t17 = (($t16 & 6) === 2);
if ($t17) { break 1; }
if (($addr = $l4 + 3087) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t18 = \ord($__bloodpdfEngineM[$addr]);
$t19 = ($t18 === 0);
if ($t19) { break 2; }
} while (false);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$l0 = ($l0 + 4294967192) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
if (($addr = $l0 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t20 = \ord($__bloodpdfEngineM[$addr]);
$t21 = ($t20 + 4294967295) & 0xFFFFFFFF;
if ($t21 === 0) { break 2; } elseif ($t21 === 1) { break 1; } elseif ($t21 === 2) { break 2; } else { break 1; }
} while (false);
$t22 = F563::run($l0, $l1, ($l2 + 1) & 0xFFFFFFFF);
$t23 = F814::run($l6, $t22 & 255);
$l6 = $t23 & 255;
} while (false);
$s0 = $l6;
return $s0;
} while (false);
F48::run(135911643, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(135911643, 60);
throw new \RuntimeException('wasm trap: unreachable');
}
}
