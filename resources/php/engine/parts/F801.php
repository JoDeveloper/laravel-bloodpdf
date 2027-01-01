<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F801 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = 0;
do {
$t0 = ($l1 !== $l3);
if ($t0) { break 1; }
$l1 = __add64($l1, 1);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l1 = __add64($l1, -1);
$t1 = (((int)(($l1 === 0))) === 0);
if ($t1) { break 1; }
$l4 = 1;
break 3;
} while (false);
$l5 = ($l2 + 8) & 0xFFFFFFFF;
$t2 = __loadI32($l2);
$l6 = $t2;
$l7 = ($l0 + 8) & 0xFFFFFFFF;
$t3 = __loadI32($l0);
$l8 = $t3;
$l0 = ($l0 + 24) & 0xFFFFFFFF;
$l2 = ($l2 + 24) & 0xFFFFFFFF;
$t4 = __loadI64($l7);
$l3 = $t4;
$t5 = __loadI64($l5);
$l9 = $t5;
$t6 = F795::run((($l3 === 0)) ? 1298368 : $l8, $l3, (($l9 === 0)) ? 1298368 : $l6, $l9);
$t7 = $t6 & 1;
if ($t7) { continue 1; }
break;
}
} while (false);
return $l4;
}
}
