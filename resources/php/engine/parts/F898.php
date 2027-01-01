<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F898 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0;
__storeI64($l6 + 24, 0);
__storeI64($l6 + 16, 0);
__storeI64($l6 + 8, 0);
F98::run(($l6 + 8) & 0xFFFFFFFF, 1092576, 16);
F726::run(($l6 + 8) & 0xFFFFFFFF, $l1 & 255);
$l1 = $l2 & 1;
F98::run(($l6 + 8) & 0xFFFFFFFF, ($l1) ? 1060785 : 1060820, ($l1) ? 34 : 33);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l4 === $l7);
if ($t0) { break 2; }
do {
$t1 = ($l7 === 0);
if ($t1) { break 1; }
F99::run(($l6 + 8) & 0xFFFFFFFF, 32);
} while (false);
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F729::run(($l6 + 8) & 0xFFFFFFFF, $t2);
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
$l3 = ($l3 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F904::run(($l6 + 8) & 0xFFFFFFFF, 1218752, $l5);
F98::run(($l6 + 8) & 0xFFFFFFFF, 1067911, 23);
$t3 = F903::run($l0, ($l6 + 8) & 0xFFFFFFFF);
$l3 = $t3;
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
return $l3;
}
}
