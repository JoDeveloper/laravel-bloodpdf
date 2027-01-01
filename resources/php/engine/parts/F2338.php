<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2338 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
do {
do {
if (($addr = $l0 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 !== 10);
if ($t1) { break 1; }
if (($addr = $l0 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t3 = ($t2 !== 4294967295);
if ($t3) { break 1; }
if (($addr = $l0 + 100) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t5 = $t4;
if ($t5) { break 1; }
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t6;
if (($addr = $l0 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t7;
$t8 = !(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t8) { break 2; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t9;
$l1 = ($l4 + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t10 = F2340::run($l1);
$t11 = (($t10 & 1) === 0);
if ($t11) { break 1; }
if (($addr = $l1 + 2696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t13 = ($t12 > (0.0));
if ($t13) { break 1; }
if (($addr = $l1 + 2712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t15 = ($t14 > (0.0));
if ($t15) { break 1; }
if (($addr = $l1 + 2728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t17 = ($t16 > (0.0));
if ($t17) { break 1; }
if (($addr = $l1 + 2744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t19 = ($t18 > (0.0));
if ($t19) { break 1; }
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = (\is_int($v64 = $t20 + 1) ? $v64 : __add64($t20, 1));
$l3 = 84;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$t21 = (((int)(($l5 === 0))) === 0);
if ($t21) { break 1; }
$s0 = 1;
return $s0;
} while (false);
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t22 + $l3) & 0xFFFFFFFF;
$t23 = __loadI328U((($l1 + 18) & 0xFFFFFFFF));
$t24 = ($t23 !== 11);
if ($t24) { break 2; }
$t25 = __loadI64((($l1 + 4294967252) & 0xFFFFFFFF));
$t26 = ($t25 !== 0);
if ($t26) { break 2; }
$t27 = __loadI32((($l1 + 8) & 0xFFFFFFFF));
$t28 = ($t27 !== 4294967295);
if ($t28) { break 2; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t29;
$t30 = !(($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t30) { break 4; }
$l1 = ($l4 + ((($l1 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t31 = F2340::run($l1);
$t32 = (($t31 & 1) === 0);
if ($t32) { break 2; }
if (($addr = $l1 + 3079) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t33 = \ord($__bloodpdfEngineM[$addr]);
$t34 = ($t33 === 0);
if ($t34) { break 2; }
$t35 = F152::run($l1);
$t36 = $t35 & 1;
if ($t36) { break 2; }
$t37 = F2345::run(($l1 + 2696) & 0xFFFFFFFF);
$t38 = (($t37 & 1) === 0);
if ($t38) { break 2; }
$t39 = F2345::run(($l1 + 2712) & 0xFFFFFFFF);
$t40 = (($t39 & 1) === 0);
if ($t40) { break 2; }
$t41 = F2345::run(($l1 + 2728) & 0xFFFFFFFF);
$t42 = (($t41 & 1) === 0);
if ($t42) { break 2; }
$l3 = ($l3 + 104) & 0xFFFFFFFF;
$t43 = F2345::run(($l1 + 2744) & 0xFFFFFFFF);
$t44 = $t43 & 1;
if ($t44) { continue 1; }
break;
}
} while (false);
$s0 = 0;
return $s0;
} while (false);
F48::run(2130054344, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2130054344, 88);
throw new \RuntimeException('wasm trap: unreachable');
}
}
