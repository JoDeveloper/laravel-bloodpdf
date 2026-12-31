<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1893 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
do {
do {
$t0 = __loadI64($l1 + 16);
$l2 = $t0;
$t1 = __loadI64($l1 + 8);
$l3 = (($l2 < -6917529027641081856)) ? ((__shru64($l2, 56)) & 31) : $t1;
$t2 = ($l3 === 0);
if ($t2) { break 1; }
$l4 = 0;
$t3 = __loadI64($l0 + 16);
$l5 = $t3;
$t4 = __loadI64($l0 + 8);
$l6 = (($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t4;
$t5 = __ltu64($l6, $l3);
if ($t5) { break 2; }
$t6 = __loadI32($l1);
$l7 = (($l2 < -6917529027641081856)) ? $l1 : $t6;
$t7 = __loadI32($l0);
$l8 = (($l5 < -6917529027641081856)) ? $l0 : $t7;
$l6 = __sub64($l6, $l3);
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = __ltu64($l6, $l5);
if ($t8) { break 3; }
$l2 = $l3;
$l1 = $l8;
$l0 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l2 === 0);
if ($t9) { break 3; }
$l2 = __add64($l2, -1);
$t10 = __loadI328U($l0);
$l9 = $t10;
$t11 = __loadI328U($l1);
$l10 = $t11;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$t12 = ($l10 === $l9);
if ($t12) { continue 1; }
break;
}
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$l5 = __add64($l5, 1);
continue 1;
}
} while (false);
$l4 = 1;
} while (false);
return $l4;
}
}
