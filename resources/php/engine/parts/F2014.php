<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2014 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
$t0 = __loadI328U($l1 + 372);
$t1 = ($t0 === 1);
if ($t1) { break 1; }
__storeI328($l1 + 372, 1);
$t2 = __loadI64($l0 + 152);
$l2 = $t2;
$l3 = 0;
$l4 = 27;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l2 === 0);
if ($t3) { break 2; }
do {
$t4 = __loadI32($l0 + 144);
$l5 = ($t4 + $l4) & 0xFFFFFFFF;
$t5 = __loadI328U((($l5 + 4294967295) & 0xFFFFFFFF));
$t6 = ($t5 !== 1);
if ($t6) { break 1; }
$t7 = __loadI328U($l5);
$t8 = (($t7 & 1) === 0);
if ($t8) { break 1; }
$t9 = __loadI32((($l5 + 4294967285) & 0xFFFFFFFF));
$t10 = ($t9 === 0);
if ($t10) { break 1; }
F2015::run($l0, $l3, $l1);
} while (false);
$l2 = __add64($l2, -1);
$l4 = ($l4 + 28) & 0xFFFFFFFF;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
}
}
