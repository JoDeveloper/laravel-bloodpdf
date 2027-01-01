<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1330 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
do {
$t0 = ($l1 < 127);
if ($t0) { break 1; }
$t1 = ((($l1 + 4294967136) & 0xFFFFFFFF) < 96);
if ($t1) { break 1; }
$l2 = 0;
$t2 = ($l1 >= 65536);
if ($t2) { break 2; }
$l2 = 0;
$l3 = 1249220;
$l1 = $l1 & 65535;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l4 === 32);
if ($t3) { break 3; }
do {
if (($addr = $l3) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t5 = ($t4 !== $l1);
if ($t5) { break 1; }
$l2 = ($l4 << (8 & 63)) | 32769;
break 4;
} while (false);
$l3 = ($l3 + 2) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
continue 1;
}
} while (false);
$l2 = ((($l1 << (8 & 31)) & 0xFFFFFFFF) | 1);
} while (false);
__storeI64($l0 + 8, 0);
__storeI64($l0, $l2);
}
}
