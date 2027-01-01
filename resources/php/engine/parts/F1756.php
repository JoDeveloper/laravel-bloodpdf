<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1756 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0.0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$t0 = __loadF64($l1 + 568);
$l2 = $t0;
F669::run($l0, (($l2 < (0.01))) ? (0.0) : $l2);
F98::run($l0, 1093910, 3);
$t1 = __loadI328U($l1 + 611);
$t2 = __loadI32((($t1 << (2 & 31)) & 0xFFFFFFFF) + 1224664);
F98::run($l0, $t2, 4);
$t3 = __loadI328U($l1 + 612);
$t4 = __loadI32((($t3 << (2 & 31)) & 0xFFFFFFFF) + 1244408);
F98::run($l0, $t4, 4);
do {
$t5 = __loadI64((($l1 + 552) & 0xFFFFFFFF));
$l3 = $t5;
$t6 = ($l3 === 0);
if ($t6) { break 1; }
F99::run($l0, 91);
$l4 = 0;
$l5 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t7 = ($l3 === $l4);
if ($t7) { break 2; }
do {
$t8 = ($l4 === 0);
if ($t8) { break 1; }
F99::run($l0, 32);
} while (false);
$t9 = __loadI32($l1 + 544);
$t10 = __loadF64((($t9 + $l5) & 0xFFFFFFFF));
F669::run($l0, $t10);
$l4 = __add64($l4, 1);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F98::run($l0, 1093081, 2);
$t11 = __loadF64($l1 + 576);
F669::run($l0, $t11);
F98::run($l0, 1094794, 3);
} while (false);
}
}
