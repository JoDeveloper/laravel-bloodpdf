<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F464 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t0 = ($l3 !== 0);
if ($t0) { break 1; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l5 === 0);
if ($t1) { break 4; }
$t2 = __loadI32((($l4 + 24) & 0xFFFFFFFF));
F71::run($l1, $l4, $t2);
$l5 = __add64($l5, -1);
$l4 = ($l4 + 32) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t3 = __loadI64((($l2 + 40) & 0xFFFFFFFF));
$l7 = $t3;
__storeI64($l6 + 24, $l7);
$t4 = __loadI64((($l2 + 32) & 0xFFFFFFFF));
__storeI64($l6 + 16, $t4);
$t5 = __loadI64((($l2 + 24) & 0xFFFFFFFF));
__storeI64($l6 + 8, $t5);
do {
do {
$t6 = ($l7 > 0);
if ($t6) { break 1; }
$t7 = ($l7 !== -5764607523034234880);
if ($t7) { break 2; }
} while (false);
F73::run(($l6 + 8) & 0xFFFFFFFF);
$t8 = __loadI64($l6 + 24);
$l7 = $t8;
} while (false);
$t9 = __loadI32($l6 + 8);
$t10 = __loadI32($l6 + 12);
$t11 = __loadI64($l6 + 16);
F1537::run($l0, $l2, $t9, $t10, $t11, $l7);
$l3 = __add64($l3, -1);
$l2 = ($l2 + 48) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
}
}
