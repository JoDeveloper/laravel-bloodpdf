<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1285 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = (($l1 === 0)) ? 1298688 : $l0;
$l4 = (($l1 >> 4) & 1152921504606846975);
$l5 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l5 === $l4);
if ($t0) { break 2; }
$l6 = 0;
$l7 = 16;
$l8 = $l3;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l7 === 0);
if ($t1) { break 2; }
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $l6 | ((int)(($t2 === $l2)));
$l8 = ($l8 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l3 = ($l3 + 64) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
$t3 = (($l6 & 255) === 0);
if ($t3) { continue 1; }
break 3;
}
} while (false);
$l7 = __add64(($l1 & -281474976710641), 1);
$l8 = ($l0 + (((($l4 & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$t4 = (((int)(($l7 === 0))) === 0);
if ($t4) { break 1; }
$s0 = 0;
return $s0;
} while (false);
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t5;
$l8 = ($l8 + 4) & 0xFFFFFFFF;
$t6 = ($l6 !== $l2);
if ($t6) { continue 1; }
break;
}
} while (false);
return 1;
}
}
