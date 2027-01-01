<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F625 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0;
$l8 = 0;
$l4 = 0;
do {
$t0 = ($l3 > 15);
if ($t0) { break 1; }
$t1 = F608::run($l0, $l2);
$t2 = (($t1 & 1) === 0);
if ($t2) { break 1; }
$l5 = ($l3 + 1) & 0xFFFFFFFF;
$l6 = $l1 + (0.02);
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t3;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t4 = (((int)(($l7 === 0))) === 0);
if ($t4) { break 1; }
$s0 = 0;
return $s0;
} while (false);
do {
if (($addr = $l2 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = ($t6 + $l3) & 0xFFFFFFFF;
$t7 = __loadI32((($l8 + 84) & 0xFFFFFFFF));
$l4 = $t7;
$t8 = !(($l4 ^ \PHP_INT_MIN) < ($t5 ^ \PHP_INT_MIN));
if ($t8) { break 1; }
do {
if (($addr = $l2 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t10 = __loadI328U((((($t9 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF));
$t11 = (($t10 & 6) === 2);
if ($t11) { break 1; }
do {
if (($addr = $l0 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
$t13 = ($t12 !== 5);
if ($t13) { break 1; }
$t14 = __loadF64((($l8 + 8) & 0xFFFFFFFF));
$t15 = __loadF64((($l8 + 24) & 0xFFFFFFFF));
$t16 = (((int)((($t14 + $t15) > $l6))) === 0);
if ($t16) { break 1; }
$l4 = 1;
break 5;
} while (false);
$l4 = 1;
$t17 = F625::run($l8, $l1, $l2, $l5);
$t18 = $t17 & 1;
if ($t18) { break 4; }
} while (false);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$l3 = ($l3 + 104) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(1978034899, 17);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l4;
}
}
