<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1167 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F1168::run(($l3 + 168) & 0xFFFFFFFF, $l1, $l2);
$l4 = 0;
do {
if (($addr = $l3 + 168) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
if (($addr = $l3 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t2;
if (($addr = $l3 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t3;
$l7 = ($l1 + 1472) & 0xFFFFFFFF;
F482::run(($l3 + 64) & 0xFFFFFFFF, $l7, $l2);
$l8 = 0.0;
$l2 = 0;
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t4;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = (($l9 & 255) !== 1);
if ($t5) { break 3; }
$t6 = ($l2 > 63);
if ($t6) { break 3; }
do {
$l9 = (($l9 >> 32) & 4294967295);
if (($addr = $l1 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t8 = !(($l9 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN));
if ($t8) { break 1; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
do {
if (($addr = $l1 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = ($l9 & 0xFFFFFFFF);
$t10 = __loadI328U((((($t9 + ((($l4 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$t11 = ($t10 === 1);
if ($t11) { break 1; }
F482::run(($l3 + 48) & 0xFFFFFFFF, $l7, $l4);
if (($addr = $l3 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t12;
continue 3;
} while (false);
F873::run(($l3 + 24) & 0xFFFFFFFF, $l7, $l4);
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t13;
__storeI64($l3 + 160, $l10);
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t14;
__storeI64($l3 + 152, $l11);
if (($addr = $l3 + 28) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l3 + 148, $t15);
if (($addr = $l3 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t16;
__storeI32($l3 + 144, $l12);
do {
$l13 = (int)(($l10 < -6917529027641081856));
$l14 = (int)(((($l13) ? (((($l10 >> 56) & 255)) & 31) : $l11) !== 4));
$t17 = $l14;
if ($t17) { break 1; }
$t18 = __loadI32((($l13) ? (($l3 + 144) & 0xFFFFFFFF) : $l12));
$t19 = ($t18 !== 1819112552);
if ($t19) { break 1; }
$t20 = ($l10 < 1);
if ($t20) { break 5; }
F64::run(($l3 + 144) & 0xFFFFFFFF);
break 5;
} while (false);
$l15 = 0;
do {
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t22 = !(($l9 ^ \PHP_INT_MIN) < ($t21 ^ \PHP_INT_MIN));
if ($t22) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t24 = __loadI32((($t23 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $t24;
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t26 = !(($l15 ^ \PHP_INT_MIN) < ($t25 ^ \PHP_INT_MIN));
if ($t26) { break 3; }
do {
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = ($t27 + ((($l15 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t28 = __loadI328U((($l15 + 1464) & 0xFFFFFFFF));
$t29 = ($t28 === 0);
if ($t29) { break 1; }
$l4 = 0;
$t30 = ($l10 < 1);
if ($t30) { break 6; }
F64::run(($l3 + 144) & 0xFFFFFFFF);
break 6;
} while (false);
F143::run(($l3 + 112) & 0xFFFFFFFF, $l15);
F142::run(($l3 + 80) & 0xFFFFFFFF, $l15, $l6);
$l16 = 0.0;
$l17 = 0.0;
do {
$t31 = __loadI328U((($l15 + 1680) & 0xFFFFFFFF));
$t32 = ($t31 === 0);
if ($t32) { break 1; }
$t33 = F252::run(($l15 + 1664) & 0xFFFFFFFF, $l6);
$l17 = $t33;
} while (false);
do {
$t34 = __loadI328U((($l15 + 1632) & 0xFFFFFFFF));
$t35 = ($t34 === 0);
if ($t35) { break 1; }
$t36 = F252::run(($l15 + 1616) & 0xFFFFFFFF, $l6);
$l16 = $t36;
} while (false);
if (($addr = $l3 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = ((($l8 + $t37) + $t38) + $t39) + $t40;
$l15 = 0;
do {
$t41 = $l14;
if ($t41) { break 1; }
$t42 = __loadI32((($l13) ? (($l3 + 144) & 0xFFFFFFFF) : $l12));
$l15 = (int)(($t42 === 2036625250));
} while (false);
$l8 = $l17 + $l8;
do {
$t43 = ($l10 < 1);
if ($t43) { break 1; }
F64::run(($l3 + 144) & 0xFFFFFFFF);
} while (false);
$l8 = $l16 + $l8;
$t44 = $l15;
if ($t44) { break 4; }
F482::run(($l3 + 8) & 0xFFFFFFFF, $l7, $l4);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t45;
continue 2;
} while (false);
break;
}
F48::run(2046134473, 32);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2046134473, 68);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l16 = 1.0;
do {
$l6 = $l6 - $l8;
$t46 = ($l6 < (1.0));
if ($t46) { break 1; }
$t47 = ($l6 != $l6);
if ($t47) { break 1; }
$l16 = $l6;
$t48 = ($l6 != (1.0));
if ($t48) { break 1; }
$l16 = 1.0;
} while (false);
__storeF64($l0 + 16, $l5);
__storeF64($l0 + 8, $l16);
$l4 = 1;
} while (false);
__storeI328($l0, $l4);
$__bloodpdfEngineG0 = ($l3 + 192) & 0xFFFFFFFF;
}
}
