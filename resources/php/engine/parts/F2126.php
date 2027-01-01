<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2126 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0;
$l6 = ($__bloodpdfEngineG0 - 3408) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0;
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = !(($l1 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t3 = __loadI32((($t2 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l7 = $t3;
} while (false);
do {
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t5 = !(($l7 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
if (($addr = $l2 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t6;
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t7;
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t8;
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t9;
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t10;
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = ($t11 + ((($l7 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F508::run(($l6 + 8) & 0xFFFFFFFF, ($l13 + 1472) & 0xFFFFFFFF, $l3);
$l3 = 0.0;
do {
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t13 = ($t12 !== 1);
if ($t13) { break 1; }
$t14 = __loadI328U((($l13 + 3037) & 0xFFFFFFFF));
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t17 = __loadF64((($l2 + 16) & 0xFFFFFFFF));
$t18 = F1188::run($t14, \unpack('e', \pack('q', $t15))[1], $t16, $t17, $l12, $l10);
$l3 = $t18;
} while (false);
do {
if (($addr = $l13 + 2708) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t19 = \ord($__bloodpdfEngineM[$addr]);
$t20 = ($t19 !== 8);
if ($t20) { break 1; }
if (($addr = $l13 + 2740) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t21 = \ord($__bloodpdfEngineM[$addr]);
$t22 = ($t21 !== 8);
if ($t22) { break 1; }
if (($addr = $l13 + 2696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t24 = (((int)(($t23 <= (0.8)))) === 0);
if ($t24) { break 1; }
$t25 = F104::run(($l13 + 2704) & 0xFFFFFFFF, ($l13 + 3028) & 0xFFFFFFFF);
$t26 = (($t25 & 1) === 0);
if ($t26) { break 1; }
$t27 = __loadI328U((($l13 + 3027) & 0xFFFFFFFF));
$t28 = $t27;
if ($t28) { break 1; }
F497::run(($l6 + 280) & 0xFFFFFFFF, $l0, $l7);
__storeI32($l6 + 3032, 4293848814);
__storeI32($l6 + 3016, 4293848814);
__storeI32($l6 + 3000, 4293848814);
__storeI32($l6 + 2984, 4293848814);
$t29 = F139::run($l0, ($l6 + 280) & 0xFFFFFFFF);
$l7 = $t29;
} while (false);
__storeF64($l6 + 272, $l9);
__storeF64($l6 + 256, $l11);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 216, $t30);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 224, $t31);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 232, $t32);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 240, $t33);
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 184, $t34);
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 192, $t35);
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 200, $t36);
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 208, $t37);
__storeF64($l6 + 264, $l10);
__storeF64($l6 + 248, $l12);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t38;
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t39;
$t40 = F144::run(($l0 + 2000) & 0xFFFFFFFF, ($l6 + 184) & 0xFFFFFFFF);
$l2 = $t40;
__storeI64($l6 + 160, 0);
__storeI64($l6 + 152, 0);
__storeF64($l6 + 168, $l8);
__storeI64($l6 + 128, 0);
__storeI64($l6 + 136, 0);
__storeI64($l6 + 144, 0);
__storeF64($l6 + 176, (($l9 + ($l3 + $l11)) + $l12) + $l10);
F145::run(($l6 + 24) & 0xFFFFFFFF, 0, ($l6 + 152) & 0xFFFFFFFF, $l7, $l2, 0, 0, ($l6 + 128) & 0xFFFFFFFF);
F872::run($l0, ($l6 + 24) & 0xFFFFFFFF, $l1, $l4);
F113::run($l5, ($l6 + 24) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l6 + 3408) & 0xFFFFFFFF;
return;
} while (false);
F48::run(157412587, 3);
throw new \RuntimeException('wasm trap: unreachable');
}
}
