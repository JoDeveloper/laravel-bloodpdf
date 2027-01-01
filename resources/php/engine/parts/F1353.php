<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1353 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = 0;
do {
$t0 = __loadI64($l0 + 16);
$l2 = $t0;
$t1 = __loadI64($l0 + 8);
$l3 = (int)(($l2 < -6917529027641081856));
$l2 = ($l3) ? ((__shru64($l2, 56)) & 31) : $t1;
$t2 = __ltu64($l2, 5);
if ($t2) { break 1; }
$t3 = __loadI32($l0);
$l0 = ($l3) ? $l0 : $t3;
$l2 = __add64($l2, -3);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l2 === 0);
if ($t4) { break 2; }
do {
$t5 = __loadI328U($l0);
$t6 = (($t5 & 223) !== 86);
if ($t6) { break 1; }
$t7 = __loadI328U((($l0 + 1) & 0xFFFFFFFF));
$t8 = (($t7 & 223) !== 65);
if ($t8) { break 1; }
$t9 = __loadI328U((($l0 + 2) & 0xFFFFFFFF));
$t10 = (($t9 & 223) !== 82);
if ($t10) { break 1; }
$t11 = __loadI328U((($l0 + 3) & 0xFFFFFFFF));
$t12 = (($t11 & 255) !== 40);
if ($t12) { break 1; }
$l1 = 1;
break 3;
} while (false);
$l2 = __add64($l2, -1);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
return $l1;
}
}
