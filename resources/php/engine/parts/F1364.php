<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1364 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$t0 = __loadI64($l1 + 16);
$l2 = $t0;
$t1 = __loadI64($l1 + 8);
$l3 = (int)(($l2 < -6917529027641081856));
$l4 = ($l3) ? ((__shru64($l2, 56)) & 31) : $t1;
$t2 = __loadI32($l1);
$l3 = ($l3) ? $l1 : $t2;
$l2 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = $l2;
$t3 = ($l4 === $l5);
if ($t3) { break 2; }
$l2 = __add64($l5, 1);
$t4 = __loadI328S($l3);
$l6 = $t4;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$t5 = (__s32($l6) > __s32(4294967295));
if ($t5) { continue 1; }
break;
}
$t6 = __ltu64($l5, $l4);
if ($t6) { break 2; }
} while (false);
F1365::run($l0, $l1);
return;
} while (false);
F102::run($l0, $l1);
}
}
