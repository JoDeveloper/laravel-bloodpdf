<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F964 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
do {
$l2 = $l2 & 255;
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$l4 = 0;
$l5 = ($l2 + 4294967295) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = ($l0 + (__mul32((($l4 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l1 === $l4);
if ($t1) { break 3; }
do {
do {
do {
do {
$t2 = $l5;
if ($t2 === 0) { break 2; } elseif ($t2 === 1) { break 1; } elseif ($t2 === 2) { break 3; } else { break 4; }
} while (false);
$t3 = __loadI328U((($l2 + 32) & 0xFFFFFFFF));
$t4 = ($t3 === 2);
if ($t4) { break 2; }
break 3;
} while (false);
$t5 = __loadI328U((($l2 + 32) & 0xFFFFFFFF));
$t6 = ($t5 !== 1);
if ($t6) { break 2; }
} while (false);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t7 + $t8;
$t9 = ($l3 > $l6);
if ($t9) { continue 3; }
$t10 = ($l6 != $l6);
if ($t10) { continue 3; }
$l3 = (($l3 == $l6)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l6))[1]) & (\unpack('q', \pack('e', $l3))[1]))))[1]) : $l6;
continue 3;
} while (false);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
$l2 = ($l2 + 40) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
return $l3;
}
}
