<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1740 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
do {
$t0 = ($l2 >= 49);
if ($t0) { break 1; }
$l3 = ($l2 + 1) & 0xFFFFFFFF;
$t1 = __loadI64($l0 + 40);
$l4 = __add64($t1, 1);
$l2 = 84;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l4 = __add64($l4, -1);
$t2 = (((int)(($l4 === 0))) === 0);
if ($t2) { break 1; }
$s0 = 0;
return $s0;
} while (false);
do {
$t3 = __loadI64($l1 + 264);
$t4 = __loadI32($l0 + 32);
$l5 = $t4;
$t5 = __loadI32((($l5 + $l2) & 0xFFFFFFFF));
$l6 = $t5;
$t6 = !__ltu64($l6, $t3);
if ($t6) { break 1; }
$t7 = __loadI32($l1 + 256);
$t8 = __loadI328U((((($t7 + (__mul32($l6, 3128))) & 0xFFFFFFFF) + 3044) & 0xFFFFFFFF));
$t9 = $t8;
if ($t9) { break 3; }
} while (false);
$l6 = 1;
$l2 = ($l2 + 104) & 0xFFFFFFFF;
$t10 = F1740::run(((($l5 + $l2) & 0xFFFFFFFF) + 4294967108) & 0xFFFFFFFF, $l1, $l3);
$t11 = $t10 & 1;
if ($t11) { break 3; }
continue 1;
}
} while (false);
$l6 = 1;
} while (false);
return $l6;
}
}
