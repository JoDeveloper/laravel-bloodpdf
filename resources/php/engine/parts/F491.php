<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F491 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0.0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI32((($l0 + 88) & 0xFFFFFFFF));
F110::run($l2, $t0, ($l1 + 2000) & 0xFFFFFFFF);
$t1 = F514::run($l0, $l1, 0, 1);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t1 + $t2;
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t3;
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = ((__mul32((($l5 & 0xFFFFFFFF)), 104)) + 103) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l4 === $l5);
if ($t4) { break 2; }
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t5;
$l8 = ($l7 + $l6) & 0xFFFFFFFF;
$l9 = ($l6 + 104) & 0xFFFFFFFF;
$l6 = $l9;
if (($addr = $l8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$t7 = (($t6 & 16) === 0);
if ($t7) { continue 1; }
break;
}
$t8 = F514::run(((($l7 + $l9) & 0xFFFFFFFF) + 4294967089) & 0xFFFFFFFF, $l1, 1, 0);
$l10 = $t8;
$t9 = ($l3 > $l10);
if ($t9) { continue 2; }
$t10 = ($l10 != $l10);
if ($t10) { continue 2; }
$l3 = (($l3 == $l10)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l10))[1]) & (\unpack('q', \pack('e', $l3))[1]))))[1]) : $l10;
continue 2;
} while (false);
break;
}
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return $l3;
}
}
