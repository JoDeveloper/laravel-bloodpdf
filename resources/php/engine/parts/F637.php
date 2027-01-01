<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F637 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0.0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$t0 = __loadF64($l0 + 8);
$t1 = __loadF64($l0 + 24);
$l3 = ($t0 + $t1) - $l2;
$t2 = __loadI6416U($l0 + 100);
$l4 = $t2;
$l5 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l4 === $l5);
if ($t3) { break 2; }
$t4 = __loadI6432U($l0 + 96);
$t5 = F89::run($l1, __add64($l5, $t4));
$t6 = F152::run($l3, $t5 - $l2);
$l3 = $t6;
$l5 = __add64($l5, 1);
continue 1;
}
} while (false);
$t7 = __loadI64($l0 + 40);
$l5 = $t7;
$l6 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = ($l5 === 0);
if ($t8) { break 2; }
$l5 = __add64($l5, -1);
$t9 = __loadI32($l0 + 32);
$t10 = F637::run(($t9 + $l6) & 0xFFFFFFFF, $l1, $l2);
$t11 = F152::run($l3, $t10);
$l3 = $t11;
$l6 = ($l6 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
return $l3;
}
}
