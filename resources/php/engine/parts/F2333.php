<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2333 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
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
$l4 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = ($l3 > 255);
if ($t0) { break 1; }
$l5 = ($l3 + 1) & 0xFFFFFFFF;
$l6 = 0;
$l7 = ($l2 + 216) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l6 === $l1);
if ($t1) { break 2; }
do {
$l3 = ($l0 + (__mul32((($l6 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t2 = __loadI6416U($l3 + 100);
$l8 = $t2;
$t3 = ($l8 === 0);
if ($t3) { break 1; }
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t4;
$t5 = __loadI6432U($l3 + 96);
$l10 = $t5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l8 === 0);
if ($t6) { break 2; }
do {
$t7 = !(($l10 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t7) { break 1; }
F1158::run(($l4 + 32) & 0xFFFFFFFF, $l2, $l10);
if (($addr = $l4 + 62) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
F141::run(($l4 + 12) & 0xFFFFFFFF, $l2, $t8);
if (($addr = $l4 + 24) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
$t10 = (($t9 & 16) === 0);
if ($t10) { break 1; }
$l11 = 1;
break 6;
} while (false);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
continue 1;
}
} while (false);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$t11 = __loadI64((($l3 + 40) & 0xFFFFFFFF));
$l10 = $t11;
$t12 = ($l10 === 0);
if ($t12) { continue 1; }
$l11 = 1;
if (($addr = $l3 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t14 = F2333::run($t13, $l10, $l2, $l5);
$t15 = $t14 & 1;
if ($t15) { break 3; }
continue 1;
}
} while (false);
$l11 = 0;
} while (false);
$__bloodpdfEngineG0 = ($l4 + 64) & 0xFFFFFFFF;
return $l11;
}
}
