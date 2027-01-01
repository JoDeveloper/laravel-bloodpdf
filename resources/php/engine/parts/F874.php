<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F874 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__bloodpdfEngineG0 - 3184) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = (($l3 & 1) === 0);
if ($t0) { break 1; }
F880::run(($l4 + 24) & 0xFFFFFFFF, $l1, $l2);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
break 2;
} while (false);
F881::run(($l4 + 40) & 0xFFFFFFFF, $l1, $l2);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t2;
} while (false);
do {
do {
$t3 = (($l5 & 255) === 1);
if ($t3) { break 1; }
$l6 = 0;
$l3 = 0;
$l7 = 1097352;
$l5 = 0;
break 2;
} while (false);
do {
$l5 = (($l5 >> 32) & 4294967295);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t5 = (($l5 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
F48::run(43606644, 16);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__copy($__bloodpdfEngineM, ($l4 + 56) & 0xFFFFFFFF, ($t6 + (__mul32((($l5 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF, 3128);
F135::run(($l4 + 56) & 0xFFFFFFFF);
$l6 = 0;
$l3 = 0;
$l7 = 1097352;
do {
do {
if (($addr = $l4 + 3142) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
$t8 = ($t7 === 1);
if ($t8) { break 1; }
$l5 = 0;
break 2;
} while (false);
$l5 = 0;
if (($addr = $l4 + 3091) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
$t10 = (($t9 & 255) === 20);
if ($t10) { break 1; }
if (($addr = $l4 + 2200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 2208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t12;
F879::run($l4, $l1, ($l4 + 56) & 0xFFFFFFFF, (($l5 === 0)) ? 1298688 : $t11, $l5, $l2);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t13;
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t14;
if (($addr = $l4 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t15;
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t16;
} while (false);
F865::run(($l4 + 56) & 0xFFFFFFFF);
} while (false);
__storeI32($l0, $l7);
__storeI32($l0 + 4, $l3);
__storeI64($l0 + 8, $l6);
__storeI64($l0 + 16, $l5);
$__bloodpdfEngineG0 = ($l4 + 3184) & 0xFFFFFFFF;
}
}
