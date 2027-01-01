<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F796 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = 0;
do {
$t0 = ($l1 !== $l3);
if ($t0) { break 1; }
$l1 = __add64($l1, 1);
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l1 = __add64($l1, -1);
$t1 = (((int)(($l1 === 0))) === 0);
if ($t1) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$l4 = 0;
$l6 = ($l0 + $l5) & 0xFFFFFFFF;
$t2 = __loadF64($l6);
$l7 = ($l2 + $l5) & 0xFFFFFFFF;
$t3 = __loadF64($l7);
$t4 = ($t2 != $t3);
if ($t4) { break 2; }
$t5 = __loadF64((($l6 + 8) & 0xFFFFFFFF));
$t6 = __loadF64((($l7 + 8) & 0xFFFFFFFF));
$t7 = ($t5 != $t6);
if ($t7) { break 2; }
$t8 = __loadF64((($l6 + 16) & 0xFFFFFFFF));
$t9 = __loadF64((($l7 + 16) & 0xFFFFFFFF));
$t10 = ($t8 != $t9);
if ($t10) { break 2; }
$t11 = __loadF64((($l6 + 24) & 0xFFFFFFFF));
$t12 = __loadF64((($l7 + 24) & 0xFFFFFFFF));
$t13 = ($t11 != $t12);
if ($t13) { break 2; }
$t14 = F104::run(($l6 + 32) & 0xFFFFFFFF, ($l7 + 32) & 0xFFFFFFFF);
$t15 = (($t14 & 1) === 0);
if ($t15) { break 2; }
$l5 = ($l5 + 40) & 0xFFFFFFFF;
$t16 = __loadI328U((($l6 + 36) & 0xFFFFFFFF));
$t17 = __loadI328U((($l7 + 36) & 0xFFFFFFFF));
$t18 = ($t16 === $t17);
if ($t18) { continue 1; }
break;
}
} while (false);
return $l4;
}
}
