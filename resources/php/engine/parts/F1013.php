<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1013 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__bloodpdfEngineG0 - 288) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = ($l4 + 16) & 0xFFFFFFFF;
$l3 = $l3 & 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l2 === 0);
if ($t0) { break 2; }
F484::run(($l4 + 8) & 0xFFFFFFFF, $l0);
do {
if (($addr = $l4 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$t2 = $t1;
if ($t2) { break 1; }
__copy($__bloodpdfEngineM, ($l4 + 152) & 0xFFFFFFFF, $l5, 136);
do {
$t3 = ($l3 === 0);
if ($t3) { break 1; }
$t4 = F74::run($l1, 136, 1724786551);
__copy($__bloodpdfEngineM, $t4, ($l4 + 152) & 0xFFFFFFFF, 136);
break 2;
} while (false);
F171::run(($l4 + 152) & 0xFFFFFFFF);
} while (false);
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l4 + 288) & 0xFFFFFFFF;
}
}
