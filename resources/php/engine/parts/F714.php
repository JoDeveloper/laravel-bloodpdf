<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F714 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
if (($addr = $l0 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t0;
if (($addr = $l0 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t1;
$t2 = __loadI6432U($l0 + 712);
$l4 = $t2;
do {
do {
do {
if (($addr = $l0 + 770) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t4 = ($t3 === 0);
if ($t4) { break 1; }
$l1 = __add64(($l1 << (2 & 63)), $l4);
$t5 = !__ltu64($l3, ((\is_int($v64 = $l1 + 4) ? $v64 : __add64($l1, 4))));
if ($t5) { break 2; }
break 3;
} while (false);
$l1 = __add64(($l1 << (1 & 63)), $l4);
$t6 = __ltu64($l3, ((\is_int($v64 = $l1 + 2) ? $v64 : __add64($l1, 2))));
if ($t6) { break 2; }
$t7 = F256::run($l2, $l3, $l1);
$s0 = (($t7 & 65535) << (1 & 31)) & 0xFFFFFFFF;
return $s0;
} while (false);
$t8 = F255::run($l2, $l3, $l1);
$s0 = $t8;
return $s0;
} while (false);
return 0;
}
}
