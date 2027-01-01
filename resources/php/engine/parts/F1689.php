<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1689 {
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
do {
do {
if (($addr = $l0 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
$t1 = !(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
$l4 = 0;
$l1 = ($l1 + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l1 + 3095) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = $t2;
if ($t3) { break 3; }
if (($addr = $l1 + 3084) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = ($t4 === 2);
if ($t5) { break 3; }
$t6 = F168::run($l1);
$t7 = $t6 & 1;
if ($t7) { break 3; }
if (($addr = $l1 + 3038) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$t9 = $t8;
if ($t9) { break 3; }
do {
if (($addr = $l0 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t10;
$t11 = ($l3 === 0);
if ($t11) { break 1; }
$t12 = ($l3 !== 6);
if ($t12) { break 4; }
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t13;
$l2 = 0;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = ((__mul32((($l2 & 0xFFFFFFFF)), 104)) + 102) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t14 = ($l5 === $l2);
if ($t14) { break 7; }
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t15;
$l1 = ($l3 + $l4) & 0xFFFFFFFF;
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
$l4 = ($l4 + 104) & 0xFFFFFFFF;
do {
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t16 = \ord($__bloodpdfEngineM[$addr]);
$t17 = ($t16 + 4294967288) & 0xFFFFFFFF;
if ($t17 === 0) { break 1; } elseif ($t17 === 1) { continue 2; } elseif ($t17 === 2) { break 3; } else { continue 2; }
} while (false);
break;
}
$t18 = __loadI64((((($l3 + $l4) & 0xFFFFFFFF) + 4294967090) & 0xFFFFFFFF) + 40);
$l7 = (\is_int($v64 = $l6 + $t18) ? $v64 : __add64($l6, $t18));
$t19 = !(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t19) { break 2; }
F45::run(772307136, 44);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$t20 = ($l7 === 0);
if ($t20) { break 7; }
} while (false);
$l6 = $l7;
continue 1;
}
} while (false);
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t21;
$t22 = (($l2 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t22) { break 3; }
do {
$t23 = F1692::run($l0);
$t24 = (($t23 & 1) === 0);
if ($t24) { break 1; }
if (($addr = $l1 + 3000) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t25;
if (($addr = $l1 + 2996) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t27 = ((($l0 > 1)) ? $l0 : 1);
$l0 = $t26;
$t28 = __ltu64($l2, (__add64($t27, (((($l0 > 1)) ? $l0 : 1)))));
if ($t28) { break 4; }
} while (false);
$s0 = 1;
return $s0;
} while (false);
F48::run(772307136, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = (int)(((1 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)));
} while (false);
$s0 = $l4;
return $s0;
} while (false);
F45::run(772307136, 56);
throw new \RuntimeException('wasm trap: unreachable');
}
}
