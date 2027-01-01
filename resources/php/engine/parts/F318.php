<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F318 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l5 = ($__bloodpdfEngineG0 - 656) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = ($l1 + 1472) & 0xFFFFFFFF;
F482::run($l5, $l6, $l3);
$l7 = 0;
do {
do {
do {
do {
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t0;
$t1 = (($l8 & 255) !== 1);
if ($t1) { break 1; }
$l7 = $l8 & -4294967295;
$t2 = F483::run($l6, (((($l8 >> 32) & 4294967295)) & 0xFFFFFFFF), 1248024);
$l8 = ($t2 & 1) ? $l7 : 0;
$t3 = (((int)((($l8 & 1) === 0))) === 0);
if ($t3) { break 2; }
$l7 = $l8;
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t5;
$t6 = (($l3 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN));
if ($t6) { break 2; }
F48::run(1241537793, 35);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = 0;
do {
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = (($l8 >> 32) & 4294967295);
$t8 = !(($l8 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN));
if ($t8) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t10 = __loadI32((($t9 + (((($l8 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l3 = $t10;
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t12 = !(($l3 ^ \PHP_INT_MIN) < ($t11 ^ \PHP_INT_MIN));
if ($t12) { break 2; }
} while (false);
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t14 = __loadI328U((((($t13 + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF));
$l9 = $t14;
if (($addr = $l4 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F110::run(($l5 + 624) & 0xFFFFFFFF, $t15, ($l1 + 2000) & 0xFFFFFFFF);
do {
if (($addr = $l1 + 3184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t17 = ($t16 === 0);
if ($t17) { break 1; }
$l3 = ($l1 + 3176) & 0xFFFFFFFF;
__storeI64($l5 + 616, 0);
__storeI64($l5 + 608, 0);
__storeI64($l5 + 600, 0);
$l6 = ($l5 + 24) & 0xFFFFFFFF;
$l8 = 1;
if (($addr = $l5 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t18;
if (($addr = $l5 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t19;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t20 = ($l8 === 0);
if ($t20) { break 2; }
F484::run(($l5 + 16) & 0xFFFFFFFF, $l3);
do {
if (($addr = $l5 + 16) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t21 = \ord($__bloodpdfEngineM[$addr]);
$t22 = $t21;
if ($t22) { break 1; }
__copy($__bloodpdfEngineM, ($l5 + 464) & 0xFFFFFFFF, $l6, 136);
do {
if (($addr = $l5 + 597) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t23 = \ord($__bloodpdfEngineM[$addr]);
$t24 = ($t23 === 0);
if ($t24) { break 1; }
if (($addr = $l5 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l5 + 552, $t25 + $l11);
if (($addr = $l5 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l5 + 560, $t26 + $l10);
} while (false);
F485::run(($l5 + 600) & 0xFFFFFFFF, ($l5 + 464) & 0xFFFFFFFF);
} while (false);
if (($addr = $l1 + 3184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t27;
continue 1;
}
} while (false);
if (($addr = $l1 + 3048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 456, $t28);
if (($addr = $l1 + 3040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 448, $t29);
if (($addr = $l1 + 3032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 440, $t30);
if (($addr = $l1 + 3024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 432, $t31);
F486::run($l1, $l2, ($l5 + 600) & 0xFFFFFFFF, ($l5 + 432) & 0xFFFFFFFF, (int)((($l9 & 255) !== 0)), 0, 16, ($l4 + 32) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l1 + 3208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t32;
$t33 = ($l12 === 0);
if ($t33) { break 1; }
__storeI64($l1 + 3208, 0);
if (($addr = $l1 + 3200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t34;
__storeI64($l1 + 3200, 0);
if (($addr = $l1 + 3216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t35;
__storeI64($l1 + 3216, 0);
if (($addr = $l5 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t36;
if (($addr = $l5 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t37;
$l6 = (int)((($l9 & 255) !== 0));
$l8 = $l12;
$l3 = $l4;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t38 = ($l8 === 0);
if ($t38) { break 2; }
__copy($__bloodpdfEngineM, ($l5 + 160) & 0xFFFFFFFF, $l3, 136);
do {
$t39 = ($l13 !== 0);
if ($t39) { break 1; }
F487::run(($l5 + 160) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l5 + 296) & 0xFFFFFFFF, ($l5 + 160) & 0xFFFFFFFF, 136);
do {
if (($addr = $l5 + 429) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t40 = \ord($__bloodpdfEngineM[$addr]);
$t41 = ($t40 !== 1);
if ($t41) { break 1; }
if (($addr = $l5 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l5 + 384, $t42 + $l11);
if (($addr = $l5 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l5 + 392, $t43 + $l10);
} while (false);
F488::run($l1, $l2, ($l5 + 296) & 0xFFFFFFFF, $l6);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l3 = ($l3 + 136) & 0xFFFFFFFF;
F171::run(($l5 + 296) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$t44 = __loadI64(0 + 1298456);
$l8 = $t44;
$l14 = $l8 & 4294967295;
__storeI64(0 + 1298456, ((($l14 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1)))) | ($l8 & -4294967296));
F320::run($l4, ($l4) ? ((($l13 === 0)) ? $l12 : 0) : $l12, $l13);
__storeI6432(0 + 1298456, $l8);
} while (false);
__storeI64($l0 + 8, 0);
__storeI64($l0, $l7);
$__bloodpdfEngineG0 = ($l5 + 656) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1241537793, 22);
throw new \RuntimeException('wasm trap: unreachable');
}
}
