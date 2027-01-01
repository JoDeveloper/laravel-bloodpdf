<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1553 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$t0 = __loadI64($l2 + 16);
$l3 = $t0;
$t1 = __loadI64($l2 + 8);
$l4 = (int)(($l3 < -6917529027641081856));
$l5 = ($l4) ? ((__shru64($l3, 56)) & 31) : $t1;
$l6 = ($l5 & 0xFFFFFFFF);
$t2 = __loadI32($l2);
$l4 = ($l4) ? $l2 : $t2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t3 = (((int)(($l1 === 0))) === 0);
if ($t3) { break 1; }
$s0 = 0;
return $s0;
} while (false);
do {
do {
$t4 = __loadI64((($l0 + 16) & 0xFFFFFFFF));
$l3 = $t4;
$t5 = __loadI64((($l0 + 8) & 0xFFFFFFFF));
$l2 = (int)(($l3 < -6917529027641081856));
$t6 = ((($l2) ? ((__shru64($l3, 56)) & 31) : $t5) !== $l5);
if ($t6) { break 1; }
$t7 = ($l5 === 0);
if ($t7) { break 2; }
$t8 = __loadI32($l0);
$t9 = F21::run(($l2) ? $l0 : $t8, $l4, $l6);
$t10 = ($t9 === 0);
if ($t10) { break 2; }
} while (false);
$l1 = __add64($l1, -1);
$l0 = ($l0 + 32) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t11 = __loadI6432U($l0 + 24);
return ($t11 << (32 & 63)) | 1;
}
}
