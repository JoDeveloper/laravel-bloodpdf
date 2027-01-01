<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1511 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = ($l0 + 1472) & 0xFFFFFFFF;
$l5 = ((($l3 + 16) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l6 = 2;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l1 === 4294967295);
if ($t0) { break 6; }
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t1;
$l8 = $l1;
$t2 = !(($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t2) { break 2; }
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t3;
$l10 = ($l9 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t4 = __loadI328U((($l10 + 26) & 0xFFFFFFFF));
$t5 = ($t4 !== 1);
if ($t5) { break 6; }
$l11 = 0;
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t6;
$t7 = !(($l8 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t7) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t9 = __loadI32((($t8 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l11 = $t9;
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t10;
$t11 = !(($l11 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t11) { break 3; }
$l14 = 0;
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t12;
$l11 = ($l15 + ((($l11 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l11 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t13 = \ord($__bloodpdfEngineM[$addr]);
$l16 = $t13;
$t14 = ($l16 === 3);
if ($t14) { break 7; }
if (($addr = $l11 + 3008) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t16 = $t15;
if ($t16) { break 7; }
do {
if (($addr = $l0 + 3528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t17;
$t18 = (((int)(($l2 > $l17))) === 0);
if ($t18) { break 1; }
if (($addr = $l11 + 3038) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t19 = \ord($__bloodpdfEngineM[$addr]);
$t20 = ($t19 === 0);
if ($t20) { break 1; }
$t21 = F483::run($l4, $l1, 1248288);
$t22 = $t21 & 1;
if ($t22) { break 1; }
if (($addr = $l11 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5, $t23);
if (($addr = $l11 + 1576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 8, $t24);
if (($addr = $l11 + 1584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 16, $t25);
if (($addr = $l11 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 32, $t26);
if (($addr = $l11 + 1480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 24, $t27);
if (($addr = $l11 + 1472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 16, $t28);
$l1 = ($l3 + 16) & 0xFFFFFFFF;
$l8 = 2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t29 = ($l8 === 0);
if ($t29) { break 2; }
F508::run($l3, $l1, -1.0);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (($t31 !== 1)) ? $l6 : ((($l17 >= $t30)) ? 1 : $l6);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l10) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t32;
if (($addr = $l11 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t33 = \ord($__bloodpdfEngineM[$addr]);
$l10 = $t33;
$t34 = ($l10 > 9);
if ($t34) { continue 1; }
$t35 = ((((1 << ($l10 & 31)) & 0xFFFFFFFF) & 680) === 0);
if ($t35) { continue 1; }
if (($addr = $l11 + 3087) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t36 = \ord($__bloodpdfEngineM[$addr]);
$t37 = $t36;
if ($t37) { continue 1; }
$t38 = ($l16 === 2);
if ($t38) { continue 1; }
$t39 = ($l1 === 4294967295);
if ($t39) { break 7; }
$l8 = $l1;
$t40 = !(($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t40) { break 4; }
$t41 = __loadI328U((((($l9 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$t42 = ($t41 !== 1);
if ($t42) { break 7; }
$l11 = 0;
do {
$t43 = !(($l8 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t43) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t45 = __loadI32((($t44 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l11 = $t45;
} while (false);
$t46 = !(($l11 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t46) { break 5; }
$t47 = __loadI328U((((($l15 + ((($l11 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF));
$t48 = (($t47 & 28) === 4);
if ($t48) { continue 1; }
break;
}
$l14 = 0;
break 6;
} while (false);
F48::run(504356525, 12);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(504356525, 21);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1977014698, 7);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1977014698, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l14 = $l6;
} while (false);
$__bloodpdfEngineG0 = ($l3 + 64) & 0xFFFFFFFF;
return $l14;
}
}
