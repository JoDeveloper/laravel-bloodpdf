<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F823 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = 40;
do {
do {
$t0 = __loadI64((($l0 + 40) & 0xFFFFFFFF));
$l2 = $t0;
$t1 = ($l2 === 0);
if ($t1) { break 1; }
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l2 === 0);
if ($t2) { break 3; }
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = ($t3 + $l1) & 0xFFFFFFFF;
$t4 = __loadF64((($l4 + 4294967280) & 0xFFFFFFFF));
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t6 = ($t4 > ($t5 + (1.0)));
if ($t6) { break 2; }
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$l1 = ($l1 + 104) & 0xFFFFFFFF;
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = ((int)(($t7 !== 0))) | $l3;
continue 1;
}
} while (false);
$l3 = 0;
} while (false);
return $l3;
}
}
