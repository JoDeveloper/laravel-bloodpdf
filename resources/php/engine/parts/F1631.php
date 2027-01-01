<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1631 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F99::run($l0, 40);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (int)(($l3 < -6917529027641081856));
$l5 = ($l4) ? (((($l3 >> 56) & 255)) & 31) : $t1;
$l3 = $l5;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = ($l4) ? $l1 : $t2;
$l1 = $l6;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l3 === 0);
if ($t3) { break 2; }
do {
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t4;
$t5 = (((($l4 + 4294967169) & 0xFFFFFFFF) & 255) < 161);
if ($t5) { break 1; }
$l4 = $l4 & 255;
$t6 = ((($l4 + 4294967256) & 0xFFFFFFFF) < 2);
if ($t6) { break 1; }
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t7 = ($l4 !== 92);
if ($t7) { continue 2; }
} while (false);
break;
}
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, $l5);
__storeI32($l2 + 8, $l6);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = F719::run(($l2 + 8) & 0xFFFFFFFF);
$l1 = $t8;
$t9 = ($l1 === 1114112);
if ($t9) { break 3; }
F1632::run($l0, $l1);
continue 1;
}
} while (false);
F98::run($l0, $l6, $l5);
} while (false);
F99::run($l0, 41);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
