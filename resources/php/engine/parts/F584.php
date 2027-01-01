<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F584 {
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
$l10 = 0.0;
do {
do {
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t1;
$t2 = !(($l3 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
$l4 = 0;
do {
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t3 + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l1 + 3084) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = ($t4 === 2);
if ($t5) { break 1; }
$t6 = F168::run($l1);
$t7 = $t6 & 1;
if ($t7) { break 1; }
$t8 = __loadI64((($l1 + 1936) & 0xFFFFFFFF));
$t9 = ($t8 !== 0);
if ($t9) { break 1; }
$t10 = F546::run($l1);
$t11 = $t10 & 1;
if ($t11) { break 1; }
if (($addr = $l1 + 3038) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
$t13 = $t12;
if ($t13) { break 1; }
if (($addr = $l1 + 2792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t15 = ($t14 < (0.999));
if ($t15) { break 1; }
do {
if (($addr = $l0 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t16 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t16;
$t17 = ($l3 !== 6);
if ($t17) { break 1; }
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t18;
$l6 = 0;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = ((__mul32((($l6 & 0xFFFFFFFF)), 104)) + 102) & 0xFFFFFFFF;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t19 = ($l5 === $l6);
if ($t19) { break 4; }
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t20;
$l3 = ($l4 + $l1) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l1 = ($l1 + 104) & 0xFFFFFFFF;
do {
if (($addr = $l3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t21 = \ord($__bloodpdfEngineM[$addr]);
$t22 = ($t21 + 4294967288) & 0xFFFFFFFF;
if ($t22 === 0) { break 1; } elseif ($t22 === 1) { continue 2; } elseif ($t22 === 2) { break 3; } else { continue 2; }
} while (false);
break;
}
$t23 = __loadI64((((($l4 + $l1) & 0xFFFFFFFF) + 4294967090) & 0xFFFFFFFF) + 40);
$l8 = (\is_int($v64 = $l7 + $t23) ? $v64 : __add64($l7, $t23));
$t24 = !(($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t24) { break 2; }
F45::run(719622922, 55);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
$t25 = ($l8 === 0);
if ($t25) { break 7; }
} while (false);
$l7 = $l8;
continue 2;
} while (false);
break;
}
$s0 = (int)(((1 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)));
return $s0;
} while (false);
$t26 = F580::run($l3);
$l9 = $t26;
$t27 = $l3;
if ($t27) { break 1; }
$t28 = $l9 & 1;
if ($t28) { break 1; }
do {
$t29 = __loadI64((($l0 + 40) & 0xFFFFFFFF));
$l6 = $t29;
$t30 = !((1 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t30) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$t31 = ($l6 !== 0);
if ($t31) { break 1; }
$l4 = 1;
if (($addr = $l0 + 100) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t33 = ($t32 === 0);
if ($t33) { break 1; }
do {
do {
if (($addr = $l1 + 3050) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t34 = \ord($__bloodpdfEngineM[$addr]);
$t35 = ($t34 !== 1);
if ($t35) { break 1; }
if (($addr = $l1 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 2816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t36 * $t37;
break 2;
} while (false);
if (($addr = $l1 + 2816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t38;
} while (false);
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t40;
$t41 = !(($l1 ^ \PHP_INT_MIN) < ($t39 ^ \PHP_INT_MIN));
if ($t41) { break 4; }
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t43 + ((($l1 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l1 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = (int)(($t42 > (($t44 + ($t45 + ($l10 + ($t46 + $t47)))) + (0.5))));
} while (false);
$s0 = $l4;
return $s0;
} while (false);
F48::run(719622922, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(719622922, 67);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(719622922, 122);
throw new \RuntimeException('wasm trap: unreachable');
}
}
