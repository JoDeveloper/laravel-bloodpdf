<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2237 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
if (($addr = $l0 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
$l4 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l3 === 0);
if ($t1) { break 2; }
F97::run(($l2 + 24) & 0xFFFFFFFF, 22);
F98::run(($l2 + 24) & 0xFFFFFFFF, 1088764, 15);
if (($addr = $l0 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t3 = __loadI32((($t2 + $l4) & 0xFFFFFFFF));
F728::run(($l2 + 24) & 0xFFFFFFFF, $t3);
F264::run($l2, ($l2 + 24) & 0xFFFFFFFF);
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t4;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t5;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t6;
$t7 = F74::run($l1, 24, 503607319);
$l8 = $t7;
__storeI64($l8 + 16, $l7);
__storeI64($l8 + 8, $l6);
__storeI32($l8 + 4, 0);
__storeI32($l8, $l5);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l4 = ($l4 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
}
}
