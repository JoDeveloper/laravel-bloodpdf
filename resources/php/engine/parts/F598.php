<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F598 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l3 = 16;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = 0;
$t0 = ($l3 === 0);
if ($t0) { break 2; }
if (($addr = $l0 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t1;
$t2 = F580::run($l5);
$t3 = $t2 & 1;
if ($t3) { break 2; }
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t5;
$t6 = !(($l6 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN));
if ($t6) { break 3; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = ($t7 + ((($l6 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l6 + 3084) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$t9 = ($t8 === 2);
if ($t9) { break 2; }
$t10 = F168::run($l6);
$t11 = $t10 & 1;
if ($t11) { break 2; }
$t12 = __loadI64((($l6 + 1936) & 0xFFFFFFFF));
$t13 = ($t12 !== 0);
if ($t13) { break 2; }
$t14 = F546::run($l6);
$t15 = $t14 & 1;
if ($t15) { break 2; }
if (($addr = $l6 + 2792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t17 = ($t16 < (0.999));
if ($t17) { break 2; }
do {
if (($addr = $l6 + 3038) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t18 = \ord($__bloodpdfEngineM[$addr]);
$t19 = ($t18 === 0);
if ($t19) { break 1; }
$t20 = F573::run($l0, $l1, ($l6 + 2336) & 0xFFFFFFFF);
$t21 = $t20 & 1;
if ($t21) { break 3; }
} while (false);
$l4 = 1;
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t22;
$t23 = ((1 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t23) { break 2; }
do {
$t24 = ($l7 !== 1);
if ($t24) { break 1; }
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t25;
continue 2;
} while (false);
break;
}
do {
$t26 = $l5 & 255;
if ($t26) { break 1; }
if (($addr = $l0 + 100) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t28 = ($t27 === 0);
if ($t28) { break 2; }
do {
do {
if (($addr = $l6 + 3050) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t29 = \ord($__bloodpdfEngineM[$addr]);
$t30 = ($t29 !== 1);
if ($t30) { break 1; }
if (($addr = $l6 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 2816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t31 * $t32;
break 2;
} while (false);
if (($addr = $l6 + 2816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t33;
} while (false);
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t35;
$t36 = !(($l6 ^ \PHP_INT_MIN) < ($t34 ^ \PHP_INT_MIN));
if ($t36) { break 4; }
$l4 = 1;
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = ($t38 + ((($l6 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l6 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t43 = ($t37 > (($t39 + ($t40 + ($l8 + ($t41 + $t42)))) + (0.5)));
if ($t43) { break 2; }
} while (false);
$l4 = 0;
} while (false);
$s0 = $l4;
return $s0;
} while (false);
F48::run(2034518449, 13);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2034518449, 108);
throw new \RuntimeException('wasm trap: unreachable');
}
}
