<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1626 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l3 = 0;
$l4 = $l1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = !__ltu64(((\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1))), $l2);
if ($t0) { break 2; }
if (($addr = $l4) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t2 = F1627::run($t1);
$t3 = __loadI3216U((($l4 + 2) & 0xFFFFFFFF));
$t4 = F1627::run($t3);
F1628::run($l0, $t2 | ($t4 << (32 & 63)));
$l4 = ($l4 + 4) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + 2) ? $v64 : __add64($l3, 2));
continue 1;
}
} while (false);
do {
$t5 = !(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
$t6 = __loadI3216U((($l1 + (((($l3 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t7 = F1627::run($t6);
F716::run($l0, ($t7 & 0xFFFFFFFF));
} while (false);
}
}
