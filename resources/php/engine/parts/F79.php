<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F79 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
do {
do {
do {
do {
do {
$t0 = ($l1 > 127);
if ($t0) { break 1; }
$t1 = __loadI64((($l0 + 384) & 0xFFFFFFFF));
$l2 = $t1;
$t2 = ($l2 === 0);
if ($t2) { break 1; }
$t3 = !(($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t3) { break 2; }
if (($addr = $l0 + 376) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t5 = __loadI3216U((($t4 + (($l1 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l3 = $t5;
break 5;
} while (false);
do {
do {
do {
$t6 = (($l1 & 4294967040) !== 1536);
if ($t6) { break 1; }
$t7 = __loadI64((($l0 + 432) & 0xFFFFFFFF));
$l2 = $t7;
$t8 = ($l2 === 0);
if ($t8) { break 5; }
$l1 = ($l1 + 4294965760) & 0xFFFFFFFF;
$t9 = !(($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t9) { break 2; }
if (($addr = $l0 + 424) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t11 = __loadI3216U((($t10 + (($l1 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$s0 = $t11;
return $s0;
} while (false);
$t12 = ($l1 > 255);
if ($t12) { break 4; }
do {
$t13 = __loadI64((($l0 + 456) & 0xFFFFFFFF));
$l2 = $t13;
$t14 = (((int)(($l2 === 0))) === 0);
if ($t14) { break 1; }
$l4 = 1;
break 6;
} while (false);
$l1 = ($l1 + 4294967168) & 0xFFFFFFFF;
$t15 = !(($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t15) { break 2; }
if (($addr = $l0 + 448) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t17 = __loadI3216U((($t16 + (($l1 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$s0 = $t17;
return $s0;
} while (false);
F48::run(1987815410, 31);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1987815410, 49);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1987815410, 11);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = 0;
} while (false);
do {
do {
do {
$t18 = __loadI64((($l0 + 168) & 0xFFFFFFFF));
$l5 = $t18;
$t19 = ($l5 === 0);
if ($t19) { break 1; }
$l2 = 0;
$l6 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t20 = (($l2 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t20) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$l7 = __add64((__shru64(((\is_int($v64 = $l6 - $l2) ? $v64 : __sub64($l6, $l2))), 1)), $l2);
$t21 = !(($l7 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t21) { break 3; }
do {
if (($addr = $l0 + 160) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = ($t22 + (__mul32((($l7 & 0xFFFFFFFF)), 12))) & 0xFFFFFFFF;
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t23;
$t24 = ($l1 >= $l4);
if ($t24) { break 1; }
$l6 = $l7;
continue 2;
} while (false);
do {
if (($addr = $l3 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t26 = ($l1 <= $t25);
if ($t26) { break 1; }
$l2 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
continue 2;
} while (false);
break;
}
$t27 = __loadI6432U($l3 + 8);
$l2 = __add64($t27, ((($l1 - $l4) & 0xFFFFFFFF)));
$t28 = __loadI6416U($l0 + 772);
$s0 = ((($l2 ^ \PHP_INT_MIN) < ($t28 ^ \PHP_INT_MIN))) ? (($l2 & 0xFFFFFFFF)) : 0;
return $s0;
} while (false);
do {
$t29 = ($l1 > 65535);
if ($t29) { break 1; }
$t30 = __loadI64((($l0 + 144) & 0xFFFFFFFF));
$l5 = $t30;
$t31 = ($l5 === 0);
if ($t31) { break 1; }
$l2 = 0;
$l4 = $l1 & 65535;
$l6 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l3 = 0;
$t32 = !(($l2 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t32) { break 5; }
$l7 = __add64((__shru64(((\is_int($v64 = $l6 - $l2) ? $v64 : __sub64($l6, $l2))), 1)), $l2);
$t33 = !(($l7 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t33) { break 4; }
do {
if (($addr = $l0 + 136) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = ($t34 + (__mul32((($l7 & 0xFFFFFFFF)), 12))) & 0xFFFFFFFF;
if (($addr = $l8 + 6) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t36 = ($t35 >= $l4);
if ($t36) { break 1; }
$l2 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
continue 2;
} while (false);
$l6 = $l7;
if (($addr = $l8 + 4) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l9 = $t37;
$t38 = ($l9 > $l4);
if ($t38) { continue 1; }
break;
}
if (($addr = $l8 + 8) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l4 = $t39;
do {
$t40 = __loadI6416U($l8 + 10);
$l2 = $t40;
$t41 = ($l2 !== 0);
if ($t41) { break 1; }
$l1 = ($l4 + $l1) & 0xFFFFFFFF;
if (($addr = $l0 + 772) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$s0 = ((($l1 & 65535) < $t42)) ? $l1 : 0;
return $s0;
} while (false);
$t43 = __loadI6432U($l8);
$l2 = __add64((__add64(((((($l1 - $l9) & 0xFFFFFFFF)) & 65535) << (1 & 63)), $t43)), $l2);
do {
do {
if (($addr = $l0 + 744) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t44;
$t45 = ($l1 === 0);
if ($t45) { break 1; }
$l7 = $l1;
break 2;
} while (false);
if (($addr = $l0 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t46;
} while (false);
$t47 = __ltu64($l7, ((\is_int($v64 = $l2 + 2) ? $v64 : __add64($l2, 2))));
if ($t47) { break 4; }
if (($addr = $l0 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t49;
$t50 = F256::run((($l7 === 0)) ? 1298688 : $t48, $l7, $l2);
$l1 = $t50;
$t51 = (($l1 & 65535) === 0);
if ($t51) { break 4; }
$l1 = ($l1 + $l4) & 0xFFFFFFFF;
if (($addr = $l0 + 772) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$s0 = ((($l1 & 65535) < $t52)) ? $l1 : 0;
return $s0;
} while (false);
$l3 = 0;
$t53 = ($l4 === 0);
if ($t53) { break 3; }
if (($addr = $l0 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t55 = ($t54 !== 256);
if ($t55) { break 3; }
if (($addr = $l0 + 184) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t57 = __loadI328U((($t56 + $l1) & 0xFFFFFFFF));
$s0 = $t57;
return $s0;
} while (false);
F48::run(1987815410, 83);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1987815410, 165);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l3;
}
}
