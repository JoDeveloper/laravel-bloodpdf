<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2000 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l5 = 0;
do {
$t0 = ($l4 === 0);
if ($t0) { break 1; }
$t1 = __loadI32($l1);
$t2 = __loadI64($l1 + 16);
$l6 = $t2;
$l7 = (int)(($l6 < -6917529027641081856));
$t3 = __loadI64($l1 + 8);
F98::run($l0, ($l7) ? $l1 : $t1, ($l7) ? ((__shru64($l6, 56)) & 31) : $t3);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l4 === $l5);
if ($t4) { break 2; }
$t5 = __loadI32($l3);
F1774::run($l0, $l2, $l5, $t5);
$l3 = ($l3 + 4) & 0xFFFFFFFF;
$l5 = __add64($l5, 1);
continue 1;
}
} while (false);
F98::run($l0, 1068089, 3);
} while (false);
}
}
