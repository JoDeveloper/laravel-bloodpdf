<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1290 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
do {
$t0 = ($l1 < 33);
if ($t0) { break 1; }
$t1 = ((($l1 + 4294967169) & 0xFFFFFFFF) < 33);
if ($t1) { break 1; }
$t2 = ($l1 === 173);
if ($t2) { break 1; }
$t3 = ($l1 === 847);
if ($t3) { break 1; }
$t4 = ($l1 === 1564);
if ($t4) { break 1; }
$t5 = ($l1 === 65279);
if ($t5) { break 1; }
$t6 = ((($l1 + 4294959008) & 0xFFFFFFFF) < 10);
if ($t6) { break 1; }
$t7 = ((($l1 + 4294959093) & 0xFFFFFFFF) < 5);
if ($t7) { break 1; }
$t8 = ((($l1 + 4294959062) & 0xFFFFFFFF) < 5);
if ($t8) { break 1; }
$t9 = (($l1 & 4294967280) === 65024);
if ($t9) { break 1; }
$t10 = __loadI64($l0 + 80);
$l2 = $t10;
$t11 = __ltu64(63, $l2);
if ($t11) { break 1; }
$l2 = __add64($l2, 1);
$l3 = ($l0 + 72) & 0xFFFFFFFF;
$t12 = __loadI32($l3);
$l0 = $t12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = __add64($l2, -1);
$t13 = ($l2 === 0);
if ($t13) { break 3; }
$t14 = __loadI32($l0);
$l4 = $t14;
$l0 = ($l0 + 4) & 0xFFFFFFFF;
$t15 = ($l4 !== $l1);
if ($t15) { continue 1; }
break;
}
} while (false);
return;
} while (false);
$t16 = F74::run($l3, 4, 2583299981);
__storeI32($t16, $l1);
}
}
