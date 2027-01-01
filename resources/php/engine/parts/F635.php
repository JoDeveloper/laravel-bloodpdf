<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F635 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0.0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = ($t0 + $t1) - $l2;
$t2 = __loadI6416U($l0 + 100);
$l4 = $t2;
$l5 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l4 === $l5);
if ($t3) { break 2; }
$t4 = __loadI6432U($l0 + 96);
$l6 = (\is_int($v64 = $l5 + $t4) ? $v64 : __add64($l5, $t4));
$l7 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
$l5 = $l7;
$t5 = F89::run($l1, $l6);
$l8 = $t5 - $l2;
$t6 = ($l3 > $l8);
if ($t6) { continue 1; }
$l5 = $l7;
$t7 = ($l8 != $l8);
if ($t7) { continue 1; }
$l3 = (($l3 == $l8)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l8))[1]) & (\unpack('q', \pack('e', $l3))[1]))))[1]) : $l8;
$l5 = $l7;
continue 1;
}
} while (false);
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t8;
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = __mul32((($l5 & 0xFFFFFFFF)), 104);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l6 === $l5);
if ($t9) { break 2; }
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = ($t10 + $l9) & 0xFFFFFFFF;
$l11 = ($l9 + 104) & 0xFFFFFFFF;
$l9 = $l11;
$t11 = F635::run($l10, $l1, $l2);
$l8 = $t11;
$t12 = ($l3 > $l8);
if ($t12) { continue 1; }
$l9 = $l11;
$t13 = ($l8 != $l8);
if ($t13) { continue 1; }
break;
}
$l3 = (($l3 == $l8)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l8))[1]) & (\unpack('q', \pack('e', $l3))[1]))))[1]) : $l8;
continue 2;
} while (false);
break;
}
return $l3;
}
}
