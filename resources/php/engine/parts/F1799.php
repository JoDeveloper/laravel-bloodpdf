<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1799 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
$t1 = !(($l1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t2;
$l5 = ($l4 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t3 = __loadI32((($l5 + 4) & 0xFFFFFFFF));
$l6 = $t3;
$t4 = ($l6 === 4294967295);
if ($t4) { break 1; }
do {
$l7 = $l6;
$t5 = !(($l7 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
$l6 = ($l4 + ((($l6 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t6 = __loadI32((($l6 + 8) & 0xFFFFFFFF));
$t7 = ($t6 !== 4294967295);
if ($t7) { break 2; }
$t8 = __loadI328U((($l6 + 26) & 0xFFFFFFFF));
$t9 = ($t8 !== 2);
if ($t9) { break 2; }
do {
if (($addr = $l0 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t11 = ($t10 === 0);
if ($t11) { break 1; }
F880::run(($l2 + 16) & 0xFFFFFFFF, $l0, $l1);
$l3 = 0;
$t12 = __loadI648U($l2 + 16);
$t13 = ($t12 !== 0);
if ($t13) { break 4; }
} while (false);
if (($addr = $l0 + 3632) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t15 = ($t14 === $l1);
if ($t15) { break 2; }
do {
if (($addr = $l0 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t17 = ($t16 === 0);
if ($t17) { break 1; }
F881::run($l2, $l0, $l1);
$l3 = 0;
$t18 = __loadI648U($l2);
$t19 = ($t18 !== 0);
if ($t19) { break 4; }
} while (false);
do {
$t20 = __loadI32((($l5 + 16) & 0xFFFFFFFF));
$t21 = ($t20 === 0);
if ($t21) { break 1; }
F666::run(($l2 + 32) & 0xFFFFFFFF, ($l0 + 1472) & 0xFFFFFFFF, $l1, 1234920);
if (($addr = $l2 + 32) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t22 = \ord($__bloodpdfEngineM[$addr]);
$t23 = ($t22 === 0);
if ($t23) { break 1; }
F1024::run(($l2 + 32) & 0xFFFFFFFF);
break 3;
} while (false);
$l3 = ($l7 << (32 & 63)) | 1;
break 3;
} while (false);
F48::run(1804388001, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = 0;
} while (false);
$__bloodpdfEngineG0 = ($l2 + 64) & 0xFFFFFFFF;
return $l3;
}
}
