<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F370 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t0;
if (($addr = $l0 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l3 < 8);
if ($t2) { break 2; }
$t3 = F74::run($l1, 1, 445888933);
$l4 = $t3;
$l3 = ($l3 + 4294967288) & 0xFFFFFFFF;
__storeI32($l0 + 8, $l3);
$l5 = (($l2 >> 8) & 72057594037927935);
__storeI64($l0, $l5);
__storeI648($l4, $l2);
$l2 = $l5;
continue 1;
}
} while (false);
}
}
