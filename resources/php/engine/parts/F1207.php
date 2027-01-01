<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1207 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0;
$l7 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
if (($addr = $l3 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = ($l0 + 2000) & 0xFFFFFFFF;
F110::run(($l7 + 128) & 0xFFFFFFFF, $t0, $l8);
do {
do {
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t1;
$t2 = !(($l4 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t3;
if (($addr = $l7 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t4;
if (($addr = $l7 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t5;
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t7;
if (($addr = $l7 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = ($t6 + $l13) + $t8;
$l15 = $l14;
do {
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t9;
$l4 = ($l16 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l4 + 3038) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$t11 = $t10;
if ($t11) { break 1; }
$l15 = $l14;
if (($addr = $l4 + 3039) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
$t13 = $t12;
if ($t13) { break 1; }
$l15 = $l14;
if (($addr = $l4 + 3040) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t14 = \ord($__bloodpdfEngineM[$addr]);
$t15 = $t14;
if ($t15) { break 1; }
if (($addr = $l0 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1367::run(($l7 + 8) & 0xFFFFFFFF, $l3, $l8, ($l0 + 1752) & 0xFFFFFFFF, $t16, $l16, $l9, 0);
$l15 = $l14;
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t18 = ($t17 !== 1);
if ($t18) { break 1; }
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t21 = F372::run($l13 + ((\unpack('e', \pack('q', $t19))[1]) - $t20), 0.0, $l14);
$l15 = $t21;
} while (false);
if (($addr = $l4 + 1952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t23 = __loadI64((($l4 + 1960) & 0xFFFFFFFF));
if (($addr = $l4 + 3012) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 3049) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t25 = \ord($__bloodpdfEngineM[$addr]);
$t26 = F1173::run($l1, $t22, $t23, $t24, $t25, 100.0);
$l0 = $t26;
$t27 = !(($l5 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t27) { break 2; }
F1185::run(($l7 + 96) & 0xFFFFFFFF, $l1, ($l16 + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF);
F1205::run(($l7 + 24) & 0xFFFFFFFF, $l4);
$t28 = F1174::run($l1, $l0, $l4);
F1368::run($l2, $l3, $l15, ($l7 + 24) & 0xFFFFFFFF, $l0, ($l10 + $l12) + $l11, $l14, $t28, ($l7 + 96) & 0xFFFFFFFF, $l6);
$__bloodpdfEngineG0 = ($l7 + 160) & 0xFFFFFFFF;
return;
} while (false);
F48::run(497889575, 26);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(497889575, 92);
throw new \RuntimeException('wasm trap: unreachable');
}
}
