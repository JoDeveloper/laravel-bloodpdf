<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1104 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 576) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
__storeI328($l4 + 88, 0);
__storeI328($l4, 0);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 112, $t0);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 120, $t1);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t2;
__storeI64($l4 + 128, $l5);
$l6 = (int)(($l3 < (0.0)));
$l7 = ($l6) ? 0 : (\unpack('q', \pack('e', $l3))[1]);
$l8 = ($l6 ^ 1);
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$l6 = $t3;
do {
do {
$t4 = ($l5 > 0);
if ($t4) { break 1; }
$t5 = ($l5 !== -5764607523034234880);
if ($t5) { break 2; }
} while (false);
F73::run(($l4 + 112) & 0xFFFFFFFF);
} while (false);
$l5 = 0;
__storeI64($l4 + 216, 0);
__storeI64($l4 + 168, 0);
__storeI64($l4 + 144, $l7);
__storeI64($l4 + 136, $l8);
__storeI64($l4 + 224, 0);
if (($addr = $l1 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l4 + 208, $t6);
if (($addr = $l1 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l4 + 200, $t7);
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l4 + 192, $t8);
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l4 + 184, $t9);
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l4 + 176, $t10);
if (($addr = $l1 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t11;
if (($addr = $l1 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l4 + 240, $t12);
__storeF64($l4 + 232, $l3);
__storeI64($l4 + 248, 0);
__storeI64($l4 + 256, 0);
__storeI328($l4 + 268, $l6 ^ 1);
__storeI32($l4 + 264, 0);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 152, $t13);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 160, $t14);
__copy($__bloodpdfEngineM, ($l4 + 304) & 0xFFFFFFFF, $l4, 272);
F1002::run(($l4 + 272) & 0xFFFFFFFF, ($l4 + 304) & 0xFFFFFFFF);
do {
do {
do {
if (($addr = $l4 + 272) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t15 = \ord($__bloodpdfEngineM[$addr]);
$t16 = ($t15 !== 1);
if ($t16) { break 1; }
if (($addr = $l4 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t17;
if (($addr = $l4 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t18;
if (($addr = $l4 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t19;
if (($addr = $l4 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t20;
if (($addr = $l4 + 296) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t21 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t21;
F1003::run(($l4 + 304) & 0xFFFFFFFF);
$t22 = ($l9 !== ((($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $l8));
if ($t22) { break 2; }
$l7 = 0;
$t23 = $l1 & 1;
if ($t23) { break 3; }
$l10 = 0.0;
do {
$t24 = (((int)(($l3 >= (0.0)))) === 0);
if ($t24) { break 1; }
$l10 = $l3;
$t25 = ($l3 != (0.0));
if ($t25) { break 1; }
$l10 = 0.0;
} while (false);
$l7 = \unpack('q', \pack('e', $l10))[1];
$l5 = 1;
break 3;
} while (false);
F1003::run(($l4 + 304) & 0xFFFFFFFF);
} while (false);
$l7 = 0;
} while (false);
__storeI64($l0 + 8, $l7);
__storeI64($l0, $l5);
$__bloodpdfEngineG0 = ($l4 + 576) & 0xFFFFFFFF;
}
}
