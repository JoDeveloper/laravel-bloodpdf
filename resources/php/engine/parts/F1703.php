<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1703 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
do {
do {
$t0 = ($l5 > 255);
if ($t0) { break 1; }
$l0 = ($l0 + 92) & 0xFFFFFFFF;
$l6 = ($l5 + 1) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l1 === 0);
if ($t1) { break 2; }
$l7 = 1;
do {
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t2;
$t3 = ($l5 === 4294967295);
if ($t3) { break 1; }
$t4 = !(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
$t5 = __loadI32((((($l3 + ((($l5 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF));
$l7 = (int)(($t5 === 2294967296));
} while (false);
do {
if (($addr = $l2 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t7 = __loadI32((($l0 + 4294967288) & 0xFFFFFFFF));
$l8 = $t7;
$t8 = !(($l8 ^ \PHP_INT_MIN) < ($t6 ^ \PHP_INT_MIN));
if ($t8) { break 1; }
$l5 = 1;
$t9 = ($l7 === 0);
if ($t9) { break 4; }
do {
if (($addr = $l2 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($t10 + ((($l8 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t11 = __loadI328U((($l7 + 3036) & 0xFFFFFFFF));
$l8 = $t11;
$t12 = ($l8 > 4);
if ($t12) { break 1; }
$t13 = ((1 << ($l8 & 31)) & 0xFFFFFFFF) & 22;
if ($t13) { break 5; }
} while (false);
if (($addr = $l7 + 3087) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t14 = \ord($__bloodpdfEngineM[$addr]);
$t15 = $t14;
if ($t15) { break 4; }
$l5 = 1;
$t16 = F1668::run($l7, 2294967296);
$t17 = $t16 & 1;
if ($t17) { break 4; }
do {
$t18 = __loadI64((($l0 + 4294967244) & 0xFFFFFFFF));
$l9 = $t18;
$t19 = ($l9 === 0);
if ($t19) { break 1; }
$l5 = 1;
$t20 = __loadI32((($l0 + 4294967236) & 0xFFFFFFFF));
$t21 = F1703::run($t20, $l9, $l2, $l3, $l4, $l6);
$t22 = $t21 & 1;
if ($t22) { break 5; }
} while (false);
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : __add64($l1, -1));
$l0 = ($l0 + 104) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(580638055, 21);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = 0;
} while (false);
return $l5;
}
}
