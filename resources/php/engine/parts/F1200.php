<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1200 {
public static function run($l0, $l1, $l2, $l3) {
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
$l12 = 0;
$l4 = ($__bloodpdfEngineG0 - 3296) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = !(($l1 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__copy($__bloodpdfEngineM, ($l4 + 168) & 0xFFFFFFFF, ($t2 + ((($l1 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3128);
F135::run(($l4 + 168) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 3204) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t3;
if (($addr = $l4 + 3254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 3203) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$l6 = (((int)((($l5 & 6) === 2))) & $t4) & ((int)(($t5 !== 20)));
$t6 = $l6;
if ($t6) { break 1; }
F865::run(($l4 + 168) & 0xFFFFFFFF);
break 3;
} while (false);
if (($addr = $l4 + 2312) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 2320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t8;
F1195::run(($l4 + 8) & 0xFFFFFFFF, $l0, ($l4 + 168) & 0xFFFFFFFF, (($l7 === 0)) ? 1298688 : $t7, $l7, $l2);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t9;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t10;
if (($addr = $l4 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t11;
if (($addr = $l4 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t12;
$l11 = ($l4 + 72) & 0xFFFFFFFF;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 16, $t13);
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11, $t14);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 8, $t15);
__storeI328($l4 + 32, 0);
do {
do {
if (($addr = $l4 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t16;
$t17 = ($l12 > 0);
if ($t17) { break 1; }
$t18 = ($l12 !== -5764607523034234880);
if ($t18) { break 2; }
} while (false);
F73::run($l11);
} while (false);
__storeI32($l4 + 152, $l2);
__storeI32($l4 + 156, $l1);
__storeI3216($l4 + 164, 1);
__storeI64($l4 + 112, $l7);
__storeI64($l4 + 104, $l8);
__storeI32($l4 + 100, $l9);
__storeI32($l4 + 96, $l10);
__storeI32($l4 + 160, 0);
__storeI64($l4 + 120, 0);
__storeI64($l4 + 128, 0);
__storeI64($l4 + 136, 0);
__storeI64($l4 + 144, 0);
F865::run(($l4 + 168) & 0xFFFFFFFF);
do {
$t19 = ($l5 !== 3);
if ($t19) { break 1; }
F485::run(($l0 + 3200) & 0xFFFFFFFF, ($l4 + 32) & 0xFFFFFFFF);
break 3;
} while (false);
F485::run(($l0 + 3176) & 0xFFFFFFFF, ($l4 + 32) & 0xFFFFFFFF);
break 2;
} while (false);
F48::run(519711675, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l4 + 3296) & 0xFFFFFFFF;
return $l6;
}
}
