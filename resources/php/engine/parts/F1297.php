<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1297 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
$t0 = ($l1 < 14);
if ($t0) { break 1; }
do {
if (($addr = $l0 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = ($l1 + 4294967282) & 0xFFFFFFFF;
$t2 = (($l1 ^ \PHP_INT_MIN) < ($t1 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
$l1 = 0;
break 3;
} while (false);
if (($addr = $l0 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t4 = F79::run(($t3 + ((($l1 * 1624) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l2);
$l1 = (int)((($t4 & 65535) !== 0));
break 2;
} while (false);
do {
$t5 = ($l2 >= 32);
if ($t5) { break 1; }
$l1 = 1;
break 2;
} while (false);
F1330::run($l3, $l2);
$t6 = __loadI648U($l3);
$l1 = (int)(($t6 !== 0));
} while (false);
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
return $l1;
}
}
