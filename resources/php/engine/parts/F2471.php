<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2471 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l4 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = ($l4 + 80) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
if (($addr = $l2 + 364) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = ($t0 + 1) & 0xFFFFFFFF;
$t1 = ($l6 === 0);
if ($t1) { break 1; }
__storeI32($l2 + 364, $l6);
F873::run(($l4 + 24) & 0xFFFFFFFF, $l0, $l1);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t2;
__storeI64($l4 + 64, $l7);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 56, $t3);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 48, $t4);
F1744::run($l4, ($l4 + 48) & 0xFFFFFFFF);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t5;
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t6;
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t7;
do {
$t8 = ($l7 < 1);
if ($t8) { break 1; }
F64::run(($l4 + 48) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 108, 0);
__storeI32($l4 + 104, $l10);
__storeI64($l4 + 120, $l8);
__storeI64($l4 + 112, $l9);
do {
do {
do {
do {
do {
$l11 = (int)(($l8 < -6917529027641081856));
$l9 = ($l11) ? (((($l8 >> 56) & 255)) & 31) : $l9;
$t9 = ($l9 !== 4);
if ($t9) { break 1; }
$t10 = __loadI32((($l11) ? (($l4 + 104) & 0xFFFFFFFF) : $l10));
$t11 = ($t10 === 1954047348);
if ($t11) { break 3; }
$t12 = ($l6 > 65536);
if ($t12) { break 3; }
$t13 = ($l3 > 16);
if ($t13) { break 2; }
break 7;
} while (false);
$t14 = ($l6 > 65536);
if ($t14) { break 2; }
$t15 = ($l3 <= 16);
if ($t15) { break 4; }
} while (false);
$l1 = 0;
$t16 = ($l8 >= 1);
if ($t16) { break 2; }
break 8;
} while (false);
$l1 = 1;
$t17 = ($l8 < 1);
if ($t17) { break 7; }
} while (false);
F64::run(($l4 + 104) & 0xFFFFFFFF);
break 6;
} while (false);
$t18 = ($l9 !== 3);
if ($t18) { break 2; }
$t19 = F21::run(($l11) ? (($l4 + 104) & 0xFFFFFFFF) : $l10, 1057758, 3);
$l6 = (int)(($t19 === 0));
break 3;
} while (false);
F45::run(1746388189, 4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = 0;
} while (false);
do {
$t20 = ($l8 < 1);
if ($t20) { break 1; }
F64::run(($l4 + 104) & 0xFFFFFFFF);
} while (false);
do {
$t21 = ($l6 === 0);
if ($t21) { break 1; }
F1918::run(($l4 + 72) & 0xFFFFFFFF, $l0, $l1);
$l1 = 0;
if (($addr = $l4 + 72) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t22 = \ord($__bloodpdfEngineM[$addr]);
$t23 = ($t22 === 0);
if ($t23) { break 3; }
if (($addr = $l4 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t24;
$t25 = F1564::run($l0, $l2, 0, $l5);
$l8 = $t25;
do {
$t26 = ($l9 < 1);
if ($t26) { break 1; }
F64::run($l5);
} while (false);
$t27 = (($l8 & 255) !== 1);
if ($t27) { break 3; }
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l1 = (((($l8 >> 32) & 4294967295)) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
$l6 = 4294967295;
do {
if (($addr = $l0 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t28;
$t29 = !(($l1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t29) { break 1; }
if (($addr = $l0 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t31 = __loadI32((((($t30 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l6 = $t31;
} while (false);
$l10 = ($l3 + 1) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t32 = ($l6 !== 4294967295);
if ($t32) { break 1; }
$l1 = 0;
break 3;
} while (false);
do {
$t33 = !(($l6 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t33) { break 1; }
do {
if (($addr = $l0 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = ($t34 + ((($l6 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t35 = __loadI328U((($l3 + 26) & 0xFFFFFFFF));
$t36 = ($t35 !== 1);
if ($t36) { break 1; }
$l1 = 1;
$t37 = F2471::run($l0, $l6, $l2, $l10);
$t38 = $t37 & 1;
if ($t38) { break 4; }
} while (false);
$t39 = __loadI32((($l3 + 8) & 0xFFFFFFFF));
$l6 = $t39;
continue 2;
} while (false);
break;
}
F48::run(1746388189, 74);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l4 + 128) & 0xFFFFFFFF;
return $l1;
}
}
