<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F391 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t0 = ($l2 !== $l1);
if ($t0) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$l3 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
$l4 = ($l0 + (__mul32((($l2 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF;
$t1 = __loadI64((($l4 + 2152) & 0xFFFFFFFF));
$l5 = $t1;
$l6 = 56;
$l7 = ($l4 + 2144) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t2 = (((int)(($l5 === 0))) === 0);
if ($t2) { break 1; }
$l2 = $l3;
continue 3;
} while (false);
do {
do {
do {
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = ($t3 + $l6) & 0xFFFFFFFF;
$t4 = __loadI328U((($l4 + 4294967240) & 0xFFFFFFFF));
$t5 = ($t4 + 4294967284) & 0xFFFFFFFF;
if ($t5 === 0) { break 1; } elseif ($t5 === 1) { break 1; } elseif ($t5 === 2) { break 3; } else { break 2; }
} while (false);
$t6 = F299::run($l4, 1228440);
$t7 = $t6 & 1;
if ($t7) { break 2; }
} while (false);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$l6 = ($l6 + 112) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
break;
}
return (int)((($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)));
}
}
