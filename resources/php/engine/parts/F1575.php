<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1575 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
do {
$t0 = __loadI64((($l0 + 16) & 0xFFFFFFFF));
$l1 = $t0;
$t1 = __loadI64((($l0 + 8) & 0xFFFFFFFF));
$l2 = (int)(($l1 < -6917529027641081856));
$l1 = ($l2) ? ((__shru64($l1, 56)) & 31) : $t1;
$t2 = (((int)(($l1 === 0))) === 0);
if ($t2) { break 1; }
$l3 = 0;
break 2;
} while (false);
$t3 = __loadI32($l0);
$t4 = F1270::run(($l2) ? $l0 : $t3, $l1, 0);
$l3 = $t4;
} while (false);
$t5 = __loadI64($l0 + 56);
$l1 = $t5;
$l4 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l1 === 0);
if ($t6) { break 2; }
$t7 = __loadI32($l0 + 48);
$l2 = ($t7 + $l4) & 0xFFFFFFFF;
$t8 = __loadI32($l2);
$t9 = __loadI64((($l2 + 16) & 0xFFFFFFFF));
$l5 = $t9;
$l6 = (int)(($l5 < -6917529027641081856));
$t10 = __loadI64((($l2 + 8) & 0xFFFFFFFF));
$t11 = F1270::run(($l6) ? $l2 : $t8, ($l6) ? ((__shru64($l5, 56)) & 31) : $t10, 1);
$l3 = $t11 | $l3;
$l1 = __add64($l1, -1);
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
return $l3;
}
}
