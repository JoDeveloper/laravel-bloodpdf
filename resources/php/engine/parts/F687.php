<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F687 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0;
$l9 = 0;
$l6 = ($__bloodpdfEngineG0 - 944) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
$t0 = ($l3 === 0);
if ($t0) { break 1; }
$t1 = F360::run($l0, $l1, $l4, $l5);
$l7 = $t1;
F361::run(($l6 + 920) & 0xFFFFFFFF, $l0, $l1);
if (($addr = $l6 + 920) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t2;
if (($addr = $l6 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t3;
do {
do {
$t4 = ($l7 != (12.0));
if ($t4) { break 1; }
$l1 = 0;
$t5 = ($l9 === 0);
if ($t5) { break 2; }
} while (false);
$l0 = (($l9 === 0)) ? 1298688 : $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t6 = (((int)(($l3 === 0))) === 0);
if ($t6) { break 1; }
$l1 = $l9;
break 3;
} while (false);
do {
$t7 = __loadI64((($l2 + 752) & 0xFFFFFFFF));
$l1 = $t7;
$t8 = __loadI64((($l2 + 744) & 0xFFFFFFFF));
$t9 = (((($l1 < -6917529027641081856)) ? (((($l1 >> 56) & 255)) & 31) : $t8) === 0);
if ($t9) { break 1; }
F362::run($l6, ($l2 + 712) & 0xFFFFFFFF, ($l2 + 736) & 0xFFFFFFFF, $l0, $l9, $l7, $l4, $l5);
F363::run($l2);
__copy($__bloodpdfEngineM, $l2, $l6, 920);
} while (false);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l2 = ($l2 + 920) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l6 + 936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l8, $l1, $t10);
} while (false);
$__bloodpdfEngineG0 = ($l6 + 944) & 0xFFFFFFFF;
}
}
