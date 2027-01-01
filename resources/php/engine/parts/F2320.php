<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2320 {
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
do {
do {
$t0 = ($l2 >= 4);
if ($t0) { break 1; }
$l3 = 4294967295;
do {
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1;
$t2 = !(($l1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t4 = __loadI32((((($t3 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l3 = $t4;
} while (false);
$l5 = ($l2 + 1) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l3 === 4294967295);
if ($t5) { break 3; }
do {
$l6 = $l3;
$t6 = !(($l6 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t6) { break 1; }
do {
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t7 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t8 = __loadI328U((($l1 + 26) & 0xFFFFFFFF));
$t9 = ($t8 !== 1);
if ($t9) { break 1; }
$l2 = 0;
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t11 = !(($l6 ^ \PHP_INT_MIN) < ($t10 ^ \PHP_INT_MIN));
if ($t11) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t13 = __loadI32((($t12 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l2 = $t13;
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t15 = !(($l2 ^ \PHP_INT_MIN) < ($t14 ^ \PHP_INT_MIN));
if ($t15) { break 4; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = ($t16 + ((($l2 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l2 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t17 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t17;
$t18 = ($l7 === 20);
if ($t18) { break 1; }
$l8 = 1;
$t19 = __loadI328U((($l2 + 1488) & 0xFFFFFFFF));
$l9 = $t19;
$t20 = ($l9 === 2);
if ($t20) { break 6; }
do {
$t21 = ($l9 !== 3);
if ($t21) { break 1; }
$t22 = __loadF64((($l2 + 1480) & 0xFFFFFFFF));
$t23 = ($t22 != (0.0));
if ($t23) { break 7; }
} while (false);
$t24 = __loadI328U((($l2 + 1560) & 0xFFFFFFFF));
$l9 = $t24;
$t25 = ($l9 === 2);
if ($t25) { break 6; }
do {
$t26 = ($l9 !== 3);
if ($t26) { break 1; }
$t27 = __loadF64((($l2 + 1552) & 0xFFFFFFFF));
$t28 = ($t27 != (0.0));
if ($t28) { break 7; }
} while (false);
$t29 = __loadI328U((($l2 + 1584) & 0xFFFFFFFF));
$l9 = $t29;
$t30 = ($l9 === 2);
if ($t30) { break 6; }
do {
$t31 = ($l9 !== 3);
if ($t31) { break 1; }
$t32 = __loadF64((($l2 + 1576) & 0xFFFFFFFF));
$t33 = ($t32 != (0.0));
if ($t33) { break 7; }
} while (false);
if (($addr = $l2 + 336) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t34 = \ord($__bloodpdfEngineM[$addr]);
$t35 = $t34;
if ($t35) { break 6; }
if (($addr = $l2 + 1336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t37 = ($t36 !== 0);
if ($t37) { break 6; }
$t38 = (($l7 & 28) === 4);
if ($t38) { break 6; }
if (($addr = $l2 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t39 = \ord($__bloodpdfEngineM[$addr]);
$t40 = ($t39 === 2);
if ($t40) { break 6; }
$l8 = 1;
$t41 = F2320::run($l0, $l3, $l5);
$t42 = $t41 & 1;
if ($t42) { break 6; }
} while (false);
$t43 = __loadI32((($l1 + 8) & 0xFFFFFFFF));
$l3 = $t43;
continue 2;
} while (false);
break;
}
F48::run(1202441065, 22);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1202441065, 31);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = 0;
} while (false);
return $l8;
}
}
