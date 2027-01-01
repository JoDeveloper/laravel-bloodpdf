<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F590 {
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
$l2 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1;
$l5 = $l4;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t2;
$l1 = $l6;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l5 === 0);
if ($t3) { break 2; }
__copy($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, $l1, 104);
do {
$t4 = ($l3 !== 0);
if ($t4) { break 1; }
F329::run(($l2 + 8) & 0xFFFFFFFF);
} while (false);
F406::run($l0, ($l2 + 8) & 0xFFFFFFFF);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$l1 = ($l1 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t5 = __loadI64(0 + 1298456);
$l5 = $t5;
$l7 = $l5 & 4294967295;
__storeI64(0 + 1298456, ((($l7 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1)))) | ($l5 & -4294967296));
F153::run($l6, ($l6) ? ((($l3 === 0)) ? $l4 : 0) : $l4, $l3);
__storeI6432(0 + 1298456, $l5);
$__bloodpdfEngineG0 = ($l2 + 112) & 0xFFFFFFFF;
}
}
