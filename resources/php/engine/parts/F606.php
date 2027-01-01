<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F606 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l4 = $l4 + (0.02);
$l7 = 0;
$l8 = $l5 & 1;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t0 = ($l3 !== $l7);
if ($t0) { break 1; }
$l7 = $l3;
break 4;
} while (false);
do {
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t1;
$t2 = !(($l9 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
do {
$l5 = ($l0 + (__mul32((($l9 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$t4 = ($t3 === 0);
if ($t4) { break 1; }
do {
$t5 = ($l8 === 0);
if ($t5) { break 1; }
if (($addr = $l6 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t7;
$t8 = !(($l10 ^ \PHP_INT_MIN) < ($t6 ^ \PHP_INT_MIN));
if ($t8) { break 5; }
if (($addr = $l6 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t10 = __loadI328U((((($t9 + ((($l10 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3084) & 0xFFFFFFFF));
$t11 = ($t10 !== 2);
if ($t11) { break 2; }
} while (false);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$t12 = F608::run($l5, $l6);
$t13 = (($t12 & 1) === 0);
if ($t13) { break 1; }
$t14 = F609::run($l5, $l6, 0);
$t15 = ($t14 > $l4);
if ($t15) { break 5; }
} while (false);
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
$l2 = ($l2 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(763408427, 4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(763408427, 15);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return (int)((($l7 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)));
}
}
