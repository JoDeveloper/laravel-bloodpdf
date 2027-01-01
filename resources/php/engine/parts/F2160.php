<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2160 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (int)(($l3 < -6917529027641081856));
$l3 = ($l4) ? (((($l3 >> 56) & 255)) & 31) : $t1;
F97::run(($l2 + 8) & 0xFFFFFFFF, (\is_int($v64 = $l3 + 91) ? $v64 : __add64($l3, 91)));
F98::run(($l2 + 8) & 0xFFFFFFFF, 1059900, 4);
F716::run(($l2 + 8) & 0xFFFFFFFF, 0);
F257::run(($l2 + 8) & 0xFFFFFFFF, ((($l3 & 0xFFFFFFFF)) + 1) & 0xFFFFFFFF);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F98::run(($l2 + 8) & 0xFFFFFFFF, ($l4) ? $l1 : $t2, $l3);
F99::run(($l2 + 8) & 0xFFFFFFFF, 0);
F716::run(($l2 + 8) & 0xFFFFFFFF, 0);
F716::run(($l2 + 8) & 0xFFFFFFFF, 0);
F718::run(($l2 + 8) & 0xFFFFFFFF, 0);
$l3 = 68;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
F99::run(($l2 + 8) & 0xFFFFFFFF, 0);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$t3 = ($l3 !== 0);
if ($t3) { continue 1; }
break;
}
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t4);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t5);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t6);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
