<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F754 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
$l6 = 0;
$l7 = 0;
do {
$t0 = ($l4 >= 256);
if ($t0) { break 1; }
do {
$t1 = __loadI32($l0 + 92);
$l5 = $t1;
$t2 = ($l5 === 4294967295);
if ($t2) { break 1; }
$t3 = !__ltu64($l5, $l2);
if ($t3) { break 1; }
$l5 = ($l1 + (__mul32($l5, 696))) & 0xFFFFFFFF;
$t4 = __loadI64((($l5 + 536) & 0xFFFFFFFF));
$l6 = $t4;
$t5 = ($l6 === 0);
if ($t5) { break 1; }
$t6 = __loadI32((($l5 + 528) & 0xFFFFFFFF));
$l5 = $t6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t7 = ($l6 === 0);
if ($t7) { break 2; }
$t8 = __loadI32($l5);
$l7 = $t8;
$t9 = F74::run($l3, 4, 2386685009);
__storeI32($t9, $l7);
$l6 = __add64($l6, -1);
$l5 = ($l5 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l7 = ($l4 + 1) & 0xFFFFFFFF;
$t10 = __loadI64($l0 + 40);
$l6 = $t10;
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t11 = ($l6 === 0);
if ($t11) { break 2; }
$t12 = __loadI32($l0 + 32);
F754::run(($t12 + $l5) & 0xFFFFFFFF, $l1, $l2, $l3, $l7);
$l6 = __add64($l6, -1);
$l5 = ($l5 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
}
}
