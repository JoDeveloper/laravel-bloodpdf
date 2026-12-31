<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1221 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l1 = 0;
do {
$t0 = __loadI64($l0 + 16);
$l2 = $t0;
$t1 = __loadI64($l0 + 8);
$l3 = (int)(($l2 < -6917529027641081856));
$l2 = ($l3) ? ((__shru64($l2, 56)) & 31) : $t1;
$t2 = ($l2 === 0);
if ($t2) { break 1; }
$t3 = __loadI32($l0);
$l0 = ($l3) ? $l0 : $t3;
$t4 = __loadI328U($l0);
$t5 = ($t4 < 33);
if ($t5) { break 1; }
$t6 = __loadI328U((((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF));
$t7 = ($t6 < 33);
if ($t7) { break 1; }
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t8 = (((int)(($l2 === 0))) === 0);
if ($t8) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$l1 = 0;
$t9 = __loadI328U($l0);
$l4 = $t9;
$t10 = (((($l4 + 4294967169) & 0xFFFFFFFF) & 255) < 161);
if ($t10) { break 2; }
$l2 = __add64($l2, -1);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l4 = (int)((($l4 & 255) === 32));
$l5 = $l3 & $l4;
$l3 = $l4;
$t11 = ($l5 === 0);
if ($t11) { continue 1; }
break;
}
} while (false);
return $l1;
}
}
