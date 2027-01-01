<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1032 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
$t0 = ((($l0 + 4294967199) & 0xFFFFFFFF) < 26);
if ($t0) { break 1; }
$t1 = ((($l0 + 4294966224) & 0xFFFFFFFF) < 32);
if ($t1) { break 1; }
$t2 = ((int)(($l0 !== 247))) & ((int)(((($l0 + 4294967072) & 0xFFFFFFFF) < 31)));
if ($t2) { break 1; }
do {
$t3 = ((($l0 + 4294966351) & 0xFFFFFFFF) >= 27);
if ($t3) { break 1; }
$s0 = (($l0 === 962)) ? 931 : (($l0 + 4294967264) & 0xFFFFFFFF);
return $s0;
} while (false);
do {
$t4 = ((($l0 + 4294966355) & 0xFFFFFFFF) > 2);
if ($t4) { break 1; }
$s0 = ($l0 + 4294967259) & 0xFFFFFFFF;
return $s0;
} while (false);
do {
$t5 = ((($l0 + 4294966323) & 0xFFFFFFFF) > 1);
if ($t5) { break 1; }
$s0 = ($l0 + 4294967233) & 0xFFFFFFFF;
return $s0;
} while (false);
do {
$t6 = (($l0 & 4294967280) !== 1104);
if ($t6) { break 1; }
$s0 = ($l0 + 4294967216) & 0xFFFFFFFF;
return $s0;
} while (false);
do {
$t7 = ($l0 > 65535);
if ($t7) { break 1; }
$l1 = 1230744;
$l2 = -2;
$l3 = $l0 & 65535;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = (\is_int($v64 = $l2 + 2) ? $v64 : __add64($l2, 2));
$t8 = ((19 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t8) { break 2; }
$l4 = ($l1 + 4) & 0xFFFFFFFF;
$l5 = ($l1 + 4) & 0xFFFFFFFF;
$l1 = $l5;
if (($addr = $l4) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t10 = ($t9 !== $l3);
if ($t10) { continue 1; }
break;
}
$t11 = __loadI3216U((($l5 + 2) & 0xFFFFFFFF));
$l0 = $t11;
} while (false);
$s0 = $l0;
return $s0;
} while (false);
return ($l0 + 4294967264) & 0xFFFFFFFF;
}
}
