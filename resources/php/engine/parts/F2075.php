<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2075 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = F2078::run($l1, $l2, $l3);
$l3 = $t0;
$t1 = !__ltu64($l3, $l2);
if ($t1) { break 1; }
do {
$t2 = __loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l5 = $t2;
$t3 = ($l5 !== 46);
if ($t3) { break 1; }
F2076::run($l4, $l1, $l2, __add64($l3, 1), 0);
$t4 = __loadI64($l4 + 8);
$l3 = $t4;
$t5 = __loadI64($l4);
$l2 = $t5;
break 3;
} while (false);
$t6 = (($l5 & 223) !== 69);
if ($t6) { break 1; }
F2077::run(($l4 + 16) & 0xFFFFFFFF, $l1, $l2, $l3);
$t7 = __loadI64($l4 + 24);
$l3 = $t7;
$t8 = __loadI64($l4 + 16);
$l2 = $t8;
break 2;
} while (false);
$l2 = 0;
} while (false);
__storeI64($l0, $l2);
__storeI64($l0 + 8, $l3);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
