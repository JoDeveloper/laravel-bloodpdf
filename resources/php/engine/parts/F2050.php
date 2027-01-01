<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2050 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
if (($addr = $l1 + 372) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 === 1);
if ($t1) { break 1; }
__storeI328($l1 + 372, 1);
if (($addr = $l0 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t2;
$l3 = 0;
$l4 = 27;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l2 === 0);
if ($t3) { break 2; }
do {
if (($addr = $l0 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($t4 + $l4) & 0xFFFFFFFF;
$t5 = __loadI328U((($l5 + 4294967295) & 0xFFFFFFFF));
$t6 = ($t5 !== 1);
if ($t6) { break 1; }
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
$t8 = (($t7 & 1) === 0);
if ($t8) { break 1; }
$t9 = __loadI32((($l5 + 4294967285) & 0xFFFFFFFF));
$t10 = ($t9 === 0);
if ($t10) { break 1; }
F2051::run($l0, $l3, $l1);
} while (false);
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$l4 = ($l4 + 28) & 0xFFFFFFFF;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
}
}
