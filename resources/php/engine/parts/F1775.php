<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1775 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F98::run($l0, 1061495, 5);
__storeI64($l2 + 24, 0);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t1;
$l4 = (int)(($l3 < -6917529027641081856));
__storeI32($l2 + 8, ($l4) ? $l1 : $t0);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 16, ($l4) ? (((($l3 >> 56) & 255)) & 31) : $t2);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = F719::run(($l2 + 8) & 0xFFFFFFFF);
$l1 = $t3;
$t4 = ($l1 === 1114112);
if ($t4) { break 2; }
F1777::run($l0, $l1);
continue 1;
}
} while (false);
F99::run($l0, 62);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
