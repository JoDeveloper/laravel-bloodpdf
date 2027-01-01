<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1171 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l2 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t0 = ($l1 !== $l2);
if ($t0) { break 1; }
$l2 = $l1;
break 3;
} while (false);
do {
do {
do {
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$t2 = ($t1 + 4294967295) & 0xFFFFFFFF;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 5; } elseif ($t2 === 2) { break 5; } elseif ($t2 === 3) { break 5; } elseif ($t2 === 4) { break 3; } elseif ($t2 === 5) { break 2; } elseif ($t2 === 6) { break 3; } else { break 5; }
} while (false);
$t3 = __loadI328U((($l0 + 32) & 0xFFFFFFFF));
$t4 = ($t3 !== 1);
if ($t4) { break 4; }
break 2;
} while (false);
$t5 = __loadI32((($l0 + 8) & 0xFFFFFFFF));
$t6 = F1268::run($t5);
$l3 = $t6;
if (($addr = $l3 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t8 = ($t7 > (0.0));
if ($t8) { break 3; }
if (($addr = $l3 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t10 = ($t9 > (0.0));
if ($t10) { break 3; }
if (($addr = $l3 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t12 = ($t11 != (0.0));
if ($t12) { break 3; }
if (($addr = $l3 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t14 = ($t13 != (0.0));
if ($t14) { break 3; }
} while (false);
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
$l0 = ($l0 + 352) & 0xFFFFFFFF;
continue 1;
}
} while (false);
return (int)((($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)));
}
}
