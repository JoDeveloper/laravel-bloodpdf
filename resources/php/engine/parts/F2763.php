<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2763 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
$t0 = __ltu64(4363988038922010623, $l2);
if ($t0) { break 1; }
$l0 = 1.0;
break 2;
} while (false);
do {
$t1 = __ltu64($l2, 9218868437227405313);
if ($t1) { break 1; }
$l0 = \unpack('e', \pack('q', ($l1 | 2251799813685248)))[1];
break 2;
} while (false);
do {
do {
$t2 = ($l1 < 0);
if ($t2) { break 1; }
$t3 = !__ltu64(4649454530587146735, $l2);
if ($t3) { break 2; }
$l0 = INF;
break 3;
} while (false);
$t4 = !__ltu64(4649765476928139345, $l2);
if ($t4) { break 1; }
$l0 = 0.0;
break 2;
} while (false);
F2764::run($l3, $l0);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t7 = F2765::run(__shru64((__add64($t5, -4816599801472675840)), 6), $t6);
$l0 = $t7;
} while (false);
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
return $l0;
}
}
