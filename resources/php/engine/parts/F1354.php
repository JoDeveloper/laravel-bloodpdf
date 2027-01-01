<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1354 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
if (($addr = $l0 + 3596) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
do {
do {
$t1 = __loadI64((($l1 + 2392) & 0xFFFFFFFF));
$l5 = $t1;
$t2 = __loadI64((($l1 + 2440) & 0xFFFFFFFF));
$l6 = $t2;
$t3 = (($l5 | $l6) !== 0);
if ($t3) { break 1; }
$l6 = 0;
$t4 = __loadI64((($l1 + 2416) & 0xFFFFFFFF));
$t5 = ($t4 === 0);
if ($t5) { break 2; }
} while (false);
if (($addr = $l1 + 2384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 2432) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 2408) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 2416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t9;
F939::run($l0, (($l5 === 0)) ? 1298688 : $t6, $l5, (($l6 === 0)) ? 1298688 : $t7, $l6, (($l7 === 0)) ? 1298688 : $t8, $l7, $l4);
} while (false);
do {
do {
$l1 = ($l4 + 1) & 0xFFFFFFFF;
$t10 = ($l1 === 0);
if ($t10) { break 1; }
__storeI32($l0 + 3596, $l1);
do {
if (($addr = $l0 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t12 = ($t11 === 0);
if ($t12) { break 1; }
F880::run(($l3 + 8) & 0xFFFFFFFF, $l0, $l2);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t13;
$t14 = (($l6 & 255) !== 1);
if ($t14) { break 1; }
$l6 = (($l6 >> 32) & 4294967295);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t16 = !(($l6 ^ \PHP_INT_MIN) < ($t15 ^ \PHP_INT_MIN));
if ($t16) { break 3; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = ($t17 + (__mul32((($l6 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF;
if (($addr = $l2 + 3086) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t18 = \ord($__bloodpdfEngineM[$addr]);
$t19 = ($t18 === 0);
if ($t19) { break 1; }
if (($addr = $l2 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t20 = \ord($__bloodpdfEngineM[$addr]);
$t21 = ($t20 === 20);
if ($t21) { break 1; }
do {
$t22 = __loadI64((($l2 + 2392) & 0xFFFFFFFF));
$t23 = ($t22 !== 0);
if ($t23) { break 1; }
$t24 = __loadI64((($l2 + 2440) & 0xFFFFFFFF));
$t25 = ($t24 !== 0);
if ($t25) { break 1; }
$t26 = __loadI64((($l2 + 2416) & 0xFFFFFFFF));
$t27 = ($t26 === 0);
if ($t27) { break 2; }
} while (false);
$l8 = ($l2 + 2384) & 0xFFFFFFFF;
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 88, $t28);
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 80, $t29);
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 72, $t30);
F1374::run(($l3 + 72) & 0xFFFFFFFF);
if (($addr = $l2 + 2448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 64, $t31);
if (($addr = $l2 + 2440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 56, $t32);
if (($addr = $l2 + 2432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 48, $t33);
F1374::run(($l3 + 48) & 0xFFFFFFFF);
if (($addr = $l2 + 2424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 40, $t34);
if (($addr = $l2 + 2416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 32, $t35);
if (($addr = $l2 + 2408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 24, $t36);
F1374::run(($l3 + 24) & 0xFFFFFFFF);
if (($addr = $l3 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t37;
if (($addr = $l3 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t38;
if (($addr = $l3 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t39;
if (($addr = $l3 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t40;
if (($addr = $l3 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t41;
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t42;
F939::run($l0, (($l6 === 0)) ? 1298688 : $l2, $l6, (($l5 === 0)) ? 1298688 : $l8, $l5, (($l7 === 0)) ? 1298688 : $l9, $l7, $l1);
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1095::run($l9, $l7, $t43);
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1095::run($l8, $l5, $t44);
if (($addr = $l3 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1095::run($l2, $l6, $t45);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 96) & 0xFFFFFFFF;
$s0 = $l4;
return $s0;
} while (false);
F45::run(1655539833, 35);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1655539833, 51);
throw new \RuntimeException('wasm trap: unreachable');
}
}
