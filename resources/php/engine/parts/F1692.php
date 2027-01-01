<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1692 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = 0;
do {
$t0 = __loadI64((($l0 + 40) & 0xFFFFFFFF));
$l2 = $t0;
$t1 = ($l2 === 0);
if ($t1) { break 1; }
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
$l3 = 102;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$t2 = (((int)(($l2 === 0))) === 0);
if ($t2) { break 1; }
$l1 = 1;
break 3;
} while (false);
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = ($t3 + $l3) & 0xFFFFFFFF;
$l3 = ($l3 + 104) & 0xFFFFFFFF;
if (($addr = $l4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = ($t4 === 3);
if ($t5) { continue 1; }
break;
}
} while (false);
return $l1;
}
}
