<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F938 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
do {
do {
$t0 = ($l2 > 1073741823);
if ($t0) { break 1; }
do {
do {
$t1 = (($l3 & 1) === 0);
if ($t1) { break 1; }
F880::run($l4, $l1, $l2);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t2;
break 2;
} while (false);
F881::run(($l4 + 16) & 0xFFFFFFFF, $l1, $l2);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t3;
} while (false);
$l5 = 0;
$t4 = (($l6 & 255) !== 1);
if ($t4) { break 1; }
$l7 = (($l6 >> 32) & 4294967295);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t6 = !(($l7 ^ \PHP_INT_MIN) < ($t5 ^ \PHP_INT_MIN));
if ($t6) { break 2; }
$l5 = 0;
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = ($t7 + (__mul32((($l7 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF;
if (($addr = $l2 + 3086) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$t9 = ($t8 !== 1);
if ($t9) { break 1; }
$l5 = 0;
if (($addr = $l2 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$t11 = ($t10 === 20);
if ($t11) { break 1; }
$l5 = 0;
if (($addr = $l2 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t12;
$t13 = ($l2 === 2);
if ($t13) { break 1; }
$l5 = (($l2 === 3)) ? 0 : ($l6 & -4294967295);
} while (false);
__storeI64($l0 + 8, 0);
__storeI64($l0, $l5);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
return;
} while (false);
F48::run(2039352167, 24);
throw new \RuntimeException('wasm trap: unreachable');
}
}
